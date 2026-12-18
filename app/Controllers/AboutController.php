<?php

namespace App\Controllers;

use App\Libraries\Inertia;
use App\Models\SkillModel;

class AboutController extends BaseController
{
    public function index()
    {
        $skillModel = new SkillModel();
        // Skills come from SkillSeeder (the CV's Technical Skills); id order keeps the CV's grouping order
        $skills = $skillModel->orderBy('id', 'ASC')->findAll();

        $experiences = [
            [
                'title' => 'Freelance FullStack Web Developer',
                'company' => '',
                'range' => '2026 – Present',
                'description' => "Developing full-stack web applications using Laravel, CodeIgniter, React.js, Vue.js, and MySQL. Building multi-tenant SaaS platforms, PWAs, and integrating payment gateways and real-time analytics.",
            ],
            [
                'title' => 'Full-Stack Web Developer',
                'company' => 'Global Quest Consulting Group',
                'range' => '2022 – 2025',
                'description' => 'Developed and maintained custom web applications, built REST APIs, optimized queries, and upgraded legacy systems.',
            ],
            [
                'title' => 'Web Developer',
                'company' => 'Motogarahe.com',
                'range' => '2020 – 2022',
                'description' => 'Enhanced CodeIgniter systems, managed Cloudflare settings, and implemented SEO and performance improvements.',
            ],
            [
                'title' => 'Full-Stack Developer',
                'company' => 'Bataan2020',
                'range' => '2019 – 2020',
                'description' => 'Converted legacy desktop software into responsive web applications and built real-time dashboards.',
            ],
            [
                'title' => 'Web Maintenance Developer',
                'company' => 'FirstCom Solution',
                'range' => '2018 – 2019',
                'description' => 'Maintained WordPress sites, performed performance tuning and security fixes, and handled backups and updates.',
            ],
            [
                'title' => 'Freelance Web Developer',
                'company' => '',
                'range' => '2014 – 2018',
                'description' => 'Built custom web applications, online ordering, reservation, and CMS systems for clients.',
            ],
        ];

        $summary = "Full-Stack Web Developer with 6+ years of experience building scalable and secure web applications using PHP (Laravel, CodeIgniter), Vue.js, React, and MySQL. Experienced in REST API development, system optimization, and designing high-performance, scalable architectures. Strong background in implementing web security best practices, optimizing database queries, and developing multi-tenant SaaS systems. Experienced in cloud integration using AWS (S3, Lambda) and payment gateway integrations (PayMongo, Stripe, PayPal). Focused on delivering reliable, secure, and production-ready solutions for remote teams. Experienced in AI-augmented development using tools like ChatGPT and GitHub Copilot to improve productivity and code quality.";

        $projects = [
            [
                'title' => 'SaaS Tracking Platform (PWA)',
                'description' => 'Multi-tenant system with event tracking APIs, user management, and cloud deployment.',
            ],
            [
                'title' => 'AWS Integration Dashboard',
                'description' => 'Web-based admin system integrated with AWS APIs allowing users to manage S3 files and view/download Lambda execution logs.',
            ],
            [
                'title' => 'Online Examination System',
                'description' => 'Web-based testing platform with automated scoring, result tracking, and dynamic certificate generation.',
            ],
            [
                'title' => 'Legacy System Migration',
                'description' => 'Converted desktop-based software into a modern web application with real-time dashboards.',
            ],
            [
                'title' => 'Online Ordering System',
                'description' => 'Full-stack ordering platform with admin panel and payment integration.',
            ],
        ];

        return Inertia::render('About', [
            'skills' => array_values($skills),
            'experiences' => $experiences,
            'summary' => $summary,
            'projects' => $projects,
            'title' => 'About',
        ]);
    }
}
