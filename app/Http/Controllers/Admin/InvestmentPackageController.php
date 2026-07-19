<?php
// app/Http/Controllers/Admin/InvestmentPackageController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InvestmentPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class InvestmentPackageController extends Controller
{
    /**
     * Display a listing of investment packages.
     */
    public function index(Request $request)
    {
        $query = InvestmentPackage::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('slug', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        // Sort
        $sortField = $request->get('sort', 'sort_order');
        $sortDirection = $request->get('direction', 'asc');
        $query->orderBy($sortField, $sortDirection);

        $packages = $query->paginate(20)->withQueryString();

        // Get statistics
        $stats = [
            'total' => InvestmentPackage::count(),
            'active' => InvestmentPackage::where('is_active', true)->count(),
            'inactive' => InvestmentPackage::where('is_active', false)->count(),
            'min_price' => InvestmentPackage::min('price') ?? 0,
            'max_price' => InvestmentPackage::max('price') ?? 0,
        ];

        return view('admin.packages.index', compact('packages', 'stats'));
    }

    /**
     * Show the form for creating a new package.
     */
    public function create()
    {
        return view('admin.packages.create');
    }

    /**
     * Store a newly created package.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:investment_packages',
            'price' => 'required|numeric|min:100',
            'daily_return' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'min_deposit' => 'nullable|numeric|min:0',
            'min_withdrawal' => 'nullable|numeric|min:0',
            'withdrawal_charge' => 'nullable|numeric|min:0|max:100',
            'welcome_bonus' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Calculate total return
            $totalReturn = $request->daily_return * $request->duration_days;

            $package = InvestmentPackage::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'price' => $request->price,
                'daily_return' => $request->daily_return,
                'duration_days' => $request->duration_days,
                'total_return' => $totalReturn,
                'min_deposit' => $request->min_deposit ?? $request->price,
                'min_withdrawal' => $request->min_withdrawal ?? 1000,
                'withdrawal_charge' => $request->withdrawal_charge ?? 15,
                'welcome_bonus' => $request->welcome_bonus ?? 0,
                'is_active' => $request->is_active ?? true,
                'sort_order' => $request->sort_order ?? InvestmentPackage::max('sort_order') + 1,
            ]);

            Log::info('Investment package created', [
                'created_by' => auth('admin')->id(),
                'package_id' => $package->id,
                'name' => $package->name,
            ]);

            return redirect()->route('admin.packages.index')
                ->with('success', 'Investment package created successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to create package: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to create package: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified package.
     */
   public function show($id)
{
    $package = InvestmentPackage::findOrFail($id);
    
    // Fix: Use the correct relationship method
    $investments = $package->investments()
        ->with('user')
        ->latest()
        ->take(10)
        ->get();
    
    $totalInvestors = $package->investments()->distinct('user_id')->count();
    $totalInvested = $package->investments()->sum('amount_invested');
    $totalEarned = $package->investments()->sum('total_earned');

    return view('admin.packages.show', compact(
        'package',
        'investments',
        'totalInvestors',
        'totalInvested',
        'totalEarned'
    ));
}
    /**
     * Show the form for editing the specified package.
     */
    public function edit($id)
    {
        $package = InvestmentPackage::findOrFail($id);
        return view('admin.packages.edit', compact('package'));
    }

    /**
     * Update the specified package.
     */
    public function update(Request $request, $id)
    {
        $package = InvestmentPackage::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:investment_packages,name,' . $id,
            'price' => 'required|numeric|min:100',
            'daily_return' => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'min_deposit' => 'nullable|numeric|min:0',
            'min_withdrawal' => 'nullable|numeric|min:0',
            'withdrawal_charge' => 'nullable|numeric|min:0|max:100',
            'welcome_bonus' => 'nullable|numeric|min:0',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            // Calculate total return
            $totalReturn = $request->daily_return * $request->duration_days;

            $package->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'price' => $request->price,
                'daily_return' => $request->daily_return,
                'duration_days' => $request->duration_days,
                'total_return' => $totalReturn,
                'min_deposit' => $request->min_deposit ?? $package->min_deposit,
                'min_withdrawal' => $request->min_withdrawal ?? $package->min_withdrawal,
                'withdrawal_charge' => $request->withdrawal_charge ?? $package->withdrawal_charge,
                'welcome_bonus' => $request->welcome_bonus ?? $package->welcome_bonus,
                'is_active' => $request->is_active ?? $package->is_active,
                'sort_order' => $request->sort_order ?? $package->sort_order,
            ]);

            Log::info('Investment package updated', [
                'updated_by' => auth('admin')->id(),
                'package_id' => $package->id,
                'name' => $package->name,
            ]);

            return redirect()->route('admin.packages.index')
                ->with('success', 'Investment package updated successfully!');

        } catch (\Exception $e) {
            Log::error('Failed to update package: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to update package: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Toggle package status.
     */
    public function toggleStatus($id)
    {
        $package = InvestmentPackage::findOrFail($id);

        $package->is_active = !$package->is_active;
        $package->save();

        Log::info('Package status toggled', [
                'toggled_by' => auth('admin')->id(),
                'package_id' => $package->id,
                'new_status' => $package->is_active ? 'active' : 'inactive',
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Package status updated successfully!',
            'status' => $package->is_active ? 'active' : 'inactive'
        ]);
    }

    /**
     * Remove the specified package.
     */
    public function destroy($id)
    {
        $package = InvestmentPackage::findOrFail($id);

        // Check if package has investments
        if ($package->investments()->count() > 0) {
            return response()->json([
                'success' => false,
                'message' => 'Cannot delete package with existing investments.'
            ], 400);
        }

        $package->delete();

        Log::info('Investment package deleted', [
            'deleted_by' => auth('admin')->id(),
            'package_id' => $package->id,
            'name' => $package->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Investment package deleted successfully.'
        ]);
    }

    /**
     * Reorder packages.
     */
    public function reorder(Request $request)
    {
        $request->validate([
            'orders' => 'required|array',
            'orders.*.id' => 'required|exists:investment_packages,id',
            'orders.*.sort_order' => 'required|integer|min:0',
        ]);

        try {
            foreach ($request->orders as $order) {
                InvestmentPackage::where('id', $order['id'])
                    ->update(['sort_order' => $order['sort_order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Packages reordered successfully.'
            ]);

        } catch (\Exception $e) {
            Log::error('Failed to reorder packages: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to reorder packages: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export packages data.
     */
    public function export(Request $request)
    {
        $query = InvestmentPackage::query();

        if ($request->filled('status')) {
            $query->where('is_active', $request->status == 'active');
        }

        $packages = $query->get();

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="packages_' . date('Y-m-d') . '.csv"',
        ];

        $callback = function() use ($packages) {
            $file = fopen('php://output', 'w');
            fputcsv($file, ['ID', 'Name', 'Price', 'Daily Return', 'Duration', 'Total Return', 'ROI', 'Min Deposit', 'Min Withdrawal', 'Status', 'Sort Order']);

            foreach ($packages as $package) {
                fputcsv($file, [
                    $package->id,
                    $package->name,
                    $package->price,
                    $package->daily_return,
                    $package->duration_days . ' days',
                    $package->total_return,
                    $package->return_percentage . '%',
                    $package->min_deposit ?? 'N/A',
                    $package->min_withdrawal ?? 'N/A',
                    $package->is_active ? 'Active' : 'Inactive',
                    $package->sort_order,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Duplicate a package.
     */
    public function duplicate($id)
    {
        $original = InvestmentPackage::findOrFail($id);

        try {
            $newPackage = $original->replicate();
            $newPackage->name = $original->name . ' (Copy)';
            $newPackage->slug = Str::slug($original->name . '-copy');
            $newPackage->sort_order = InvestmentPackage::max('sort_order') + 1;
            $newPackage->is_active = false;
            $newPackage->save();

            Log::info('Investment package duplicated', [
                'duplicated_by' => auth('admin')->id(),
                'original_id' => $original->id,
                'new_id' => $newPackage->id,
            ]);

            return redirect()->route('admin.packages.edit', $newPackage->id)
                ->with('success', 'Package duplicated successfully! Please review and activate it.');

        } catch (\Exception $e) {
            Log::error('Failed to duplicate package: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Failed to duplicate package: ' . $e->getMessage());
        }
    }
}