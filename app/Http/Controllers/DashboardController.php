<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Added for clarity
use Illuminate\Support\Facades\Log; // Added for logging

class DashboardController extends Controller
{
    /**
     * Display the dashboard view.
     */
    public function index()
    {
        // Fetch the admin to pass their saved order to the view
        $admin = Auth::guard('admin')->user(); 
        
        return view('pages.dashboard', compact('admin'));
    }

    /**
     * Update the draggable component order.
     */
   public function updateOrder(Request $request)
{
    Log::info('New Dashboard Order:', $request->all());
    
    $admin = auth()->guard('admin')->user();
    if($admin) {
        $admin->update(['dashboard_order' => $request->order]);
        return response()->json(['status' => 'success']);
    }
    
    return response()->json(['status' => 'error'], 401);
}
}