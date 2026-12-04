<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class PageController extends Controller
{
    /**
     * Display the About Us page.
     */
    public function about(): View
    {
        $coreValues = config('jeevit.core_values', []);
        return view('pages.about', compact('coreValues'));
    }

    /**
     * Display the Industries page.
     */
    public function industries(): View
    {
        $industries = config('jeevit.industries', []);
        return view('pages.industries', compact('industries'));
    }

    /**
     * Display the Why Choose Us page.
     */
    public function whyChooseUs(): View
    {
        return view('pages.why-choose-us');
    }

    /**
     * Display the Privacy Policy page.
     */
    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    /**
     * Display the Terms & Conditions page.
     */
    public function terms(): View
    {
        return view('pages.terms');
    }

    /**
     * Generate dynamic robots.txt.
     */
    public function robots(): Response
    {
        $content = "User-agent: *\nAllow: /\n\nSitemap: " . url('/sitemap.xml') . "\n";
        return response($content, 200, ['Content-Type' => 'text/plain']);
    }

    /**
     * Generate dynamic sitemap.xml.
     */
    public function sitemap(): Response
    {
        $services = config('jeevit.services', []);
        $now = now()->toAtomString();

        $urls = [
            ['loc' => url('/'), 'priority' => '1.0', 'changefreq' => 'weekly', 'lastmod' => $now],
            ['loc' => route('about'), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
            ['loc' => route('services.index'), 'priority' => '0.9', 'changefreq' => 'weekly', 'lastmod' => $now],
            ['loc' => route('industries'), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
            ['loc' => route('why-choose-us'), 'priority' => '0.8', 'changefreq' => 'monthly', 'lastmod' => $now],
            ['loc' => route('contact'), 'priority' => '0.9', 'changefreq' => 'monthly', 'lastmod' => $now],
            ['loc' => route('privacy-policy'), 'priority' => '0.3', 'changefreq' => 'yearly', 'lastmod' => $now],
            ['loc' => route('terms'), 'priority' => '0.3', 'changefreq' => 'yearly', 'lastmod' => $now],
        ];

        foreach ($services as $slug => $service) {
            $urls[] = [
                'loc' => route('services.show', ['slug' => $slug]),
                'priority' => '0.8',
                'changefreq' => 'weekly',
                'lastmod' => $now,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $item) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($item['loc']) . "</loc>\n";
            $xml .= "    <lastmod>{$item['lastmod']}</lastmod>\n";
            $xml .= "    <changefreq>{$item['changefreq']}</changefreq>\n";
            $xml .= "    <priority>{$item['priority']}</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
