<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageLoadTest extends TestCase
{
    /**
     * Test homepage loads successfully with brand name and key sections.
     */
    public function test_homepage_loads_successfully(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Jeevit International');
        $response->assertSee('Moving Your Business');
        $response->assertSee('Beyond Borders');
        $response->assertSee('Request a Quote');
    }

    /**
     * Test About page loads successfully.
     */
    public function test_about_page_loads_successfully(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('Connecting Global Trade with Dependability');
        $response->assertSee('Our Mission');
        $response->assertSee('Our Vision');
        $response->assertSee('Our Core Values');
    }

    /**
     * Test Services index page loads successfully.
     */
    public function test_services_index_page_loads_successfully(): void
    {
        $response = $this->get('/services');

        $response->assertStatus(200);
        $response->assertSee('Integrated Freight &amp; Logistics Solutions', false);
        $response->assertSee('Air Freight');
        $response->assertSee('Ocean Freight');
        $response->assertSee('Custom Clearance');
    }

    /**
     * Test that each individual service detail page loads successfully.
     */
    public function test_individual_service_pages_load_successfully(): void
    {
        $services = config('jeevit.services');

        $this->assertNotEmpty($services, 'Services list in config/jeevit.php should not be empty');

        foreach ($services as $slug => $serviceData) {
            $response = $this->get('/services/' . $slug);
            $response->assertStatus(200);
            $response->assertSee($serviceData['title']);
            $response->assertSee('Execution Process');
            $response->assertSee('Operational Capabilities');
        }
    }

    /**
     * Test that an unknown service returns a 404 HTTP status.
     */
    public function test_unknown_service_returns_404(): void
    {
        $response = $this->get('/services/teleportation-freight-unreal');

        $response->assertStatus(404);
        $response->assertSee('Looks Like This Shipment Took the Wrong Route.');
    }

    /**
     * Test Industries page loads successfully.
     */
    public function test_industries_page_loads_successfully(): void
    {
        $response = $this->get('/industries');

        $response->assertStatus(200);
        $response->assertSee('Logistics Solutions Built for Diverse Industries');
        $response->assertSee('Pharmaceuticals');
        $response->assertSee('Automotive');
    }

    /**
     * Test Why Choose Us page loads successfully.
     */
    public function test_why_choose_us_page_loads_successfully(): void
    {
        $response = $this->get('/why-choose-us');

        $response->assertStatus(200);
        $response->assertSee('Why Businesses Trust Jeevit International');
        $response->assertSee('Reliable Service');
        $response->assertSee('Global Connectivity');
    }

    /**
     * Test Contact page loads successfully with address and forms.
     */
    public function test_contact_page_loads_successfully(): void
    {
        $response = $this->get('/contact');

        $response->assertStatus(200);
        $response->assertSee('Ganesh Glory');
        $response->assertSee('+91 98240 12355');
        $response->assertSee('info@jeevitintl.com');
    }

    /**
     * Test robots.txt returns 200 with text/plain.
     */
    public function test_robots_txt_loads_successfully(): void
    {
        $response = $this->get('/robots.txt');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *');
        $response->assertSee('Sitemap:');
    }

    /**
     * Test sitemap.xml returns 200 with application/xml.
     */
    public function test_sitemap_xml_loads_successfully(): void
    {
        $response = $this->get('/sitemap.xml');

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/xml');
        $response->assertSee('<urlset', false);
        $response->assertSee('/services/air-freight', false);
    }
}
