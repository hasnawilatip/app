<?php

namespace App\Http\Controllers\WaliMurid;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display wali murid dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get children data
        // $children = $user->children(); // Will be implemented later
        
        return view('wali.dashboard', compact('user'));
    }
}
