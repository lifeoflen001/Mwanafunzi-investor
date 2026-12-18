<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->updateHomePage();
        $this->updateAboutPage();
        $this->updateServicesPage();
        $this->updateNavigation();
        $this->updateGlobalCopy();
    }

    public function down(): void
    {
        // Content and navigation changes are deliberately non-destructive.
        // Administrators may edit these records after deployment.
    }

    private function updateHomePage(): void
    {
        $page = DB::table('pages')->where('key', 'home')->first();
        if (! $page) {
            return;
        }

        $updates = [];
        if (in_array($page->hero_eyebrow, [null, 'Financial education for life'], true)) {
            $updates['hero_eyebrow'] = 'Mwanafunzi Investor | Tanzania';
        }
        if (in_array($page->hero_title, [null, 'Become a'], true)) {
            $updates['hero_title'] = 'Practical education. Useful software. Professional creative work.';
            $updates['hero_highlight'] = null;
        }
        if (str_contains((string) $page->hero_summary, 'Systematic Investments.') || blank($page->hero_summary)) {
            $updates['hero_summary'] = 'Mwanafunzi Investor brings together three focused services: financial education for disciplined learning, custom software for business operations, and photography and video production for people and organisations.';
        }
        if (in_array($page->hero_primary_label, [null, 'Start Learning'], true)) {
            $updates['hero_primary_label'] = 'Explore our divisions';
            $updates['hero_primary_url'] = '#divisions';
        }
        if (in_array($page->hero_secondary_label, [null, 'Explore Tools'], true)) {
            $updates['hero_secondary_label'] = 'Contact the team';
            $updates['hero_secondary_url'] = '/contact';
        }
        if (in_array($page->hero_note, [null, 'Forex Education • Risk Management • Trading Systems • Portfolio Thinking'], true)) {
            $updates['hero_note'] = 'Financial Academy · Digital Software · Creative Studio';
        }
        if (in_array($page->hero_aside, [null, "For the person who wants\nto understand, not predict."], true)) {
            $updates['hero_aside'] = "Three focused services.\nOne practical next step.";
            $updates['hero_aside_index'] = '01 / 03';
        }
        if (in_array($page->seo_title, [null, 'Mwanafunzi Investor — Become a Student of Money'], true)) {
            $updates['seo_title'] = 'Mwanafunzi Investor | Education, Software & Creative Services';
        }
        if (str_contains((string) $page->seo_description, 'Financial education for systematic trading')) {
            $updates['seo_description'] = 'Explore Financial Academy, Digital Software and Creative Studio at Mwanafunzi Investor in Tanzania.';
        }
        if ($updates) {
            $updates['updated_at'] = now();
            DB::table('pages')->where('id', $page->id)->update($updates);
        }

        $this->updateSectionIfDefault('home', 'divisions', [
            'Choose where the work takes you.',
            'One brand, three focused divisions. Start with the part of the work that matters most to you now.',
        ], 'What can we help you do?', 'Choose the service that matches what you need. Each division has its own services, portfolio and enquiry process.');

        $this->updateSectionIfDefault('home', 'final_cta', [
            "Markets will always be uncertain. Your process doesn't have to be.",
            'Become a Student of Money.',
        ], 'Start with the work you need done.', 'Tell us whether you want to learn, build a digital solution or create visual content. We will direct your enquiry to the relevant team.', [
            'cta_label' => 'Contact the team',
            'cta_url' => '/contact',
        ]);
    }

    private function updateAboutPage(): void
    {
        $page = DB::table('pages')->where('key', 'about')->first();
        if (! $page) {
            return;
        }

        $updates = [];
        if (in_array($page->hero_title, [null, 'Become trustworthy with the decisions in front of you.'], true)) {
            $updates['hero_title'] = 'A practical team across education, software and creative work.';
        }
        if (str_contains((string) $page->hero_summary, 'Mwanafunzi means student') || blank($page->hero_summary)) {
            $updates['hero_summary'] = 'Mwanafunzi Investor is a Tanzanian company bringing together three areas of work: Financial Academy, Digital Software and Creative Studio.';
        }
        if (in_array($page->seo_title, [null, 'About — Mwanafunzi Investor'], true)) {
            $updates['seo_title'] = 'About Mwanafunzi Investor | Our Team & Services';
        }
        if ($updates) {
            $updates['updated_at'] = now();
            DB::table('pages')->where('id', $page->id)->update($updates);
        }

        $story = $this->section('about', 'philosophy');
        if ($story) {
            $payload = json_decode($story->payload ?: '{}', true) ?: [];
            $changed = false;
            if (($payload['who_body'] ?? null) === 'Mwanafunzi Investor is a financial education platform built around systematic thinking, probability, disciplined execution, risk management and continuous learning.') {
                $payload['who_body'] = 'Mwanafunzi Investor brings together financial education, custom software development and creative production through three focused areas of work.';
                $changed = true;
            }
            if (($payload['story_body'] ?? null) === 'The platform exists for people who want to understand markets without the hype. Student of Money is the philosophy behind the work: learn carefully, practise deliberately, review honestly and keep improving. Real updates. Real journey.') {
                $payload['story_body'] = 'We help people develop their understanding of financial markets, help organisations improve the way they work through digital systems, and create photography and video content for people, brands and organisations.';
                $changed = true;
            }
            if ($changed) {
                DB::table('page_sections')->where('id', $story->id)->update(['payload' => json_encode($payload, JSON_UNESCAPED_UNICODE), 'updated_at' => now()]);
            }
        }

        $this->updateSectionIfDefault('about', 'approach', [
            'Risk first. Process always.',
            'We study the relationships behind price, turn ideas into rules, respect sample size and make the cost of being wrong visible before acting. That is education for the long game.',
        ], 'Useful work, clear expectations.', 'We start by understanding the need, agree what can realistically be delivered, communicate clearly during the work and review the result before handover. The details differ by division, but the principle is the same: useful work, clear expectations and responsible delivery.', [
            'cta_label' => 'Contact the relevant division',
            'cta_url' => '/contact',
        ]);

        $pageId = $page->id;
        $hasWhatWeDo = DB::table('page_sections')
            ->where(['page_id' => $pageId, 'key' => 'what-we-do'])
            ->exists();

        if (! $hasWhatWeDo) {
            DB::table('page_sections')->insert([
                'page_id' => $pageId,
                'section_type' => 'split_content',
                'key' => 'what-we-do',
                'heading' => 'Three focused areas of work.',
                'body' => 'Each division has its own services, portfolio and next step, while the company remains connected by the same practical approach.',
                'payload' => json_encode(['eyebrow' => 'What we do'], JSON_UNESCAPED_UNICODE),
                'sort_order' => 18,
                'is_enabled' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    private function updateServicesPage(): void
    {
        $page = DB::table('pages')->where('key', 'services')->first();
        if (! $page) {
            return;
        }

        $updates = [];
        if (in_array($page->hero_title, [null, 'Services built around real business needs'], true)) {
            $updates['hero_title'] = 'Services for learning, business operations and creative production.';
        }
        if (str_contains((string) $page->hero_summary, 'Digital software, websites and operational tools') || blank($page->hero_summary)) {
            $updates['hero_summary'] = 'Explore the three areas of work at Mwanafunzi Investor. Whether you want structured financial education, a digital system for your organisation or professional photography and video, each division provides a clear route to the right information.';
        }
        if (in_array($page->hero_primary_label, [null, 'Start a project'], true)) {
            $updates['hero_primary_label'] = 'Explore our divisions';
            $updates['hero_primary_url'] = '#divisions';
        }
        if ($updates) {
            $updates['updated_at'] = now();
            DB::table('pages')->where('id', $page->id)->update($updates);
        }

        $this->updateSectionIfDefault('services', 'divisions', [
            'Choose the part of the work you need.',
            'Three connected divisions, each with its own route into the work.',
        ], 'Choose the service that matches what you need.', 'Explore the three areas of work at Mwanafunzi Investor and move to the division with the right information and next step.');
        $this->updateSectionIfDefault('services', 'final-cta', [
            'Tell me what you are trying to build.',
        ], 'Not sure where to start?', 'Send a general enquiry and tell us what you need. We will direct it to the relevant team.', [
            'cta_label' => 'Contact the team',
            'cta_url' => '/contact',
        ]);
    }

    private function updateNavigation(): void
    {
        $this->updateNavigationItem('header', 'learn', ['label' => 'Financial Academy', 'route_name' => 'forex-academy', 'sort_order' => 10]);
        $this->updateNavigationItem('header', 'journal', ['label' => 'Insights', 'route_name' => 'blog', 'sort_order' => 40]);
        foreach (['courses', 'tools'] as $routeName) {
            DB::table('navigation_items')->where('location', 'header')->where('route_name', $routeName)->whereIn('label', ['Courses', 'Tools'])->update(['is_visible' => false, 'updated_at' => now()]);
        }
        $this->ensureNavigationItem('header', 'Our divisions', 'services', 20);
        $this->ensureNavigationItem('header', 'Projects', 'projects', 30);
        $this->updateNavigationItem('header', 'about', ['label' => 'About', 'route_name' => 'about', 'sort_order' => 35]);
        $this->updateNavigationItem('header', 'contact', ['label' => 'Contact', 'route_name' => 'contact', 'sort_order' => 50, 'cta_style' => 'button']);
    }

    private function updateGlobalCopy(): void
    {
        $values = [
            'footer_copy' => ['Student of Money.\\nProbability. Systems. Discipline.', 'Education, software and creative work for practical needs.'],
            'footer_brand_context' => ['Clear, practical lessons on markets, risk and probability.', 'Mwanafunzi Investor works across financial education, digital software and creative production. Choose a division to explore its services, work and next steps.'],
            'default_seo_title' => ['Mwanafunzi Investor — Become a Student of Money', 'Mwanafunzi Investor | Education, Software & Creative Services'],
            'default_seo_description' => ['Financial education for systematic trading, probability, risk management and disciplined portfolio thinking.', 'Explore Financial Academy, Digital Software and Creative Studio at Mwanafunzi Investor in Tanzania.'],
        ];
        foreach ($values as $key => [$old, $new]) {
            DB::table('site_settings')->where('key', $key)->where('value', $old)->update(['value' => $new, 'updated_at' => now()]);
        }
    }

    private function updateSectionIfDefault(string $pageKey, string $sectionKey, array $oldValues, string $heading, string $body, array $extra = []): void
    {
        $pageId = DB::table('pages')->where('key', $pageKey)->value('id');
        if (! $pageId) {
            return;
        }
        $section = DB::table('page_sections')->where(['page_id' => $pageId, 'key' => $sectionKey])->first();
        if (! $section || (! in_array($section->heading, $oldValues, true) && ! in_array($section->body, $oldValues, true))) {
            return;
        }
        DB::table('page_sections')->where('id', $section->id)->update(array_merge(['heading' => $heading, 'body' => $body, 'updated_at' => now()], $extra));
    }

    private function section(string $pageKey, string $sectionKey): ?object
    {
        $pageId = DB::table('pages')->where('key', $pageKey)->value('id');
        return $pageId ? DB::table('page_sections')->where(['page_id' => $pageId, 'key' => $sectionKey])->first() : null;
    }

    private function updateNavigationItem(string $location, string $routeName, array $updates): void
    {
        DB::table('navigation_items')->where('location', $location)->where('route_name', $routeName)->update(array_merge($updates, ['updated_at' => now()]));
    }

    private function ensureNavigationItem(string $location, string $label, string $routeName, int $sortOrder): void
    {
        $exists = DB::table('navigation_items')->where('location', $location)->where('route_name', $routeName)->exists();
        if ($exists) {
            return;
        }
        DB::table('navigation_items')->insert([
            'location' => $location,
            'menu_group' => 'primary',
            'label' => $label,
            'route_name' => $routeName,
            'target' => '_self',
            'cta_style' => 'link',
            'sort_order' => $sortOrder,
            'is_visible' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
