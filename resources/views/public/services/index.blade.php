@extends('layouts.public')

@php
    $pageSections = $page?->sections?->where('is_enabled', true)->keyBy('key') ?? collect();
    $divisionsSection = $pageSections->get('divisions');
    $finalCtaSection = $pageSections->get('final-cta');
@endphp
@section('title', $page?->seo_title ?: 'Services — Mwanafunzi Investor')
@section('description', $page?->seo_description ?: 'Digital software, websites and operational tools shaped around real business needs.')
@section('canonical', $page?->canonical_url ?: route('services'))

@section('content')
<x-public-hero class="public-page-hero services-hero" :eyebrow="$page?->hero_eyebrow ?: 'Mwanafunzi Investor / Services'" :title="$page?->hero_title ?: 'Services for learning, business operations and creative production.'" :title-html="$page?->hero_highlight ? e($page->hero_title ?: 'Services').'<br><em>'.e($page->hero_highlight).'</em>' : null" :summary="$page?->hero_summary ?: 'Explore the three areas of work at Mwanafunzi Investor. Whether you want structured financial education, a digital system for your organisation or professional photography and video, each division provides a clear route to the right information.'" :image="$page?->hero_image" :overlay="$page?->hero_overlay ?: 'strong'" setting="hero_tools_image" :fallback-image="config('public.hero_defaults.modules')">
    <a class="button button-accent" href="{{ \App\Support\Seo::resolve($page?->hero_primary_url, '#divisions') }}">{{ $page?->hero_primary_label ?: 'Explore our divisions' }} <span aria-hidden="true">↗</span></a>
</x-public-hero>

@if($divisionsSection && $businessUnits->isNotEmpty())
<section class="platform-section portfolio-divisions-section" id="divisions">
    <div class="container">
        <div class="split-heading">
            <div>
                <p class="eyebrow"><span class="eyebrow-line"></span> {{ \App\Support\CmsContent::value($divisionsSection, 'eyebrow', 'The Mwanafunzi ecosystem') }}</p>
                <h2>{{ $divisionsSection->heading }}</h2>
            </div>
            @if($divisionsSection->body)<p class="body-copy">{{ $divisionsSection->body }}</p>@endif
        </div>
        <div class="portfolio-division-grid">@foreach($businessUnits as $businessUnit)
            @php
                $divisionDetails = [
                    'forex' => ['fit' => 'Structured education for beginners and developing traders.', 'answer' => 'Learn market concepts, probability, risk planning and disciplined decision processes.', 'label' => 'Explore courses', 'url' => route('courses')],
                    'development' => ['fit' => 'Websites, portals, dashboards and custom workflows for organisations.', 'answer' => 'Start with the business problem, the people involved and the outcome the system needs to support.', 'label' => 'Discuss a software project', 'url' => route('digital-systems')],
                    'studio' => ['fit' => 'Photography, video and production support for people, brands and organisations.', 'answer' => 'Share the occasion or brief and we will confirm the right scope, availability and quote.', 'label' => 'Discuss a photography project', 'url' => route('creative-studio.book')],
                ][$businessUnit->slug] ?? ['fit' => $businessUnit->description, 'answer' => $businessUnit->description, 'label' => 'Explore '.$businessUnit->name, 'url' => $serviceRoutes[$businessUnit->slug] ?? route('contact')];
            @endphp
            <a class="portfolio-division-card" href="{{ $serviceRoutes[$businessUnit->slug] ?? ($businessUnit->route_name ? route($businessUnit->route_name) : route('contact')) }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $businessUnit->name }}</h3>
                <p>{{ $divisionDetails['fit'] }}</p>
                <small>{{ $divisionDetails['answer'] }}</small>
                <strong>{{ $divisionDetails['label'] }} <span aria-hidden="true">↗</span></strong>
            </a>@endforeach</div>
    </div>
</section>
@endif

<section class="services-how-to-choose platform-section" id="how-to-choose" aria-labelledby="how-to-choose-heading">
    <div class="container two-column">
        <div><p class="eyebrow"><span class="eyebrow-line"></span> How to choose</p><h2 id="how-to-choose-heading">Start with the kind of help you need.</h2></div>
        <p class="body-copy">Choose Financial Academy if you are looking for structured education. Choose Digital Software if your organisation needs a website, portal, dashboard or custom workflow. Choose Creative Studio if you need photography, video or production support. Not sure? <a class="inline-link" href="{{ route('contact') }}">Send a general enquiry</a> and tell us what you need.</p>
    </div>
</section>

@if($pageSections->get('process'))
@php
    $process = $pageSections->get('process');
@endphp
<section class="platform-dark portfolio-process-section">
    <div class="container">
        <div class="split-heading">
            <div>
                <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span>{{ $process->payload['eyebrow'] ?? 'How I work' }}</p>
                <h2>{{ $process->heading }}</h2>
            </div>
            <div class="rich-copy">{!! \App\Support\RichText::render($process->body) !!}</div>
        </div>@if(!empty($process->payload['steps']))<div class="portfolio-process-grid">@foreach($process->payload['steps'] as $step)<div><span>{{ $step['index'] ?? str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                <h3>{{ $step['title'] ?? '' }}</h3>
                <p>{{ $step['body'] ?? '' }}</p>
            </div>@endforeach</div>@endif
    </div>
</section>
@endif

@if($finalCtaSection)
<section class="platform-section portfolio-cta">
    <div class="container two-column">
        <div>
            <p class="eyebrow"><span class="eyebrow-line"></span> {{ \App\Support\CmsContent::value($finalCtaSection, 'eyebrow', 'Have something specific in mind?') }}</p>
            <h2>{{ $finalCtaSection->heading }}</h2>
        </div>
        <div>
            @if($finalCtaSection->body)<p class="body-copy">{{ $finalCtaSection->body }}</p>@endif
            @if($finalCtaSection->cta_label && $finalCtaSection->cta_url)<a class="button button-dark" href="{{ \App\Support\Seo::resolve($finalCtaSection->cta_url, route('contact', ['module' => 'development'])) }}">{{ $finalCtaSection->cta_label }} <span aria-hidden="true">↗</span></a>@endif
        </div>
    </div>
</section>
@endif
@endsection
