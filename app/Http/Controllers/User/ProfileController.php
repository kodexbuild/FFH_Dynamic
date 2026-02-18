<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProfileController extends Controller
{

    /**
     * Show user profile page
     */
    public function show()
    {
        $data['pageTitle'] = "My Profile";
        return view('user.profile', $data);
    }

    /**
     * Update user profile information
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'surname' => 'required|string|max:255',
            'othernames' => 'required|string|max:255',
            'address' => 'nullable|string|max:500',

        ], [
            'surname.required' => 'Surname is required.',
            'othernames.required' => 'Other names are required.',
        ]);

        try {
            $user = Auth::user();

            // Update user basic info
            $user->update([
                'surname' => ucfirst(strtolower($validated['surname'])),
                'othernames' => ucfirst(strtolower($validated['othernames'])),
            ]);
            // Update or create profile
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'address' => $validated['address'] ?? null,
                ]
            );

            return redirect()->route('user.profile')
                ->with('success', 'Profile updated successfully!');
        } catch (Exception $e) {
            return back()->withInput()
                ->with('error', 'Failed to update profile. Please try again.' . $e->getMessage());
        }
    }


    /**
     * Update user profile photo
     */
    // public function updatePhoto(Request $request)
    // {
    //     $validated = $request->validate([
    //         'avatar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    //     ], [
    //         'avatar.required' => 'Please select an image.',
    //         'avatar.image' => 'The file must be an image.',
    //         'avatar.mimes' => 'Only JPEG, PNG, and JPG formats are allowed.',
    //         'avatar.max' => 'Image size must not exceed 2MB.',
    //     ]);

    //     try {
    //         $user = Auth::user();
    //         $profile = $user->profile;

    //         // Delete old avatar if exists
    //         if ($profile && $profile->avatar) {
    //             $oldAvatarPath = 'avatars/' . $profile->avatar;
    //             if (Storage::disk('public')->exists($oldAvatarPath)) {
    //                 Storage::disk('public')->delete($oldAvatarPath);
    //             }
    //         }

    //         // Upload new avatar
    //         $image = $request->file('avatar');
    //         $filename = Str::uuid() . '.' . $image->getClientOriginalExtension();

    //         // Store in 'avatars' folder
    //         $image->storeAs('avatars', $filename, 'public');

    //         // Update or create profile with avatar
    //         $user->profile()->updateOrCreate(
    //             ['user_id' => $user->id],
    //             ['avatar' => $filename]
    //         );

    //         return redirect()->route('user.profile')
    //             ->with('success', 'Profile photo updated successfully!');
    //     } catch (\Exception $e) {
    //         // Delete uploaded file if database update fails
    //         if (isset($filename) && Storage::disk('public')->exists('avatars/' . $filename)) {
    //             Storage::disk('public')->delete('avatars/' . $filename);
    //         }

    //         return back()->with('error', 'Failed to update photo. Please try again.');
    //     }
    // }


    /**
     * Update user password
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ], [
            'current_password.required' => 'Current password is required.',
            'new_password.required' => 'New password is required.',
            'new_password.min' => 'Password must be at least 8 characters.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ]);

        try {
            $user = Auth::user();

            // Verify current password
            if (!Hash::check($validated['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }

            // Update password
            $user->update([
                'password' => Hash::make($validated['new_password']),
            ]);



            return redirect()->route('user.profile')
                ->with('success', 'Password updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update password. Please try again.');
        }
    }



    /**
     * Update user profile photo
     */
    public function updatePhoto(Request $request)
    {
        try {
            $validated = $request->validate([
                'avatar' => [
                    'required',
                    'file',
                    'image',
                    'mimes:jpeg,png,jpg',
                    'max:2048',
                ],
            ], [
                'avatar.required' => 'Please select an image.',
                'avatar.file' => 'Invalid file format.',
                'avatar.image' => 'The file must be a valid image.',
                'avatar.mimes' => 'Only JPEG, PNG, and JPG formats are allowed.',
                'avatar.max' => 'Image size must not exceed 2MB.',
            ]);

            $user = Auth::user();
            $image = $request->file('avatar');

            // Security Check 1: Verify MIME type at file header level
            $allowedMimes = ['image/jpeg', 'image/png', 'image/jpg'];
            $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($fileInfo, $image->getPathname());
            finfo_close($fileInfo);

            if (!in_array($mimeType, $allowedMimes)) {
                throw new \Exception('Invalid image format detected.');
            }

            // Security Check 2: Get image dimensions and verify it's a valid image
            $imageSize = getimagesize($image->getPathname());
            if (!$imageSize) {
                throw new \Exception('Cannot read image dimensions. File may be corrupted.');
            }

            // Security Check 3: Check for potential malicious content
            $this->securityScanImage($image->getPathname());

            // Security Check 4: Re-encode image to strip any embedded data
            $processedImage = $this->processAndSanitizeImage($image->getPathname(), $mimeType);

            // Delete old avatar if exists
            if ($user->profile && $user->profile->avatar) {
                $oldAvatarPath = 'avatars/' . $user->profile->avatar;
                if (Storage::disk('public')->exists($oldAvatarPath)) {
                    Storage::disk('public')->delete($oldAvatarPath);
                }
            }

            // Generate secure filename
            $filename = Str::uuid() . '.jpg'; // Always save as JPEG for consistency and security

            // Store processed image
            Storage::disk('public')->put('avatars/' . $filename, $processedImage);

            // Update profile
            $user->profile()->updateOrCreate(
                ['user_id' => $user->id],
                ['avatar' => $filename]
            );

            // Clear any cached versions
            Cache::forget('user_avatar_' . $user->id);

            return redirect()->route('user.profile')
                ->with('success', 'Profile photo updated successfully!');
        } catch (\Illuminate\Validation\ValidationException $e) {
            throw $e; // Re-throw validation exceptions
        } catch (\Exception $e) {
            Log::error('Profile photo update failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'file_name' => $request->file('avatar')?->getClientOriginalName(),
            ]);

            return back()->with('error', 'Security check failed: ' . $e->getMessage());
        }
    }


    /**
     * Security scan for potential malicious images
     */
    private function securityScanImage(string $filePath): void
    {
        // Check file size consistency
        $fileSize = filesize($filePath);
        if ($fileSize > 2097152) { // 2MB in bytes
            throw new \Exception('File size exceeds limit.');
        }

        // Check for potential PHP tags or scripts in first 1KB
        $fileHandle = fopen($filePath, 'rb');
        $firstBytes = fread($fileHandle, 1024);
        fclose($fileHandle);

        $dangerousPatterns = [
            '<?php',
            'eval(',
            'base64_decode',
            'gzinflate',
            'javascript:',
            'vbscript:',
            'onload=',
            'onerror=',
            'onclick='
        ];

        foreach ($dangerousPatterns as $pattern) {
            if (stripos($firstBytes, $pattern) !== false) {
                throw new \Exception('Potential malicious content detected.');
            }
        }

        // Additional EXIF data check (strip any EXIF data during processing)
        if (function_exists('exif_read_data')) {
            try {
                $exif = @exif_read_data($filePath);
                if ($exif && isset($exif['GPS'])) {
                    throw new \Exception('Image contains GPS data which is not allowed.');
                }
            } catch (\Exception $e) {
            }
        }
    }

    /**
     * Process and sanitize image by re-encoding
     */
    private function processAndSanitizeImage(string $filePath, string $mimeType): string
    {
        try {
            switch ($mimeType) {
                case 'image/jpeg':
                case 'image/jpg':
                    $image = imagecreatefromjpeg($filePath);
                    break;
                case 'image/png':
                    $image = imagecreatefrompng($filePath);
                    break;
                default:
                    throw new \Exception('Unsupported image format.');
            }

            if (!$image) {
                throw new \Exception('Failed to process image.');
            }

            // Get original dimensions
            $width = imagesx($image);
            $height = imagesy($image);

            // Create new image with same dimensions
            $newImage = imagecreatetruecolor($width, $height);

            // Preserve transparency for PNG
            if ($mimeType === 'image/png') {
                imagealphablending($newImage, false);
                imagesavealpha($newImage, true);
                $transparent = imagecolorallocatealpha($newImage, 255, 255, 255, 127);
                imagefilledrectangle($newImage, 0, 0, $width, $height, $transparent);
            }

            // Copy and resample image (this strips any embedded data)
            imagecopyresampled($newImage, $image, 0, 0, 0, 0, $width, $height, $width, $height);

            // Capture output as JPEG (strips all metadata)
            ob_start();
            imagejpeg($newImage, null, 85); // 85% quality for good balance
            $processedImage = ob_get_clean();

            // Clean up memory
            imagedestroy($image);
            imagedestroy($newImage);

            if (!$processedImage) {
                throw new \Exception('Failed to process image data.');
            }

            return $processedImage;
        } catch (\Exception $e) {
            throw new \Exception('Image processing failed: ' . $e->getMessage());
        }
    }
}
