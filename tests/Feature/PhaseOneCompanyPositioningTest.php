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
            ->assertSee('Business software.')
            ->assertSee('Creative production.')
            ->assertSee('Mwanafunzi Investor brings together financial education, custom software development, and photography and video production for individuals and organisations.')
            ->assertSee('Explore our divisions')
            ->assertSee('Explore what we do')
            ->assertSee('Financial Academy')
            ->assertSee('Digital Software')
            ->assertSee('Creative Studio')
            ->assertSee('Student of Money')
            ->assertSee('How we work')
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
            ->assertSee('Request a creative quote');
    }
}
