<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use App\Models\Setting;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    //constructor
    public function __construct(Setting $settings)
    {

        $this->settings = $settings::first();
    }

    /**
     * Uploads an image and stores it in the specified folder.
     *
     * @param \Illuminate\Http\UploadedFile $image
     * @param string $folder
     * @return string $path
     */
    protected function uploadImage($image, $folder = 'users')
    {
        // Store the image in the given folder within the "public" disk
        $path = $image->store($folder, 'public');

        // Return the relative path
        return $path;
    }


    public function getUserProfile()
    {
        $data['webName'] = $this->settings->title;
        $data['infos'] = $this->settings;
        $data['pageTitle'] = "User Profile Page";
        return view('user/my-profile', $data);
    }


    public function storeUserProfileData(Request $request)
    {
        // Validate input
        $request->validate([
            'firstname'     => 'required|string|max:255',
            'lastname'     => 'required|string|max:255',
            'country'     => 'required|string|max:255',
            'state'     => 'required|string|max:255',
            'address'     => 'required|string|max:255',
            'dob'     => 'required|string|max:255',

        ]);


        $save = User::where('id', Auth::user()->id)->update(['firstname' => $request['firstname'], 'lastname' => $request['lastname'], 'country' => $request['country'], 'state' => $request['state'], 'address' => $request['address'], 'dob' => $request['dob']]);

        if ($save) {
            return Redirect::back()->with('success', 'Your profile has successfully been updated');
        } else {
            return Redirect::back()->with('error', 'Whoops, something went wrong.');
        }
    }


    // Example function that calls uploadImage
    public function storeUserPhoto(Request $request)
    {

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        //check if user photo already exist
        $user = User::where('id', Auth::user()->id)->first();

        $img = $user->photo;
        if ($img == null) {
            $imagePath = $this->uploadImage($request->file('photo'), 'users');
        } else {
            File::delete($img);
            $imagePath = $this->uploadImage($request->file('photo'), 'users');
        }


        $save = user::where('id', Auth::user()->id)->update(['photo' => $imagePath]);

        if ($save) {
            return Redirect::back()->with('success', 'Your profile photo has successfully been updated');
        } else {
            return Redirect::back()->with('error', 'Whoops, something went wrong.');
        }
    }
}
