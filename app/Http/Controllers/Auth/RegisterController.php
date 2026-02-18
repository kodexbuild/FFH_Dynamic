<?php

namespace App\Http\Controllers\Auth;

use App\Mail\WelcomeUserMail;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Models\RegistrationToken;
use App\Models\Setting;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RegisterController extends Controller
{

    private $settings;

    public function __construct()
    {
        $this->settings = Setting::first();
    }

    /**
     * Show registration form.
     */
    public function showRegisterForm()
    {
        $data['webName'] = $this->settings->title;
        $data['infos'] = $this->settings;
        $data['pageTitle'] = "Create an account";

        return view('auth.register', $data);
    }

    /**
     * Store user - Staff creates account for user.
     */
    public function register(RegisterUserRequest $request)
    {
        try {
            DB::beginTransaction();

            // Get validated data
            $validated = $request->validated();

            // Get registration token
            $registrationToken = RegistrationToken::where('token', $validated['registration_token'])->firstOrFail();

            // Generate unique user identifier
            $uid = $this->generateUniqueUid();

            // Create user
            $user = User::create([
                'uid'          => $uid,
                'surname'      => ucwords(strtolower($validated['surname'])),
                'othernames'   => ucwords(strtolower($validated['othernames'])),
                'company_name' => $validated['company_name'],
                'email'        => strtolower($validated['email']),
                'phone'        => $validated['phone'],
                'password'     => Hash::make($validated['password']),
                'role'         => 'user',
                'status'       => 'active',
                'email_verified' => 'No',
            ]);

            // Mark token as used
            $registrationToken->markAsUsed($user->id);

            // Send welcome email with default password
            Mail::to($user->email)->send(
                new WelcomeUserMail($user, $validated['password'])
            );

            DB::commit();

            return redirect()
                ->route('register.form')
                ->with('success', 'User account created successfully! Welcome email has been sent to ' . $user->email);
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('User registration failed: ' . $e->getMessage(), [
                'email' => $request->email ?? 'N/A',
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()
                ->back()
                ->withInput($request->except('password', 'password_confirmation'))
                ->with('error', 'Registration failed. Please try again or contact support.');
        }
    }



    /**
     * Generate unique user identifier.
     */
    private function generateUniqueUid(): string
    {
        do {
            $uid = Str::random(8);
        } while (User::where('uid', $uid)->exists());

        return $uid;
    }


}
