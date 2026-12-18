@php
$brandName = \App\Models\SiteSetting::getValue('brand_name', 'Mwanafunzi Investor');
$brandLogoLightUrl = \App\Support\BrandAssets::logo('light');
$brandLogoDarkUrl = \App\Support\BrandAssets::logo('dark');
$email = \App\Models\SiteSetting::getValue('contact_email', 'mwanafunziinvestor@outlook.com');
$phone = \App\Models\SiteSetting::getValue('contact_phone', '+255 787 172 686');
$whatsapp = \App\Models\SiteSetting::getValue('contact_whatsapp');
$location = \App\Models\SiteSetting::getValue('contact_location', 'Tanzania');
$footerCopy = \App\Models\SiteSetting::getValue('footer_copy', 'Education, software and creative work for practical needs.');
$footerCopyright = \App\Models\SiteSetting::getValue('footer_copyright', '© '.date('Y').' '.$brandName);
$footerBottomStatement = \App\Models\SiteSetting::getValue('footer_bottom_statement', 'ALWAYS A MWANAFUNZI.');
$headerContactLabel = \App\Models\SiteSetting::getValue('header_contact_label', 'Contact Us');
$faviconUrl = asset('favicon.svg').'?v=favicon4';
$faviconPngUrl = asset('favicon-96x96.png').'?v=favicon4';
$appleTouchIconUrl = asset('apple-touch-icon.png').'?v=favicon4';
$socialImage = \App\Models\SiteSetting::getValue('default_social_image') ?: config('public.hero_defaults.home');
$socialImageData = \App\Support\PublicHero::candidate($socialImage);
$socialImageUrl = $socialImageData['url'] ?? asset(config('public.hero_defaults.home'));
$seoDescription = \App\Models\SiteSetting::getValue('default_seo_description', 'Explore Financial Academy, Digital Software and Creative Studio at Mwanafunzi Investor in Tanzania.');
$riskDisclaimer = \App\Models\SiteSetting::getValue('risk_disclaimer', 'Educational content only. This is not personalised financial advice. Trading involves risk.');
$businessUnits = \App\Models\BusinessUnit::query()->active()->orderBy('sort_order')->get();
$headerNavigation = \App\Models\NavigationItem::with('children')->visible()->where('location', 'header')->whereNull('parent_id')->get();
$globalHeaderNavigation = $headerNavigation->reject(fn ($item) => $item->publicRouteName() === 'blog')->values();
$footerNavigation = \App\Models\NavigationItem::with('children')->visible()->where('location', 'footer')->whereNull('parent_id')->orderBy('menu_group')->get()->groupBy('menu_group');
$socialLinks = \App\Support\PublicSiteData::socialLinks();
$homeSections = $homePage?->sections?->keyBy('key') ?? collect();
$brandIntro = $homeSections->get('philosophy');
$divisions = $homeSections->get('divisions');
$framework = $homeSections->get('framework');
$homeTestimonials = $homeSections->get('testimonials');
$finalCta = $homeSections->get('final_cta');
$homeFinalSecondaryUrl = $finalCta?->payload['secondary_cta_url'] ?? null;
if ($homeFinalSecondaryUrl === '#tools') $homeFinalSecondaryUrl = route('tools');
$serviceRoutes = ['forex' => route('forex-academy'), 'development' => route('digital-systems'), 'studio' => route('creative-studio')];
$businessUnitBySlug = $businessUnits->keyBy('slug');
$divisionShowcase = [
    'forex' => [
        'label' => 'Financial Academy',
        'eyebrow' => 'Student of Money',
        'description' => 'Structured financial education covering market foundations, probability, trading systems and risk management.',
        'cta' => 'Explore Financial Academy',
        'evidence' => 'Learn with a practical framework',
        'proof' => 'Courses and learning resources are organised around understanding risk, building a process and reviewing decisions.',
    ],
    'development' => [
        'label' => 'Digital Software',
        'eyebrow' => 'Business software',
        'description' => 'Websites, management systems, customer portals and integrations designed around the way organisations work.',
        'cta' => 'Explore Digital Software',
        'evidence' => 'Software shaped around the workflow',
        'proof' => 'We publish project records and case studies when the scope and status are ready to be shared.',
    ],
    'studio' => [
        'label' => 'Creative Studio',
        'eyebrow' => 'Photography and video',
        'description' => 'Photography, videography and creative production for events, brands, individuals and organisations.',
        'cta' => 'Explore Creative Studio',
        'evidence' => 'Real people. Real places. Clear purpose.',
        'proof' => 'Browse published assignments and galleries from the creative work we are able to show.',
    ],
];
$homeHeroEyebrow = $homePage?->hero_eyebrow ?: 'MWANAFUNZI INVESTOR | TANZANIA';
if (in_array($homeHeroEyebrow, ['Financial education for life', 'Mwanafunzi Investor | Tanzania'], true)) $homeHeroEyebrow = 'MWANAFUNZI INVESTOR | TANZANIA';
$homeHeroTitle = $homePage?->hero_title ?: 'Practical education. Business software. Creative production.';
$homeHeroHighlight = $homePage?->hero_highlight;
if (in_array($homeHeroTitle, ['Become a', 'Practical education. Useful software. Professional creative work.'], true)) {
    $homeHeroTitle = 'Practical education. Business software. Creative production.';
    $homeHeroHighlight = null;
}
$homeHeroSummary = $homePage?->hero_summary ?: 'Mwanafunzi Investor brings together financial education, custom software development, and photography and video production for individuals and organisations.';
if (blank($homePage?->hero_summary) || str_contains((string) $homePage?->hero_summary, 'Systematic Investments.') || str_contains((string) $homePage?->hero_summary, 'three focused services')) $homeHeroSummary = 'Mwanafunzi Investor brings together financial education, custom software development, and photography and video production for individuals and organisations.';
$homeHeroPrimaryLabel = $homePage?->hero_primary_label ?: 'Explore our divisions';
if ($homeHeroPrimaryLabel === 'Start Learning') $homeHeroPrimaryLabel = 'Explore our divisions';
$homeHeroPrimaryUrl = $homePage?->hero_primary_url ?: '#divisions';
if ($homeHeroPrimaryLabel === 'Explore our divisions') $homeHeroPrimaryUrl = '#divisions';
$homeHeroSecondaryLabel = $homePage?->hero_secondary_label ?: 'Contact the team';
if ($homeHeroSecondaryLabel === 'Explore Tools') $homeHeroSecondaryLabel = 'Contact the team';
$homeHeroSecondaryUrl = $homePage?->hero_secondary_url ?: route('contact');
if ($homeHeroSecondaryLabel === 'Contact the team') $homeHeroSecondaryUrl = route('contact');
$homeHeroNote = $homePage?->hero_note ?: 'Financial Academy · Digital Software · Creative Studio';
if ($homeHeroNote === 'Forex Education • Risk Management • Trading Systems • Portfolio Thinking') $homeHeroNote = 'Financial Academy · Digital Software · Creative Studio';
$homeSeoTitle = \App\Support\Seo::title($homePage?->seo_title, \App\Models\SiteSetting::getValue('default_seo_title'));
$homeSeoDescription = $homePage?->seo_description ?: $seoDescription;
$homeCanonical = \App\Support\Seo::resolve($homePage?->canonical_url, \App\Support\Seo::canonical('/'));
$homeRobots = $homePage?->robots ?: 'index,follow';
$homeOgTitle = $homePage?->og_title ?: $homeSeoTitle;
$homeOgDescription = $homePage?->og_description ?: $homeSeoDescription;
$homeOgImage = $homePage?->og_image ? \App\Support\PublicHero::candidate($homePage->og_image) : null;
$homeOgImageUrl = $homeOgImage['url'] ?? $socialImageUrl;
@endphp
<!DOCTYPE html>
<html lang="en-TZ">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="{{ \App\Support\Seo::description($homeSeoDescription) }}">
    <meta name="robots" content="{{ \App\Support\Seo::robots($homeRobots) }}">
    <link rel="canonical" href="{{ $homeCanonical }}">
    <meta name="theme-color" content="#171817">
    <meta property="og:title" content="{{ $homeOgTitle }}">
    <meta property="og:description" content="{{ $homeOgDescription }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="en_TZ">
    <meta property="og:site_name" content="{{ $brandName }}">
    <meta property="og:url" content="{{ $homeCanonical }}">
    <meta property="og:image" content="{{ $homeOgImageUrl }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $homeOgTitle }}">
    <meta name="twitter:description" content="{{ $homeOgDescription }}">
    <meta name="twitter:image" content="{{ $homeOgImageUrl }}">
    @if($googleVerification = \App\Models\SiteSetting::getValue('google_site_verification'))<meta name="google-site-verification" content="{{ $googleVerification }}">@endif
    @if($bingVerification = \App\Models\SiteSetting::getValue('bing_site_verification'))<meta name="msvalidate.01" content="{{ $bingVerification }}">@endif
    <link rel="icon" href="{{ $faviconPngUrl }}" type="image/png" sizes="96x96">
    <link rel="icon" href="{{ $faviconUrl }}" type="image/svg+xml" sizes="any">
    <link rel="apple-touch-icon" href="{{ $appleTouchIconUrl }}" sizes="180x180">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}?v=favicon4">
    <link rel="alternate" type="application/rss+xml" title="Mwanafunzi Investor Blog" href="{{ route('feed') }}">
    <title>{{ $homeSeoTitle }}</title>
    @include('partials.brand-schema', ['includeWebsiteSchema' => true])
    @php($recaptcha = app(\App\Services\RecaptchaService::class))
    @if($recaptcha->isEnabled() && filled($recaptcha->siteKey()))
        <meta name="mwanafunzi-recaptcha-site-key" content="{{ $recaptcha->siteKey() }}">
        <script nonce="{{ request()->attributes->get('csp_nonce') }}">window.mwanafunziRecaptcha = { siteKey: @js($recaptcha->siteKey()) };</script>
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if($recaptcha->isEnabled() && filled($recaptcha->siteKey()))
        <script src="https://www.google.com/recaptcha/api.js?render={{ urlencode($recaptcha->siteKey()) }}" async defer></script>
    @endif
    @include('components.design-tokens')
</head>

<body>
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header" data-header>
        <div class="header-inner container">
            <a class="brand" href="#top" aria-label="{{ $brandName }} home"><img class="brand-image brand-logo-light" src="{{ $brandLogoLightUrl }}" alt="{{ $brandName }}"><img class="brand-image brand-logo-dark" src="{{ $brandLogoDarkUrl }}" alt=""></a>
            <nav class="desktop-nav" aria-label="Primary navigation">@forelse($globalHeaderNavigation as $item)<x-navigation-links :item="$item" />@if($item->publicRouteName() === 'about')<a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a>@endif @empty @foreach($businessUnits as $businessUnit)<a class="{{ $businessUnit->slug === 'forex' ? 'active' : '' }}" href="{{ $serviceRoutes[$businessUnit->slug] ?? route($businessUnit->route_name) }}">{{ $businessUnit->name }}</a>@endforeach<a href="{{ route('about') }}">About</a><a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Blog</a>@endforelse</nav>
            <div class="header-actions">@if(auth()->check() && ! auth()->user()->is_admin)<x-public-account-menu :user="auth()->user()" />@else<a class="header-contact header-client-link" href="{{ \App\Support\PortalLinks::clientLogin() }}" target="_blank" rel="noopener">Client login</a>@endif<a class="button button-small button-light" href="{{ route('contact') }}">{{ $headerContactLabel }}<span aria-hidden="true">↗</span></a><button class="menu-toggle" type="button" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle><span class="sr-only">Open menu</span><span></span><span></span></button></div>
        </div>
        <div class="mobile-menu" id="mobile-menu" data-mobile-menu>
            <nav aria-label="Mobile navigation">@forelse($globalHeaderNavigation as $item)<x-navigation-links :item="$item" />@if($item->publicRouteName() === 'about')<a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Blog <span aria-hidden="true">↗</span></a>@endif @empty @foreach($businessUnits as $businessUnit)<a href="{{ $serviceRoutes[$businessUnit->slug] ?? route($businessUnit->route_name) }}">{{ $businessUnit->name }}</a>@endforeach<a href="{{ route('about') }}">About us</a><a class="{{ request()->routeIs('blog*') ? 'active' : '' }}" href="{{ route('blog') }}">Blog <span aria-hidden="true">↗</span></a>@endforelse<a class="mobile-client-link" href="{{ auth()->check() && ! auth()->user()->is_admin ? route('account.dashboard') : \App\Support\PortalLinks::clientLogin() }}" target="_blank" rel="noopener">{{ auth()->check() && ! auth()->user()->is_admin ? 'My dashboard' : 'Client login' }}</a></nav><a class="button button-dark" href="{{ route('contact') }}">{{ $headerContactLabel }} <span aria-hidden="true">↗</span></a>
        </div>
    </header>
    <main id="main-content" class="mother-home">
        <section id="top" class="public-hero hero hero-home-hero public-hero-left public-hero-light public-hero-no-media" style="--hero-image-position:center center; --hero-overlay-strength:strong;">
            <div class="public-hero-overlay" aria-hidden="true"></div>
            <div class="container public-hero-inner">
                <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span>{{ $homeHeroEyebrow }}</p>
                @if($homeHeroHighlight)<h1>{{ $homeHeroTitle }}<br> <em>{{ $homeHeroHighlight }}</em></h1>@else<h1>{{ $homeHeroTitle }}</h1>@endif
                <p class="lede">{{ $homeHeroSummary }}</p>
            <div class="hero-buttons">
                <a class="button button-accent" href="{{ \App\Support\Seo::resolve($homeHeroPrimaryUrl, '#divisions') }}">{{ $homeHeroPrimaryLabel }} <span aria-hidden="true">↗</span></a>
                <a class="text-link text-link-light" href="{{ \App\Support\Seo::resolve($homeHeroSecondaryUrl, route('contact')) }}">{{ $homeHeroSecondaryLabel }} <span aria-hidden="true">→</span></a>
            </div>
            <p class="hero-note">{{ $homeHeroNote }}</p>
            </div>
        </section>

        <?php if ($brandIntro && $brandIntro->is_enabled && !empty($brandIntro->payload['cards'])): ?>
        <section class="mother-intro section" id="brand-intro">
            <div class="container mother-principles-strip">
                <?php $brandCardIndex = 0; foreach ($brandIntro->payload['cards'] as $card): ?>
                    <div>
                        <span>{{ $card['index'] ?? str_pad($brandCardIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <strong>{{ $card['title'] ?? '' }}</strong>
                        <p>{{ $card['body'] ?? '' }}</p>
                    </div>
                <?php $brandCardIndex++; endforeach; ?>
            </div>
        </section>
        <?php endif; ?>

        <?php if ($divisions && $divisions->is_enabled): ?>
        <section class="mother-divisions mother-division-showcase section" id="{{ \App\Support\CmsContent::value($divisions, 'anchor_id', 'divisions') }}" data-division-showcase>
            <div class="container">
                <div class="split-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-line"></span>Three focused divisions</p>
                        <h2 id="division-showcase-heading">Explore what we do</h2>
                    </div>
                    <p class="body-copy">Choose the area closest to your next step and see how Mwanafunzi Investor can help.</p>
                </div>
                <div class="division-tabs" role="tablist" aria-label="Mwanafunzi Investor divisions">
                    <?php $divisionIndex = 0; foreach ($divisionShowcase as $slug => $division): ?>
                        <button class="division-tab" id="division-tab-{{ $slug }}" type="button" role="tab" aria-selected="{{ $divisionIndex === 0 ? 'true' : 'false' }}" aria-controls="division-panel-{{ $slug }}" tabindex="{{ $divisionIndex === 0 ? '0' : '-1' }}" data-division-tab="{{ $slug }}">
                            <span>{{ str_pad($divisionIndex + 1, 2, '0', STR_PAD_LEFT) }}</span>{{ $division['label'] }}<strong aria-hidden="true">↗</strong>
                        </button>
                    <?php $divisionIndex++; endforeach; ?>
                </div>
                <div class="division-panels" aria-labelledby="division-showcase-heading">
                    <?php $divisionPanelIndex = 0; foreach ($divisionShowcase as $slug => $division): ?>
                        <?php
                            $businessUnit = $businessUnitBySlug->get($slug);
                            $divisionProject = $businessUnit ? $featuredProjects->first(fn ($project) => $project->services->contains('business_unit_id', $businessUnit->id)) : null;
                            $divisionImage = $divisionProject?->featured_image ? \App\Support\PublicHero::candidate($divisionProject->featured_image) : null;
                        ?>
                        <div class="division-panel" id="division-panel-{{ $slug }}" role="tabpanel" aria-labelledby="division-tab-{{ $slug }}" data-division-panel="{{ $slug }}" @if($divisionPanelIndex !== 0) hidden @endif>
                            <div class="division-panel-copy">
                                <p class="eyebrow"><span class="eyebrow-line"></span>{{ $division['eyebrow'] }}</p>
                                <h3>{{ $division['label'] }}</h3>
                                <p>{{ $division['description'] }}</p>
                                <a class="text-link" href="{{ $serviceRoutes[$slug] }}">{{ $division['cta'] }} <span aria-hidden="true">→</span></a>
                            </div>
                            <div class="division-panel-evidence {{ $divisionImage ? 'has-media' : 'is-typographic' }}">
                                @if($divisionImage)
                                    <img src="{{ $divisionImage['url'] }}" @if($divisionImage['srcset']) srcset="{{ $divisionImage['srcset'] }}" sizes="(max-width: 760px) 100vw, 50vw" @endif alt="{{ $divisionProject->title }}" loading="lazy">
                                    <div><span>Selected work</span><strong>{{ $divisionProject->title }}</strong></div>
                                @else
                                    <span class="division-evidence-label">Current evidence</span>
                                    <strong>{{ $division['evidence'] }}</strong>
                                    <p>{{ $division['proof'] }}</p>
                                @endif
                            </div>
                        </div>
                    <?php $divisionPanelIndex++; endforeach; ?>
                </div>
            </div>
        </section>
        <?php endif; ?>

        @if($featuredProjects->isNotEmpty())
        <section class="mother-home-selected section" id="selected-work" aria-labelledby="selected-work-heading">
            <div class="container">
                <div class="split-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-line"></span> Selected work</p>
                        <h2 id="selected-work-heading">Work that shows what we can do.</h2>
                    </div>
                    <p class="body-copy">Explore selected projects across software development and creative production. Each project includes its scope and current status so you can understand the work behind it.</p>
                </div>
                <div class="portfolio-project-grid mother-home-project-grid">
                    @foreach($featuredProjects as $project)
                        @php($projectImage = $project->featured_image ? \App\Support\PublicHero::candidate($project->featured_image) : null)
                        <a class="portfolio-project-card" href="{{ route('projects.show', $project) }}">
                            @if($projectImage)<img src="{{ $projectImage['url'] }}" @if($projectImage['srcset']) srcset="{{ $projectImage['srcset'] }}" sizes="(max-width: 760px) 100vw, 33vw" @endif alt="{{ $project->title }}" loading="lazy">@endif
                            <div><span>{{ $project->statusLabel() }}@if($project->project_type) · {{ $project->project_type }}@endif</span><h3>{{ $project->title }}</h3><p>{{ $project->short_description }}</p><strong class="text-link">View project <span aria-hidden="true">→</span></strong></div>
                        </a>
                    @endforeach
                </div>
                <a class="text-link mother-home-section-link" href="{{ route('projects') }}">View all projects <span aria-hidden="true">→</span></a>
            </div>
        </section>
        @endif

        <section class="mother-home-process section" id="how-we-work" aria-labelledby="how-we-work-heading">
            <div class="container">
                <div class="split-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-line"></span> How we work</p>
                        <h2 id="how-we-work-heading">A clear process from first conversation to delivery.</h2>
                    </div>
                    <p class="body-copy">We ask about the goal, agree the scope, do the work in visible stages, then review the result before handover.</p>
                </div>
                <div class="mother-home-process-grid">
                    @foreach([
                        ['title' => 'Understand', 'body' => 'We ask about the goal, users and constraints.'],
                        ['title' => 'Agree the scope', 'body' => 'We define deliverables, responsibilities and priorities.'],
                        ['title' => 'Do the work', 'body' => 'We build or produce in agreed stages.'],
                        ['title' => 'Review and hand over', 'body' => 'We test, share the finished work and explain what comes next.'],
                    ] as $step)
                        <div><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><h3>{{ $step['title'] }}</h3><p>{{ $step['body'] }}</p></div>
                    @endforeach
                </div>
            </div>
        </section>

        @if($teamMembers->isNotEmpty())
        <section class="mother-home-team section" id="meet-the-team" aria-labelledby="meet-the-team-heading">
            <div class="container">
                <div class="split-heading">
                    <div><p class="eyebrow"><span class="eyebrow-line"></span> The people behind the work</p><h2 id="meet-the-team-heading">A small team with practical responsibilities.</h2></div>
                    <p class="body-copy">Meet the people responsible for the education, software and creative work published here.</p>
                </div>
                <div class="mother-home-team-grid">
                    @foreach($teamMembers as $member)
                        <a class="mother-home-team-card" href="{{ route('team.show', $member->slug) }}">
                            @php($memberImage = $member->portrait ? \App\Support\PublicHero::candidate($member->portrait) : null)
                            @if($memberImage)<img src="{{ $memberImage['url'] }}" @if($memberImage['srcset']) srcset="{{ $memberImage['srcset'] }}" sizes="(max-width: 760px) 100vw, 30vw" @endif alt="{{ $member->name }}" loading="lazy">@endif
                            <div><span>{{ $member->role ?: 'Mwanafunzi Investor team' }}</span><h3>{{ $member->name }}</h3><p>{{ $member->short_intro }}</p><strong aria-hidden="true">↗</strong></div>
                        </a>
                    @endforeach
                </div>
                <a class="text-link mother-home-section-link" href="{{ route('about') }}#meet-the-team">Meet the team <span aria-hidden="true">→</span></a>
            </div>
        </section>
        @endif

        @if($framework && $framework->is_enabled)
        @include('public.home.framework', ['section' => $framework])
        @endif

        @if(($homeTestimonials?->is_enabled ?? true) && $featuredTestimonials->isNotEmpty())
        <section class="mother-home-proof section testimonial-section" id="client-perspective" aria-labelledby="client-perspective-heading">
            <div class="container">
                <div class="testimonial-section-heading">
                    <div>
                        <p class="eyebrow"><span class="eyebrow-line"></span>{{ \App\Support\CmsContent::value($homeTestimonials, 'eyebrow', 'Client perspective') }}</p>
                        <h2 id="client-perspective-heading">{{ is_null($homeTestimonials?->heading) ? 'What our clients say.' : $homeTestimonials->heading }}</h2>
                    </div>
                    <p class="testimonial-section-description">{{ is_null($homeTestimonials?->body) ? 'Approved perspectives from work made with real people, real constraints and a clear purpose.' : $homeTestimonials->body }}</p>
                </div>
                @include('partials.testimonial-carousel', ['testimonials' => $featuredTestimonials, 'carouselId' => 'home-testimonials'])
            </div>
        </section>
        @endif

        @if($finalCta && $finalCta->is_enabled)
        <section class="mother-final-cta final-cta">
            <div class="container final-cta-inner">
                <p class="eyebrow eyebrow-light"><span class="eyebrow-line"></span>{{ $finalCta->payload['eyebrow'] ?? 'Come back to the process' }}</p>
                <h2>{{ $finalCta->heading }}</h2>
                <p>{{ $finalCta->body }}</p>
                <div class="hero-buttons">@if($finalCta->cta_label && $finalCta->cta_url)<a class="button button-accent" href="{{ \App\Support\Seo::resolve($finalCta->cta_url, '#') }}" target="{{ \App\Support\CmsContent::value($finalCta, 'cta_target', '_self') }}" @if(\App\Support\CmsContent::value($finalCta, 'cta_target', '_self') === '_blank') rel="noopener" @endif>{{ $finalCta->cta_label }} <span aria-hidden="true">↗</span></a>@endif @if(!empty($finalCta->payload['secondary_cta_label']) && $homeFinalSecondaryUrl)<a class="text-link text-link-light" href="{{ $homeFinalSecondaryUrl }}">{{ $finalCta->payload['secondary_cta_label'] }} <span aria-hidden="true">→</span></a>@endif</div>
            </div>
        </section>
        @endif
    </main>
    @include('partials.public-footer')
    @include('partials.cookie-consent')
    @include('partials.tawk-widget')
    <div class="toast" role="status" aria-live="polite" data-toast></div>
</body>

</html>
