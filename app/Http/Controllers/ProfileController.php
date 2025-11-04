<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules;

class ProfileController extends Controller
{
    /**
     * نمایش فرم پروفایل کاربر
     */
    public function edit()
    {
        return view('profile.edit');
    }

    /**
     * بروزرسانی اطلاعات پروفایل کاربر
     */
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id(),
        ]);

        $user = Auth::user();
        $user->name = $request->name;
        $user->email = $request->email;

        // اگر ایمیل تغییر کرد، verification را reset کن
        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        return redirect()->route('profile.edit')->with('success', 'پروفایل با موفقیت بروزرسانی شد.');
    }

    /**
     * تغییر رمز عبور کاربر
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = Auth::user();

        // بررسی رمز عبور فعلی
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'رمز عبور فعلی صحیح نیست.']);
        }

        // تغییر رمز عبور
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('profile.edit')->with('success', 'رمز عبور با موفقیت تغییر کرد.');
    }

    /**
     * حذف حساب کاربری
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', function ($attribute, $value, $fail) {
                if (!Hash::check($value, Auth::user()->password)) {
                    $fail('رمز عبور صحیح نیست.');
                }
            }],
            'confirm_delete' => 'required|accepted',
        ]);

        $user = $request->user();

        // logout کاربر
        Auth::logout();

        // حذف کاربر
        $user->delete();

        // invalidate session
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('success', 'حساب کاربری شما با موفقیت حذف شد.');
    }
}
