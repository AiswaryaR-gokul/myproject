<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show()
    {
        $user = auth()->user();
        $employee = $user->employee ?? null;

        return view('admin.profile.show', compact('user', 'employee'));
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

    if (!\Hash::check($request->old_password, $user->password)) {
        return back()->withErrors(['old_password' => 'Old password does not match']);
    }

    $user->password = \Hash::make($request->new_password);
    $user->save();

    return redirect()->route('dashboard')->with('success', 'Password updated successfully');
}


}

