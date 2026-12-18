<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $page = DB::table('pages')->where('key', 'home')->first();

        if (! $page) {
            return;
        }

        $updates = [];

        if (in_array($page->hero_eyebrow, [null, 'Financial education for life', 'Mwanafunzi Investor | Tanzania'], true)) {
            $updates['hero_eyebrow'] = 'MWANAFUNZI INVESTOR | TANZANIA';
        }

        if (in_array($page->hero_title, [null, 'Become a', 'Practical education. Useful software. Professional creative work.'], true)) {
            $updates['hero_title'] = 'Practical education. Business software. Creative production.';
            $updates['hero_highlight'] = null;
        }

        if (blank($page->hero_summary) || str_contains((string) $page->hero_summary, 'Systematic Investments.') || str_contains((string) $page->hero_summary, 'three focused services')) {
            $updates['hero_summary'] = 'Mwanafunzi Investor brings together financial education, custom software development, and photography and video production for individuals and organisations.';
        }

        if (in_array($page->hero_primary_label, [null, 'Start Learning', 'Explore our divisions'], true)) {
            $updates['hero_primary_label'] = 'Explore our divisions';
            $updates['hero_primary_url'] = '#divisions';
        }

        if (in_array($page->hero_secondary_label, [null, 'Explore Tools', 'Contact the team'], true)) {
            $updates['hero_secondary_label'] = 'Contact the team';
            $updates['hero_secondary_url'] = '/contact';
        }

        if (in_array($page->hero_note, [null, 'Forex Education • Risk Management • Trading Systems • Portfolio Thinking'], true)) {
            $updates['hero_note'] = 'Financial Academy · Digital Software · Creative Studio';
        }

        if ($updates) {
            $updates['updated_at'] = now();
            DB::table('pages')->where('id', $page->id)->update($updates);
        }
    }

    public function down(): void
    {
        // The homepage content is editable CMS data; do not restore generic legacy copy.
    }
};
