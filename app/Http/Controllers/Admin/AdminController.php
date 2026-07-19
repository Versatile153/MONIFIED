<?php
// app/Http/Controllers/Admin/AdminController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class AdminController extends Controller
{
    /**
     * Display a listing of admins.
     */
    public function index(Request $request)
    {
        $query = Admin::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }

        // Filter by role
        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $admins = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => Admin::count(),
            'active' => Admin::where('is_active', true)->count(),
            'inactive' => Admin::where('is_active', false)->count(),
            'super_admins' => Admin::where('role', 'super_admin')->count(),
            'admins' => Admin::where('role', 'admin')->count(),
            'managers' => Admin::where('role', 'manager')->count(),
        ];

        return view('admin.admins.index', compact('admins', 'stats'));
    }

    /**
     * Show the form for creating a new admin.
     */
    public function create()
    {
        return view('admin.admins.create');
    }

    /**
     * Store a newly created admin.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins',
            'phone' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,manager',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            $admin = Admin::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => $request->is_active ?? true,
            ]);

            // Log the activity
            Log::info('New admin created', [
                'created_by' => auth('admin')->id(),
                'admin_id' => $admin->id,
                'role' => $admin->role,
            ]);

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin user created successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create admin: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create admin: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified admin.
     */
    public function show($id)
{
    $admin = Admin::findOrFail($id);
    
    // Get recent activities (if you have an activity log)
    // Use collect() to make it a collection
    $activities = collect([]); // Empty collection instead of array
    
    return view('admin.admins.show', compact('admin', 'activities'));
}

    /**
     * Show the form for editing the specified admin.
     */
    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        
        // Prevent editing own role to avoid lockout
        $isSelf = $admin->id == auth('admin')->id();
        
        return view('admin.admins.edit', compact('admin', 'isSelf'));
    }

    /**
     * Update the specified admin.
     */
    public function update(Request $request, $id)
    {
        $admin = Admin::findOrFail($id);
        $isSelf = $admin->id == auth('admin')->id();

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:admins,email,' . $id,
            'phone' => 'nullable|string|max:20',
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:super_admin,admin,manager',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Prevent changing own role to lower privilege
            if ($isSelf && $request->role != $admin->role) {
                return redirect()->back()
                    ->with('error', 'You cannot change your own role.')
                    ->withInput();
            }

            $admin->name = $request->name;
            $admin->email = $request->email;
            $admin->phone = $request->phone;
            $admin->role = $request->role;
            $admin->is_active = $request->is_active ?? $admin->is_active;

            if ($request->filled('password')) {
                $admin->password = Hash::make($request->password);
            }

            $admin->save();

            Log::info('Admin updated', [
                'updated_by' => auth('admin')->id(),
                'admin_id' => $admin->id,
                'changes' => $request->except(['password', 'password_confirmation']),
            ]);

            return redirect()->route('admin.admins.index')
                ->with('success', 'Admin user updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update admin: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update admin: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Toggle admin status.
     */
    public function toggleStatus($id)
    {
        $admin = Admin::findOrFail($id);

        // Prevent disabling yourself
        if ($admin->id == auth('admin')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot disable your own account.'
            ], 403);
        }

        $admin->is_active = !$admin->is_active;
        $admin->save();

        Log::info('Admin status toggled', [
                'toggled_by' => auth('admin')->id(),
                'admin_id' => $admin->id,
                'new_status' => $admin->is_active ? 'active' : 'inactive',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin status updated successfully!',
            'status' => $admin->is_active ? 'active' : 'inactive'
        ]);
    }

    /**
     * Remove the specified admin.
     */
    public function destroy($id)
    {
        $admin = Admin::findOrFail($id);

        // Prevent deleting yourself
        if ($admin->id == auth('admin')->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot delete your own account.'
            ], 403);
        }

        // Prevent deleting last super admin
        if ($admin->role === 'super_admin' && Admin::where('role', 'super_admin')->count() <= 1) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete the last super admin.'
            ], 403);
        }

        $admin->delete();

        Log::info('Admin deleted', [
            'deleted_by' => auth('admin')->id(),
            'admin_id' => $admin->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Admin deleted successfully.'
        ]);
    }

    /**
     * Export admins data.
     */
    public function export(Request $request)
    {
        $query = Admin::query();

        if ($request->filled('role')) {
            $query->where('role', $request->role);
        }

        $admins = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="admins_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($admins) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Role', 'Status', 'Last Login', 'Joined']);

            foreach ($admins as $admin) {
                fputcsv($file, [
                    $admin->id,
                    $admin->name,
                    $admin->email,
                    $admin->phone ?? 'N/A',
                    $admin->role,
                    $admin->is_active ? 'Active' : 'Inactive',
                    $admin->last_login_at ? $admin->last_login_at->format('Y-m-d H:i:s') : 'Never',
                    $admin->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}