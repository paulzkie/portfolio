<?php

namespace App\Controllers;

use App\Libraries\Inertia;
use App\Libraries\PortfolioProjects;

class HomeController extends BaseController
{
    public function index()
    {
        // Feature the real portfolio projects (first 3 marked featured, in list order),
        // not the sample rows in the projects table.
        return Inertia::render('Home', [
            'featured_projects' => PortfolioProjects::featured(3),
            'title' => 'Home',
        ]);
    }
}
