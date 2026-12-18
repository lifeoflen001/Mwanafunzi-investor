<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $this->repairAboutLegacyCopy();
        $this->repairHomepageLegacyCta();
    }

    public function down(): void
    {
        // These are content corrections. Do not restore legacy copy on rollback.
    }

    private function repairAboutLegacyCopy(): void
    {
        $page = DB::table('pages')->where('key', 'about')->first();

        if (! $page) {
            return;
        }

        $updates = [];

        if (in_array($page->hero_title, [null, 'Student of money', 'Become trustworthy with the decisions in front of you.'], true)) {
            $updates['hero_title'] = 'A practical team across education, software and creative work.';
        }

        if (in_array($page->hero_summary, [
            null,
            'Mwanafunzi Investor is a Tanzanian company bringing together three areas of work: Financial Academy, Digital Software and Creative Studio.',
        ], true)) {
            $updates['hero_summary'] = 'Mwanafunzi Investor is a Tanzanian company bringing together three areas of work: Financial Academy, Digital Software and Creative Studio. We help people develop their understanding of financial markets, help organisations improve the way they work through digital systems, and create photography and video content for people, brands and organisations.';
        }

        if ($updates) {
            $updates['updated_at'] = now();
            DB::table('pages')->where('id', $page->id)->update($updates);
        }
    }

    private function repairHomepageLegacyCta(): void
    {
        $section = DB::table('page_sections')
            ->join('pages', 'pages.id', '=', 'page_sections.page_id')
            ->where('pages.key', 'home')
            ->where('page_sections.key', 'final_cta')
            ->select('page_sections.id', 'page_sections.payload')
            ->first();

        if (! $section) {
            return;
        }

        $payload = json_decode($section->payload ?: '{}', true) ?: [];

        if (($payload['secondary_cta_label'] ?? null) !== 'Explore Tools') {
            return;
        }

        $payload['secondary_cta_label'] = 'Explore our divisions';
        $payload['secondary_cta_url'] = '#divisions';

        DB::table('page_sections')->where('id', $section->id)->update([
            'payload' => json_encode($payload, JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ]);
    }
};
