<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the logistics landing homepage.
     */
    public function index(): View
    {
        $services = config('jeevit.services', []);
        $industries = config('jeevit.industries', []);
        $coreValues = config('jeevit.core_values', []);
        $gateways = config('jeevit.gateways', []);

        return view('pages.home', compact('services', 'industries', 'coreValues', 'gateways'));
    }
}
