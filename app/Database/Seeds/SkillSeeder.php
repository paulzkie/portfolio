<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

/**
 * Skills shown on the About page, taken from the "Technical Skills" section
 * of Paul_Fradejas_CV_2026_updated (Dec 2026). Groups keep the CV's order.
 *
 * The About page shows skills as chips without levels (the CV has no levels).
 * The `level` column is still required, so items that were rated before keep
 * that rating and everything else gets the column default.
 */
class SkillSeeder extends Seeder
{
    private const GROUPS = [
        'AI & Automation' => [
            'n8n', 'Workflow Orchestration', 'Webhooks', 'OpenAI API', 'Claude / Anthropic API',
            'Claude Agent SDK', 'Google Gemini', 'MCP Servers (OAuth)', 'AI Agents', 'Telegram Bot API',
            'Human Approval Flows', 'Prompt Engineering', 'FLUX.2 (image)', 'LTX-Video', 'edge-tts (voice)',
        ],
        'Backend' => [
            'PHP', 'Laravel', 'CodeIgniter', 'Node.js', 'NestJS', 'Express', 'REST APIs',
            'WebSockets / Socket.IO', 'Server-Sent Events', 'WebRTC', 'Queues & Background Jobs',
            'Multi-Tenancy (stancl/tenancy)', 'MVC Architecture', 'Prisma ORM', 'Zod',
        ],
        'Frontend' => [
            'React', 'Vue.js', 'TypeScript', 'JavaScript', 'Inertia.js', 'Tailwind CSS',
            'Radix UI / shadcn', 'TanStack Query', 'React Router', 'Recharts', 'i18next', 'Tiptap',
            'PDF.js', 'Vite', 'HTML5', 'CSS3', 'Sass', 'Bootstrap',
        ],
        'Desktop & PWA' => [
            'Progressive Web Apps', 'vite-plugin-pwa', 'Service Workers / Workbox', 'Web Push (VAPID)',
            'Prerendering for SEO', 'Electron', 'electron-builder', 'nut.js',
        ],
        'Database' => [
            'MySQL', 'MariaDB', 'SQLite', 'Query Optimization', 'Database Design', 'Triggers',
            'Role-Based DB Users', 'Audit Logging',
        ],
        'Integrations & Payments' => [
            'Stripe', 'Meta Conversions API', 'AWS SDK / S3', 'Google OAuth', 'Microsoft Entra ID',
            'Google Drive API', 'Google Cross-Account Protection', 'IMAP / SMTP (IMAP IDLE)', 'ImapFlow',
            'Nodemailer', 'Xero API', 'Cloudflare Turnstile', 'SendX', 'Google Authenticator 2FA', 'JWT',
        ],
        'Security & Auth' => [
            'Laravel Fortify', 'Laravel Sanctum', 'Spatie Permissions', 'TOTP Two-Factor Auth',
            'AES-256-GCM Encryption', 'scrypt Hashing', 'PBKDF2 / HMAC Login', 'E2E Encrypted WebRTC',
            'SSRF Protection', 'Rate Limiting', 'Secret Rotation', 'HTML Sanitization', 'API Security',
            'Activity Logs',
        ],
        'Testing & Quality' => [
            'Pest', 'PHPUnit', 'Laravel Dusk', 'Vitest', 'Testing Library', 'Supertest', 'Playwright',
            'Lighthouse', 'axe-core', 'ESLint', 'Prettier', 'Laravel Pint', 'Oxlint',
        ],
        'SEO' => [
            'On-Page SEO', 'Technical SEO', 'Schema.org / JSON-LD', 'Open Graph & Twitter Cards',
            'Core Web Vitals', 'Google Search Console', 'Google Analytics', 'Yoast SEO', 'Rank Math',
        ],
        'Cloud / DevOps' => [
            'GitHub Actions', 'Oracle Cloud (OCI)', 'AWS S3', 'Cloudflare', 'Cloudflare Tunnel', 'Linux',
            'Caddy', 'systemd', 'Bash', 'Encrypted Backups (age)', 'Staging Environments',
            'Laravel Nightwatch', 'Git', 'GitHub', 'WAMP',
        ],
        'Tools & Practices' => [
            'Claude Code', 'Jira', 'Figma', 'Postman', 'Agile / Sprints', 'Code Review',
            'Requirements Gathering', 'AI-Assisted Development', 'SaaS Development',
        ],
    ];

    /** Ratings carried over from the previous skills list. */
    private const PREVIOUS_LEVELS = [
        'PHP' => 'expert', 'CodeIgniter' => 'expert', 'Laravel' => 'advanced', 'Node.js' => 'advanced',
        'Express' => 'advanced', 'MySQL' => 'expert', 'Vue.js' => 'expert', 'React' => 'advanced',
        'JavaScript' => 'expert', 'TypeScript' => 'advanced', 'HTML5' => 'expert', 'CSS3' => 'expert',
        'Bootstrap' => 'expert', 'Tailwind CSS' => 'advanced', 'Git' => 'expert', 'Linux' => 'advanced',
        'Vite' => 'advanced',
    ];

    public function run()
    {
        $now = date('Y-m-d H:i:s');
        $data = [];

        foreach (self::GROUPS as $category => $names) {
            foreach ($names as $name) {
                $data[] = [
                    'name' => $name,
                    'level' => self::PREVIOUS_LEVELS[$name] ?? 'intermediate',
                    'category' => $category,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        }

        // Replace the whole list so re-running the seeder never duplicates rows
        $this->db->table('skills')->truncate();
        $this->db->table('skills')->insertBatch($data);
    }
}
