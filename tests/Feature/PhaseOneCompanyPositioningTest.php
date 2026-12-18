<?php

namespace Tests\Feature;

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
            ->assertSee('Explore our divisions')
            ->assertSee('What can we help you do?')
            ->assertSee('How we work');

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('A practical team across education, software and creative work.')
            ->assertSee('Three focused areas of work.')
            ->assertSee('Financial Academy')
            ->assertSee('Digital Software')
            ->assertSee('Creative Studio');

        $this->get(route('services'))
            ->assertOk()
            ->assertSee('Services for learning, business operations and creative production.')
            ->assertSee('Start with the kind of help you need.')
            ->assertSee('Explore courses')
            ->assertSee('Discuss a software project')
            ->assertSee('Request a creative quote');
    }
}
