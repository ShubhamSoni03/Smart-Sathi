<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class SettingsController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Update User Profile
    |--------------------------------------------------------------------------
    */

    public function updateProfile(Request $request)
    {
        $user = auth()->user();

       $validated = $request->validate([

    'name' => [
        'required',
        'string',
        'max:255',
    ],

    'email' => [
        'required',
        'email',
        'max:255',

        Rule::unique('users')->ignore($user->id),
    ],

    'phone' => [
        'nullable',
        'string',
        'max:20',
    ],

    'farm_name' => [
        'nullable',
        'string',
        'max:255',
    ],

    'land_size' => [
        'nullable',
        'string',
        'max:100',
    ],

    'preferred_crop' => [
        'nullable',
        'string',
        'max:255',
    ],

    'budget' => [
        'nullable',
        'string',
        'max:100',
    ],

    'location' => [
        'nullable',
        'string',
        'max:255',
    ],

]);

       $user->update([
    'name' => $validated['name'],
    'email' => $validated['email'],
    'phone' => $validated['phone'],
    'farm_name' => $validated['farm_name'],
    'land_size' => $validated['land_size'],
    'preferred_crop' => $validated['preferred_crop'],
    'budget' => $validated['budget'],
    'location' => $validated['location'],
]);

        return back()->with(
            'success',
            'Profile updated successfully.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Update Password
    |--------------------------------------------------------------------------
    */

    public function updatePassword(Request $request)
    {
        $validated = $request->validate([

            'current_password' => [
                'required',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ]);

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Check Current Password
        |--------------------------------------------------------------------------
        */

        if (!Hash::check(
            $validated['current_password'],
            $user->password
        )) {

            return back()->withErrors([
                'current_password' => 'Current password is incorrect.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Update Password
        |--------------------------------------------------------------------------
        */

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with(
            'success',
            'Password updated successfully.'
        );
    }
}