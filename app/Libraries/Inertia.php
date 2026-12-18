<?php

namespace App\Libraries;

use CodeIgniter\HTTP\ResponseInterface;

class Inertia
{
    protected static $props = [];
    protected static $shared_props = [];

    /**
     * Share props across all pages
     */
    public static function share(array $props): void
    {
        self::$shared_props = array_merge(self::$shared_props, $props);
    }

    /**
     * Render an Inertia page
     */
    public static function render(string $component, array $props = []): ResponseInterface
    {
        $response = service('response');
        $request = service('request');
        
        // Merge shared props with page props
        $all_props = array_merge(self::$shared_props, $props);

        // Create the page object
        $page = [
            'component' => $component,
            'props' => $all_props,
            'url' => current_url(),
            'version' => '1.0',
        ];

        // Check if it's an Inertia request
        if ($request->getHeaderLine('X-Inertia')) {
            // Return JSON for Inertia requests
            return $response
                ->setHeader('X-Inertia', 'true')
                ->setHeader('X-Inertia-Version', '1.0')
                ->setJSON($page);
        }

        // Return HTML for initial page load
        $response->setBody(view('app', ['page' => $page]));
        return $response;
    }

    /**
     * Get shared props
     */
    public static function getSharedProps(): array
    {
        return self::$shared_props;
    }
}
