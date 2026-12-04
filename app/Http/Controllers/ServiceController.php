<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class ServiceController extends Controller
{
    /**
     * Display the full list of logistics services.
     */
    public function index(): View
    {
        $services = config('jeevit.services', []);
        return view('services.index', compact('services'));
    }

    /**
     * Display a specific service detail page.
     */
    public function show(string $slug): View
    {
        $allServices = config('jeevit.services', []);

        if (!array_key_exists($slug, $allServices)) {
            abort(404, 'The requested logistics service could not be found.');
        }

        $service = $allServices[$slug];

        // Related services (exclude current, take 3)
        $relatedServices = array_filter($allServices, fn($key) => $key !== $slug, ARRAY_FILTER_USE_KEY);
        $relatedServices = array_slice($relatedServices, 0, 3, true);

        return view('services.show', compact('service', 'relatedServices', 'slug'));
    }
}
