<?php

namespace App\Libraries;

/**
 * Real portfolio projects (not stored in the database).
 * Shared by the Projects page and the Home page's Featured Projects.
 * Order matters: Home features the first featured entries in this order.
 */
class PortfolioProjects
{
    public static function all(): array
    {
        helper('url');

        return [
            [
                'id' => 'external-cf-motogarahe',
                'title' => 'MotoGarahe Marketplace Platform',
                'slug' => 'motogarahe-marketplace-platform',
                'description' => 'A motorcycle marketplace and dealer platform built in CodeIgniter 3 with catalog search, comparison flows, inquiry handling, dealer and merchant modules, Google Maps-based location features, and AWS-integrated tooling.',
                'tech_stack' => ['PHP', 'JavaScript', 'CodeIgniter 3', 'MySQL', 'AWS SDK', 'Google Maps', 'Mobile Responsive'],
                'category' => 'web',
                'featured' => true,
                'image' => 'https://motogarahe.free.nf/resources/site/images/motogarahe_logo.png',
                'image_bg' => 'dark', // logo has white lettering
                'repo_url' => null,
                'demo_url' => 'https://motogarahe.free.nf/',
                'created_at' => '2020-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-spms',
                'title' => 'SPMS Compliance Management System',
                'slug' => 'spms-compliance-management-system',
                'description' => 'A CodeIgniter 4 internal CMS platform for service provider management, statutory compliance tracking, audit trails, reporting exports, file management, and student intern request and approval workflows.',
                'tech_stack' => ['PHP', 'JavaScript', 'CodeIgniter 4', 'MySQL', 'PhpSpreadsheet'],
                'category' => 'web',
                'featured' => true,
                'image' => base_url('spms_logo.png'),
                'repo_url' => null,
                'demo_url' => null,
                'created_at' => '2022-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-connectit',
                'title' => 'ConnectIT Integration Portal',
                'slug' => 'connectit-integration-portal',
                'description' => 'A CodeIgniter 3 internal CMS and integration platform for API access requests, S3 and AWS log tooling, template management, data mapping, Ariba-related integrations, audit trails, reports, and access administration.',
                'tech_stack' => ['PHP', 'JavaScript', 'CodeIgniter 3', 'MySQL', 'AWS SDK'],
                'category' => 'web',
                'featured' => true,
                'image' => base_url('connectitwebqa-logo.png'),
                'repo_url' => null,
                'demo_url' => null,
                'created_at' => '2022-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-goldenleaf',
                'title' => 'Golden Leaf Curtain Centre Website',
                'slug' => 'golden-leaf-curtain-centre-website',
                'description' => 'A public-facing WordPress website for Golden Leaf Curtain Centre, showcasing curtain and blinds services, product catalogues, trust badges, and quote request flows for residential and commercial customers.',
                'tech_stack' => ['PHP', 'JavaScript', 'WordPress', 'Lead Forms', 'Mobile Responsive'],
                'category' => 'web',
                'featured' => true,
                'image' => 'https://goldenleaf.com.sg/web/image/website/1/logo/Golden%20Leaf%20Curtain%20Centre?unique=c92241d',
                'repo_url' => null,
                'demo_url' => 'https://goldenleaf.com.sg/',
                'created_at' => '2018-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-chinatown',
                'title' => 'Chinatown Singapore Destination Website',
                'slug' => 'chinatown-singapore-destination-website',
                'description' => 'A public-facing WordPress tourism and district portal for Chinatown Singapore, featuring events, articles, visitor information, walking trails, precinct guides, social channels, and campaign landing pages for exploration and engagement.',
                'tech_stack' => ['PHP', 'JavaScript', 'WordPress', 'Divi', 'Mobile Responsive'],
                'category' => 'web',
                'featured' => true,
                'image' => 'https://chinatown.sg/wp-content/uploads/2024/09/Chinatown_Smith_Street_Shophouses_Available_for_Rental.jpg',
                'repo_url' => null,
                'demo_url' => 'https://chinatown.sg/',
                'created_at' => '2018-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-salarytrackerv2',
                'title' => 'Salary Tracker',
                'slug' => 'salary-tracker',
                'description' => 'A Laravel and React salary management application with secure authentication, Google sign-in, salary maintenance, profile updates, and a banned-word moderation workspace that can scan pasted text, generate AI replies from conversations, and flag blocked terms in the generated response.',
                'tech_stack' => ['PHP', 'JavaScript', 'Laravel', 'React', 'Vite', 'MySQL', 'OpenAI API', 'PWA', 'Mobile Responsive'],
                'category' => 'web',
                'featured' => true,
                'image' => base_url('salarytracker_logo.jpg'),
                'repo_url' => null,
                'demo_url' => 'https://salarytracker.paulzkiesite.xyz/login',
                'created_at' => '2024-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-adsynapse',
                'title' => 'Adsynapse Ad-Tech Platform',
                'slug' => 'adsynapse-ad-tech-platform',
                'description' => 'A multi-tenant ad-tech platform for affiliate tracking, pixel analytics, campaign redirects, retargeting, high-volume data processing, and real-time analytics dashboards. Integrates the Meta Conversions API, DSP reporting adapters, Stripe billing, and AWS S3 media storage, with queues, role-based permissions, activity logs, backups, web push notifications, multi-language support, automated tests, and CI/CD with GitHub Actions.',
                'tech_stack' => ['PHP', 'Laravel', 'React', 'Inertia.js', 'TypeScript', 'Tailwind CSS', 'Recharts', 'MySQL', 'Stripe', 'Meta Conversions API', 'AWS SDK / S3', 'GitHub Actions'],
                'category' => 'web',
                'featured' => true,
                'image' => base_url('images/projects/adsynapse-logo.png'),
                'repo_url' => null,
                'demo_url' => null,
                'created_at' => '2026-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'external-pwakings',
                'title' => 'PWAKings Multi-Tenant SaaS / PWA Platform',
                'slug' => 'pwakings-saas-pwa-platform',
                'description' => 'A multi-tenant SaaS platform for creating installable Progressive Web Apps, with push notifications, custom domains, and Stripe subscription billing. Includes Telegram bot integration, two-factor authentication, JWT, image processing, HTML sanitization, and a GitHub Actions release pipeline.',
                'tech_stack' => ['PHP', 'Laravel', 'JavaScript', 'MySQL', 'PWA', 'Web Push (VAPID)', 'Stripe', 'Telegram Bot API', 'JWT', 'GitHub Actions', 'Mobile Responsive'],
                'category' => 'web',
                'featured' => true,
                'image' => base_url('images/projects/pwakings-logo.svg'),
                'image_bg' => 'dark', // logo has white lettering
                'repo_url' => null,
                'demo_url' => null,
                'created_at' => '2026-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],

            // ---------- n8n automation projects (from the CV) ----------
            [
                'id' => 'n8n-buildhawk',
                'title' => 'BuildHawk: AI Employee Bots',
                'slug' => 'buildhawk-ai-employee-bots',
                'description' => 'Three AI "employee" bots for a residential builder, built in n8n with MySQL: a Contract Admin bot that follows SOPs and drafts proposals, a Finance bot that runs budget checks and overrun alerts, and a Head of Operations bot that sends daily client reports. A human approval gateway is the only path that can write data, each bot has its own MySQL login, the audit log is tamper-proof through database triggers, and Xero is read-only.',
                'tech_stack' => ['n8n', 'AI Agents', 'MySQL', 'Xero API', 'Human Approval Flows', 'Webhooks'],
                'category' => 'automation',
                'featured' => true,
                'image' => base_url('images/projects/n8n-buildhawk.svg'),
                'image_bg' => 'dark',
                'image_fit' => 'cover', // full-bleed illustration, not a logo
                'repo_url' => 'https://github.com/paulzkie/n8n-automation-projects/tree/main/buildhawk-ai-employees',
                'demo_url' => null,
                'created_at' => '2026-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'n8n-trend-to-video',
                'title' => 'AI Trend-to-Video Automation',
                'slug' => 'ai-trend-to-video-automation',
                'description' => 'An n8n workflow that collects social-media trends, analyzes them with AI, generates video prompts, and asks for approval on Telegram before sending the job to a video-generation API. Built with REST APIs, webhooks, JSON data flow, conditional routing, polling, retries, and failure handling.',
                'tech_stack' => ['n8n', 'OpenAI API', 'Telegram Bot API', 'Human Approval Flows', 'Webhooks', 'REST APIs'],
                'category' => 'automation',
                'featured' => true,
                'image' => base_url('images/projects/n8n-trend-to-video.svg'),
                'image_bg' => 'dark',
                'image_fit' => 'cover', // full-bleed illustration, not a logo
                'repo_url' => 'https://github.com/paulzkie/n8n-automation-projects/tree/main/ai-trend-to-video',
                'demo_url' => null,
                'created_at' => '2026-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'id' => 'n8n-brand-creative',
                'title' => 'AI Brand Creative Generation',
                'slug' => 'ai-brand-creative-generation',
                'description' => 'An n8n workflow that generates up to 10 brand-specific marketing images per request using OpenAI image APIs, brand logos and reference assets, with a Google Gemini fallback, retries, image resizing, Telegram delivery, and draft approval prompts.',
                'tech_stack' => ['n8n', 'OpenAI API', 'Google Gemini', 'Telegram Bot API', 'Prompt Engineering'],
                'category' => 'automation',
                'featured' => true,
                'image' => base_url('images/projects/n8n-brand-creative.svg'),
                'image_bg' => 'dark',
                'image_fit' => 'cover', // full-bleed illustration, not a logo
                'repo_url' => 'https://github.com/paulzkie/n8n-automation-projects/tree/main/ai-brand-creative',
                'demo_url' => null,
                'created_at' => '2026-01-01 00:00:00',
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];
    }

    /**
     * The first $limit projects marked as featured, in list order.
     */
    public static function featured(int $limit = 3): array
    {
        $featured = array_values(array_filter(self::all(), static fn (array $p): bool => ! empty($p['featured'])));

        return array_slice($featured, 0, $limit);
    }
}
