<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'title' => 'E-Commerce Platform',
                'slug' => 'ecommerce-platform',
                'description' => 'A full-featured e-commerce platform built with Vue.js and CodeIgniter 4. Features include product catalog, shopping cart, payment integration, and admin dashboard.',
                'tech_stack' => json_encode(['Vue.js', 'CodeIgniter 4', 'Bootstrap 5', 'MySQL']),
                'category' => 'web',
                'featured' => true,
                'image' => 'https://via.placeholder.com/400x300?text=E-Commerce',
                'repo_url' => 'https://github.com/example/ecommerce',
                'demo_url' => 'https://ecommerce-demo.example.com',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Task Management App',
                'slug' => 'task-management-app',
                'description' => 'A collaborative task management application with real-time updates. Users can create projects, assign tasks, and track progress with an intuitive interface.',
                'tech_stack' => json_encode(['Vue.js', 'Laravel', 'WebSocket', 'PostgreSQL']),
                'category' => 'web',
                'featured' => true,
                'image' => 'https://via.placeholder.com/400x300?text=Task+Manager',
                'repo_url' => 'https://github.com/example/task-manager',
                'demo_url' => 'https://tasks-demo.example.com',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Social Media Dashboard',
                'slug' => 'social-media-dashboard',
                'description' => 'A comprehensive dashboard for managing multiple social media accounts. Analytics, scheduling, and engagement tracking all in one place.',
                'tech_stack' => json_encode(['React', 'Node.js', 'MongoDB', 'Chart.js']),
                'category' => 'web',
                'featured' => true,
                'image' => 'https://via.placeholder.com/400x300?text=Social+Dashboard',
                'repo_url' => 'https://github.com/example/social-dashboard',
                'demo_url' => 'https://social-demo.example.com',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Weather App',
                'slug' => 'weather-app',
                'description' => 'A beautiful weather application with real-time data, forecasts, and location-based services. Built with modern web technologies.',
                'tech_stack' => json_encode(['Vue.js', 'OpenWeather API', 'Tailwind CSS']),
                'category' => 'web',
                'featured' => false,
                'image' => 'https://via.placeholder.com/400x300?text=Weather+App',
                'repo_url' => 'https://github.com/example/weather-app',
                'demo_url' => 'https://weather-demo.example.com',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Mobile Fitness Tracker',
                'slug' => 'mobile-fitness-tracker',
                'description' => 'A cross-platform mobile app for tracking fitness activities, workouts, and health metrics. Includes social features and achievement badges.',
                'tech_stack' => json_encode(['React Native', 'Firebase', 'Redux']),
                'category' => 'mobile',
                'featured' => false,
                'image' => 'https://via.placeholder.com/400x300?text=Fitness+Tracker',
                'repo_url' => 'https://github.com/example/fitness-tracker',
                'demo_url' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'title' => 'Desktop Note Taking App',
                'slug' => 'desktop-note-taking-app',
                'description' => 'A lightweight desktop application for note-taking with markdown support, cloud sync, and offline capabilities.',
                'tech_stack' => json_encode(['Electron', 'Vue.js', 'SQLite']),
                'category' => 'desktop',
                'featured' => false,
                'image' => 'https://via.placeholder.com/400x300?text=Note+App',
                'repo_url' => 'https://github.com/example/note-app',
                'demo_url' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('projects')->insertBatch($data);
    }
}
