<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Skill;
use App\Models\User;
use Illuminate\Database\Seeder;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->firstOrCreate(
            ['email' => 'zillur.web@gmail.com'],
            [
                'name' => 'Zillur Rahman',
                'password' => 'ChangeMe-2026',
            ],
        );

        if (! Setting::query()->exists()) {
            foreach ($this->settings() as $key => $value) {
                Setting::query()->create(['key' => $key, 'value' => $value]);
            }
        }

        if (! Service::query()->exists()) {
            foreach ($this->services() as $index => $service) {
                Service::query()->create($service + ['sort_order' => $index + 1, 'is_active' => true]);
            }
        }

        if (! Project::query()->exists()) {
            foreach ($this->projects() as $index => $project) {
                Project::query()->create($project + ['sort_order' => $index + 1, 'is_active' => true]);
            }
        }

        if (! Experience::query()->exists()) {
            foreach ($this->experiences() as $index => $experience) {
                Experience::query()->create($experience + ['sort_order' => $index + 1, 'is_active' => true]);
            }
        }

        if (! Skill::query()->exists()) {
            foreach ($this->skills() as $index => $skill) {
                Skill::query()->create($skill + ['sort_order' => $index + 1, 'is_active' => true]);
            }
        }

        Setting::flushCache();
    }

    /**
     * @return array<string, string>
     */
    private function settings(): array
    {
        return [
            'logo_text' => 'ZR.',
            'first_name' => 'Zillur',
            'last_name' => 'Rahman',
            'role' => 'Software engineer, PHP & Laravel',
            'years_stat' => '4+',
            'years_label' => 'Years writing PHP',
            'projects_stat' => '70+',
            'projects_label' => 'Projects shipped',
            'eyebrow' => 'Open for new work',
            'hero_description' => 'I build Laravel apps that shops, schools, and streaming businesses run every day. Most of my time goes into POS and accounts, payment APIs, and IPTV platforms that have to stay up when the evening rush hits.',
            'hero_tags' => "Laravel\nPHP\nMySQL\nPostgreSQL\nMongoDB\nREST APIs\nPOS\nERP\nIPTV / OTT\nReact\nNext.js\nPayments\nLinux",
            'primary_button' => 'See the work',
            'secondary_button' => 'Write to me',
            'about_tag' => 'A bit about me',
            'about_heading' => 'I like the unglamorous',
            'about_accent' => 'parts of software',
            'about_paragraph_one' => 'I\'m Zillur. I\'ve been writing PHP for a bit over four years, mostly Laravel, from Dhaka. The work I enjoy is the kind where the numbers have to match: stock that agrees with the shelf, an invoice that adds up, a payment that doesn\'t vanish at 11pm.',
            'about_paragraph_two' => 'I still read my own code a month later. If the next person can\'t follow it, I rewrite it. The timelines I give are the ones I can actually keep.',
            'about_highlights' => "PHP 5.6 through 8\nLaravel\nCodeIgniter\nMySQL, MongoDB, PostgreSQL\nMVC and readable structure\nREST APIs\nPayment gateways\nPOS systems\nAccounting software\nE-commerce\nIPTV and streaming\nBootstrap\nReact\nNext.js\nJavaScript and jQuery\nGit, Linux, FFmpeg",
            'about_passion' => 'Shipping software people rely on',
            'about_button' => 'Let\'s talk about the project',
            'skills_tag' => 'What I use',
            'skills_heading' => 'Tools I',
            'skills_accent' => 'actually reach for',
            'skills_intro' => 'Not a shopping list. These are the things I use when a project has to go live and then keep running.',
            'services_tag' => 'How I can help',
            'services_heading' => 'Work I',
            'services_accent' => 'take on',
            'services_intro' => 'Tell me what the business needs to do. I\'ll build the part that has to hold together.',
            'experience_tag' => 'Work',
            'experience_heading' => 'Where I\'ve',
            'experience_accent' => 'been writing code',
            'experience_intro' => 'Three places so far. The through-line is PHP, business software, and staying until the thing actually works.',
            'projects_tag' => 'Selected work',
            'projects_heading' => 'A few things',
            'projects_accent' => 'I\'ve shipped',
            'projects_intro' => 'Some of this is client work, so I can\'t put a public link on every card. The ones I can, I have.',
            'contact_tag' => 'Say hello',
            'contact_heading' => 'Tell me what',
            'contact_accent' => 'you\'re building',
            'contact_intro' => 'A short note is enough: what it needs to do, and when you need it. I read the messages myself.',
            'email' => 'zillur.web@gmail.com',
            'phone_display' => '+880 17-2434-3609',
            'whatsapp_url' => 'https://wa.me/8801724343698',
            'linkedin_url' => 'https://linkedin.com/in/zillur-rahman-22bb01185',
            'linkedin_label' => 'linkedin.com/in/zillur-rahman-22bb01185',
            'github_url' => 'https://github.com/zillur-web',
            'github_label' => 'github.com/zillur-web',
            'footer_note' => 'Built in Dhaka, with Laravel.',
            'meta_title' => 'Zillur Rahman — PHP & Laravel engineer in Dhaka',
            'meta_description' => 'Zillur Rahman is a PHP and Laravel engineer in Dhaka. He builds shop, accounting, payment, and IPTV systems, and is open to new projects.',
        ];
    }

    /**
     * @return list<array<string, string>>
     */
    private function services(): array
    {
        return [
            ['icon' => '✎', 'title' => 'Custom web applications', 'description' => 'I take a Laravel app from the first database sketch through to the server it runs on. The aim is something your team can still change after I\'ve left.'],
            ['icon' => '⇄', 'title' => 'Laravel APIs', 'description' => 'APIs with login, clear errors, and notes another developer can follow. Useful when a mobile app and a website need the same data.'],
            ['icon' => '৳', 'title' => 'Payment gateways', 'description' => 'bKash, Nagad, EPS, Stripe, PayPal, SSLCommerz. I spend the time on the awkward parts: failed callbacks, duplicate webhooks, and money that has to reconcile.'],
            ['icon' => '▦', 'title' => 'POS and accounting', 'description' => 'Counter sales, stock, invoices, and the reports someone actually opens at the end of the day. I\'ve done this for more than one branch.'],
            ['icon' => '▶', 'title' => 'IPTV and OTT platforms', 'description' => 'Subscriptions, reseller panels, billing, and the streaming side with FFmpeg. I work on a platform that already serves 20,000+ subscribers.'],
            ['icon' => '▣', 'title' => 'Databases', 'description' => 'MySQL, PostgreSQL, and MongoDB. I design the tables first, then fix the queries that get slow once real data shows up.'],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function projects(): array
    {
        return [
            [
                'title' => 'POS for multi-branch shops',
                'category' => 'Shop software',
                'description' => 'Sales at the counter, stock that updates, barcode lookup, and a report the owner can trust across branches.',
                'icon' => '▦',
                'gradient' => 'linear-gradient(145deg, #2c241c, #4d3b2a)',
                'techs' => ['Laravel', 'PHP', 'MySQL', 'jQuery'],
            ],
            [
                'title' => 'Shop that sells online',
                'category' => 'E-commerce',
                'description' => 'Products, cart, orders, and payments in one place. Built so a small team can add stock without calling a developer every time.',
                'icon' => '◻',
                'gradient' => 'linear-gradient(145deg, #1e2430, #3a3328)',
                'techs' => ['Laravel', 'React', 'MySQL', 'Stripe'],
            ],
            [
                'title' => 'Accounts that add up',
                'category' => 'Finance',
                'description' => 'Invoices, expenses, and reports on top of double-entry bookkeeping. The point was to stop the month-end spreadsheet.',
                'icon' => '≡',
                'gradient' => 'linear-gradient(145deg, #241c28, #3d2e24)',
                'techs' => ['Laravel', 'PHP', 'MySQL'],
            ],
            [
                'title' => 'Gammaflix IPTV / OTT',
                'category' => 'Streaming',
                'description' => 'Subscriptions, a reseller panel, billing, and live delivery. This one is public — it serves 20,000+ subscribers.',
                'icon' => '▶',
                'gradient' => 'linear-gradient(145deg, #1a1614, #3a241c)',
                'techs' => ['Laravel', 'REST API', 'MySQL', 'MongoDB', 'React', 'FFmpeg'],
                'live_url' => 'https://www.gammaflix.com',
            ],
            [
                'title' => 'One API for local payments',
                'category' => 'Payments',
                'description' => 'bKash, Nagad, EPS, and TeleCash behind a single Laravel API, with webhooks and a way to see what actually settled.',
                'icon' => '৳',
                'gradient' => 'linear-gradient(145deg, #1c2820, #3d4a32)',
                'techs' => ['Laravel', 'REST API', 'bKash', 'Nagad', 'EPS'],
            ],
            [
                'title' => 'Warehouse stock',
                'category' => 'Operations',
                'description' => 'What came in, what went out, who supplied it, and a warning before the shelf is empty.',
                'icon' => '▣',
                'gradient' => 'linear-gradient(145deg, #222028, #3a342c)',
                'techs' => ['Laravel', 'PHP', 'MySQL', 'Bootstrap'],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function experiences(): array
    {
        return [
            [
                'period' => 'Jan 2025 — Present · about 1.5 years',
                'title' => 'Software Engineer (PHP, Laravel)',
                'company' => 'Gamma Soft Ltd. · Dhaka',
                'description' => 'I lead work on an IPTV/OTT platform with 20,000+ subscribers, a multi-branch POS, payment gateways, and an education system. Day to day that is Laravel and CodeIgniter, React or Next.js where the screen needs it, Ubuntu servers, and FFmpeg for video. I also review code and sit with junior developers when they get stuck.',
                'tags' => ['PHP', 'Laravel', 'CodeIgniter', 'REST API', 'MySQL', 'MongoDB', 'React', 'Next.js', 'IPTV', 'Payments', 'Git', 'Ubuntu', 'FFmpeg'],
            ],
            [
                'period' => 'Apr 2022 — Dec 2024 · 2.5+ years',
                'title' => 'PHP Laravel Developer',
                'company' => 'Soft Host IT · Dhaka',
                'description' => 'I built and looked after accounting, ERP, and inventory apps. A lot of the job was reports, calculations that had to be right, and bugs a customer could feel. I led a team of seven and kept an eye on the code and the dates we had promised.',
                'tags' => ['Laravel', 'PHP', 'E-commerce', 'Payment APIs', 'jQuery', 'React', 'Cloud servers'],
            ],
            [
                'period' => 'Mar 2021 — Dec 2021 · under a year',
                'title' => 'Junior Software Developer',
                'company' => 'Evna Care · France · Remote',
                'description' => 'My first proper job, remote, on a hospital product. I worked on PHP pages, MySQL, and a Bootstrap front end, and learned what a real release cycle feels like.',
                'tags' => ['PHP', 'MySQL', 'JavaScript', 'Bootstrap'],
            ],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function skills(): array
    {
        return [
            ['category' => 'Backend', 'name' => 'PHP 5.6 to 8+', 'percent' => 95],
            ['category' => 'Backend', 'name' => 'Laravel and CodeIgniter', 'percent' => 95],
            ['category' => 'Backend', 'name' => 'REST APIs', 'percent' => 92],
            ['category' => 'Backend', 'name' => 'Payment integration', 'percent' => 88],
            ['category' => 'Data and servers', 'name' => 'MySQL, MongoDB, PostgreSQL', 'percent' => 92],
            ['category' => 'Data and servers', 'name' => 'Ubuntu server', 'percent' => 82],
            ['category' => 'Data and servers', 'name' => 'Docker', 'percent' => 90],
            ['category' => 'Data and servers', 'name' => 'Git', 'percent' => 93],
            ['category' => 'Data and servers', 'name' => 'FFmpeg and HLS', 'percent' => 60],
            ['category' => 'Frontend', 'name' => 'HTML, CSS, Bootstrap', 'percent' => 88],
            ['category' => 'Frontend', 'name' => 'JavaScript and jQuery', 'percent' => 85],
            ['category' => 'Frontend', 'name' => 'React', 'percent' => 94],
            ['category' => 'Frontend', 'name' => 'Next.js', 'percent' => 82],
            ['category' => 'Systems I know well', 'name' => 'POS and ERP', 'percent' => 98],
            ['category' => 'Systems I know well', 'name' => 'Accounting systems', 'percent' => 95],
            ['category' => 'Systems I know well', 'name' => 'Payment gateways', 'percent' => 90],
            ['category' => 'Systems I know well', 'name' => 'IPTV and streaming', 'percent' => 85],
            ['category' => 'Systems I know well', 'name' => 'E-commerce', 'percent' => 92],
        ];
    }
}
