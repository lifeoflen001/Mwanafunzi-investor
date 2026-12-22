<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PhaseOneCompanyPositioningTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    public function test_phase_one_public_positioning_and_routes_are_rendered(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Practical education.')
            ->assertSee('Useful software.')
            ->assertSee('Professional creative work.')
            ->assertSee('public-hero-accent-label', false)
            ->assertSee('Explore our divisions')
            ->assertSee('Student of Money')
            ->assertSee('What can we help you do?')
            ->assertDontSee('id="how-we-work"', false)
            ->assertDontSee('Work that shows what we can do.')
            ->assertDontSee('mother-home-team-grid')
            ->assertDontSee('Explore Tools');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('A practical team across education, software and creative work.')
            ->assertSee('Three focused areas of work.')
            ->assertSee('Financial Academy')
            ->assertSee('Digital Software')
            ->assertSee('Creative Studio');

        $aboutPage = Page::where('key', 'about')->firstOrFail();
        $teamSection = $aboutPage->sections()->where('key', 'team')->first();

        if ($teamSection) {
            $teamSection->update(['body' => '<br>']);

            $this->get(route('about'))
                ->assertOk()
                ->assertDontSee('&lt;br&gt;', false);
        }

        $this->get(route('services'))
            ->assertOk()
            ->assertSee('Services for learning, business operations and creative production.')
            ->assertSee('Start with the kind of help you need.')
            ->assertSee('Explore courses')
            ->assertSee('Discuss a software project')
            ->assertSee('Discuss a photography project');
    }
}
