<?php

namespace App\Http\Controllers\Admin;

use Barryvdh\Snappy\Facades\SnappyPdf as PDF; 
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $employee = $user->employee ?? null;

        return view('admin.profile.show', compact('user', 'employee'));
    }

    // Update profile picture
    public function updatePicture(Request $request)
    {
        $request->validate([
            'profile_picture' => 'required|image|max:2048', // 2MB max
        ]);

        $user = auth()->user();

        // Delete old image if exists
        if ($user->profile_picture && Storage::exists('public/' . $user->profile_picture)) {
            Storage::delete('public/' . $user->profile_picture);
        }

        // Store new image
        $path = $request->file('profile_picture')->store('profile_pictures', 'public');

        // Save path to user table (make sure 'profile_picture' column exists in users table)
        $user->profile_picture = $path;
        $user->save();

        return back()->with('success', 'Profile picture updated successfully!');
    }

    // Show change password form
    public function showChangePasswordForm()
    {
        return view('admin.profile.change-password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->withErrors(['old_password' => 'Old password does not match']);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('dashboard')->with('success', 'Password updated successfully');
    }
   /* public function downloadPdf()
    {
        $user = auth()->user();
        $employee = $user->employee ?? null;

        // 'admin.profile.pdf' is the blade file for print/PDF view
        $pdf = PDF::loadView('admin.profile.pdf', compact('user', 'employee'));

        return $pdf->download('my_details.pdf');
    }*/
        public function downloadPdf()
    {
        $user = auth()->user();
        $employee = $user->employee ?? null;

        // Generate PDF
        $pdf = PDF::loadView('admin.profile.pdf', compact('user', 'employee'))
                  ->setOption('enable-local-file-access', true); // important for local images

        // Optional: increase timeout in config/snappy.php if large images/html
        // 'timeout' => 120

        return $pdf->download('my_details.pdf');
    }

}

