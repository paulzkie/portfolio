<?php

namespace App\Controllers;

use App\Libraries\Inertia;
use App\Libraries\PortfolioProjects;
use App\Models\ProjectModel;

class ProjectsController extends BaseController
{

    public function index()
    {
        $projectModel = new ProjectModel();
        $request = service('request');

        $projects = array_merge(PortfolioProjects::all(), array_values($projectModel->findAll()));

        // The project list is small, so the full list is sent once and the
        // Projects/Index page filters, searches and paginates it in the browser
        // (instant, no round trip). The query string only seeds the initial filters.
        return Inertia::render('Projects/Index', [
            'projects' => array_values($projects),
            'filters' => [
                'q' => (string) ($request->getGet('q') ?? ''),
                'category' => (string) ($request->getGet('category') ?? ''),
                'tech' => (string) ($request->getGet('tech') ?? ''),
                'page' => max(1, (int) ($request->getGet('page') ?? 1)),
            ],
            'title' => 'Projects',
        ]);
    }


    public function show($slug)
    {
        $projectModel = new ProjectModel();
        $project = $projectModel->where('slug', $slug)->first();

        if (! $project) {
            foreach (PortfolioProjects::all() as $externalProject) {
                if ($externalProject['slug'] === $slug) {
                    $project = $externalProject;
                    break;
                }
            }
        }

        if (!$project) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Project not found');
        }

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'title' => $project['title'],
        ]);
    }
}
