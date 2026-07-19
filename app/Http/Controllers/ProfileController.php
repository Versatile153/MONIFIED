<?php
// app/Http/Controllers/ProfileController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . Auth::id(),
            'phone' => 'nullable|string|max:20',
            'bank_name' => 'nullable|string|max:255',
            'account_number' => 'nullable|string|max:20',
            'account_name' => 'nullable|string|max:255',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user = Auth::user();

        DB::beginTransaction();

        try {
            $user->name = $request->name;
            $user->email = $request->email;
            $user->phone = $request->phone;

            // Update bank details
            if ($request->bank_name) {
                $user->bank_name = $request->bank_name;
                $user->account_number = $request->account_number;
                $user->account_name = $request->account_name;
            }

            // Update password if provided
            if ($request->password) {
                $user->password = Hash::make($request->password);
            }

            $user->save();

            // Create activity log
            ActivityLog::create([
                'user_id' => $user->id,
                'action' => 'profile_update',
                'description' => 'User updated their profile',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            // Send notification email
            // Mail::to($user->email)->send(new ProfileUpdateConfirmation($user));

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => $user->fresh(),
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'An error occurred: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateBankDetails(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:20',
            'account_name' => 'required|string|max:255',
        ]);

        $user = Auth::user();

        $user->bank_name = $request->bank_name;
        $user->account_number = $request->account_number;
        $user->account_name = $request->account_name;
        $user->save();

        // Create notification
        Notification::create([
            'user_id' => $user->id,
            'title' => 'Bank Details Updated 🏦',
            'message' => 'Your bank details have been updated successfully.',
            'type' => 'profile',
            'data' => json_encode([
                'bank_name' => $user->bank_name,
                'account_number' => $user->account_number,
            ]),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bank details updated successfully!',
            'user' => $user->fresh(),
        ]);
    }
}