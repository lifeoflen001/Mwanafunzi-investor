@php
    $brandName = $brandName ?? \App\Models\SiteSetting::getValue('brand_name', 'Mwanafunzi Investor');
    $brandLogoLightUrl = $brandLogoLightUrl ?? \App\Support\BrandAssets::logo('light');
    /* One editable footer contact defaults source. Admin-managed settings still override these values. */
    $footerContactDefaults = config('footer.contact');
    $email = $email ?? \App\Models\SiteSetting::getValue('contact_email', $footerContactDefaults['email']);
    $phone = $phone ?? \App\Models\SiteSetting::getValue('contact_phone', $footerContactDefaults['phone']);
    $whatsapp = $whatsapp ?? \App\Models\SiteSetting::getValue('contact_whatsapp');
    $location = $location ?? \App\Models\SiteSetting::getValue('contact_location', $footerContactDefaults['location']);
    $phoneHref = '+'.ltrim(preg_replace('/\D+/', '', $phone), '+');
    $footerCopy = trim(preg_replace('/\s+/', ' ', str_replace('\\n', ' ', (string) ($footerCopy ?? 'Education, software and creative work for practical needs.'))));
    $footerCopyright = $footerCopyright ?? \App\Models\SiteSetting::getValue('footer_copyright', '© '.date('Y').' '.$brandName);
    $footerBottomStatement = $footerBottomStatement ?? \App\Models\SiteSetting::getValue('footer_bottom_statement', 'ALWAYS A MWANAFUNZI.');
    $footerBrandContext = \App\Models\SiteSetting::getValue('footer_brand_context', 'Mwanafunzi Investor works across financial education, digital software and creative production. Choose a division to explore its services, work and next steps.');
    $footerCompanyLabel = \App\Models\SiteSetting::getValue('footer_company_label', 'Company');
    $footerExploreLabel = \App\Models\SiteSetting::getValue('footer_explore_label', 'Explore');
    $footerLegalLabel = \App\Models\SiteSetting::getValue('footer_legal_label', 'Legal');
    $footerContactLabel = \App\Models\SiteSetting::getValue('footer_contact_label', 'Contact');
    $footerSocialLabel = \App\Models\SiteSetting::getValue('footer_social_label', 'Follow');
    $footerNewsletterEyebrow = \App\Models\SiteSetting::getValue('footer_newsletter_eyebrow', 'Stay connected');
    $footerNavigation = $footerNavigation ?? \App\Support\PublicSiteData::footerNavigation();
    $socialLinks = $socialLinks ?? \App\Support\PublicSiteData::socialLinks();
    $resolvePublicUrl = static fn (string $path): string => \App\Support\Seo::resolve($path, '#') ?: '#';
@endphp
<footer class="site-footer">
    <div class="container">
        @php
            $companyLinks = $footerNavigation->get('company', collect());
            $exploreLinks = $footerNavigation->get('explore', collect());
            $legalLinks = $footerNavigation->get('legal', collect());
            $legalFallbackLinks = [
                ['label' => 'Refund Policy', 'href' => route('legal', 'refund-policy')],
                ['label' => 'Cookie Policy', 'href' => route('cookie-policy')],
                ['label' => 'Disclaimer', 'href' => route('legal', 'disclaimer')],
            ];
        @endphp
        <div class="footer-top">
            <div class="footer-brand">
                <a class="brand" href="{{ route('home') }}" aria-label="{{ $brandName }} home">
                    <img class="brand-image brand-logo-light" src="{{ $brandLogoLightUrl }}" alt="{{ $brandName }}">
                </a>
                <p class="footer-tagline">{{ $footerCopy }}</p>
                <p class="footer-brand-context">{{ $footerBrandContext }}</p>
            </div>

            <div class="footer-links">
                <nav class="footer-group footer-company" aria-label="Company links">
                    <span>{{ $footerCompanyLabel }}</span>
                    @forelse($companyLinks as $item)
                        <a href="{{ $item->href() }}" target="{{ $item->target }}">{{ $item->publicLabel() }}</a>
                    @empty
                        <a href="{{ route('blog') }}">Blog</a><a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a>
                    @endforelse
                    @foreach(['services' => 'Services', 'projects' => 'Projects', 'faqs' => 'FAQs', 'site-map' => 'Site map'] as $footerRoute => $footerLabel)
                        @unless($companyLinks->contains(fn ($link) => rtrim($link->href(), '/') === rtrim(route($footerRoute), '/')))
                            <a href="{{ route($footerRoute) }}">{{ $footerLabel }}</a>
                        @endunless
                    @endforeach
                </nav>

                <nav class="footer-group footer-explore" aria-label="Explore links">
                    <span>{{ $footerExploreLabel }}</span>
                    @forelse($exploreLinks as $item)
                        <a href="{{ $item->href() }}" target="{{ $item->target }}">{{ $item->publicLabel() }}</a>
                    @empty
                        <a href="{{ route('learn') }}">Learn</a><a href="{{ route('courses') }}">Courses</a><a href="{{ route('tools') }}">Tools</a>
                    @endforelse
                    @foreach(['forex-academy' => 'Financial Academy', 'digital-systems' => 'Digital Software', 'creative-studio' => 'Creative Studio'] as $footerRoute => $footerLabel)
                        @unless($exploreLinks->contains(fn ($link) => rtrim($link->href(), '/') === rtrim(route($footerRoute), '/')))
                            <a href="{{ route($footerRoute) }}">{{ $footerLabel }}</a>
                        @endunless
                    @endforeach
                </nav>

                <nav class="footer-group footer-legal" aria-label="Legal links">
                    <span>{{ $footerLegalLabel }}</span>
                    @foreach($legalLinks as $item)
                        <a href="{{ $item->href() }}" target="{{ $item->target }}">{{ $item->publicLabel() }}</a>
                    @endforeach
                    @foreach($legalFallbackLinks as $item)
                        @unless($legalLinks->contains(fn ($link) => rtrim($link->href(), '/') === rtrim($item['href'], '/')))
                            <a href="{{ $item['href'] }}">{{ $item['label'] }}</a>
                        @endunless
                    @endforeach
                </nav>
                <nav class="footer-group footer-contact" aria-label="Contact details">
                    <span>{{ $footerContactLabel }}</span>
                    <a class="footer-contact-link" href="mailto:{{ $email }}" aria-label="Email {{ $email }}">{{ $email }}</a>
                    <a href="tel:{{ $phoneHref }}">{{ $phone }}</a>
                    @if($whatsapp)
                        <a href="https://wa.me/{{ preg_replace('/\D+/', '', $whatsapp) }}" target="_blank" rel="noopener">WhatsApp {{ $whatsapp }} <span aria-hidden="true">↗</span></a>
                    @endif
                    <p>{{ $location }}</p>
                </nav>
            </div>
        </div>

        @php($newsletterSettings = \App\Support\NewsletterSettings::all())
        @if($newsletterSettings['enabled'] && $newsletterSettings['footer_visible'])
            <section class="footer-newsletter-row footer-contact-newsletter" aria-labelledby="footer-newsletter-heading">
                <div class="footer-newsletter-copy">
                    <p class="eyebrow">{{ $footerNewsletterEyebrow }}</p>
                    <h2 id="footer-newsletter-heading">{{ $newsletterSettings['heading'] }}</h2>
                    <p class="footer-newsletter-description">{{ $newsletterSettings['description'] }}</p>
                    @if($socialLinks->isNotEmpty()) @include('partials.footer-social-links') @endif
                </div>
                <form class="footer-newsletter-form" method="post" action="{{ route('newsletter.subscribe') }}" data-newsletter-form>
                    @csrf
                    @include('components.recaptcha', ['action' => 'newsletter'])
                    <label for="footer-newsletter-email">Email address</label>
                    <div class="footer-newsletter-fields">
                        <input id="footer-newsletter-email" type="email" name="email" value="{{ old('email') }}" placeholder="Email address" required autocomplete="email" inputmode="email">
                        <input class="newsletter-honeypot" type="text" name="website" tabindex="-1" autocomplete="off" aria-hidden="true">
                        <button class="button button-accent footer-newsletter-submit" type="submit" aria-label="Subscribe to the newsletter" aria-live="polite" data-newsletter-submit><span class="sr-only" data-newsletter-submit-label>Subscribe</span> <span aria-hidden="true">→</span></button>
                    </div>
                    <p class="footer-newsletter-consent">{{ $newsletterSettings['consent_copy'] }} <a href="{{ $resolvePublicUrl($newsletterSettings['privacy_url']) }}">Privacy policy</a></p>
                    @if(session('newsletter_status') === 'check-inbox')<p class="form-success" role="status" aria-live="polite">{{ $newsletterSettings['pending_message'] }}</p>@elseif(session('newsletter_status') === 'subscribed')<p class="form-success" role="status" aria-live="polite">{{ $newsletterSettings['success_message'] }}</p>@elseif(session('newsletter_status') === 'already')<p class="form-success" role="status" aria-live="polite">You're already subscribed.</p>@elseif(session('newsletter_status') === 'rate-limited')<p class="form-error" role="alert" aria-live="assertive">Please wait a moment before trying again.</p>@endif
                    @if($errors->has('email') && old('email') !== null)<p class="field-error" role="alert">{{ $errors->first('email') }}</p>@endif
                </form>
            </section>
        @elseif($socialLinks->isNotEmpty())
            <section class="footer-newsletter-row footer-social-only" aria-label="Social links">
                <div class="footer-newsletter-copy">@include('partials.footer-social-links')</div>
            </section>
        @endif

        <div class="footer-bottom">
            <span>{{ $footerCopyright }}</span>
            <div class="footer-bottom-links">@if(app(\App\Services\RecaptchaService::class)->isEnabled())<span class="recaptcha-disclosure">This site is protected by reCAPTCHA and the Google <a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Privacy Policy</a> and <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Terms of Service</a> apply.</span>@endif<a href="{{ $resolvePublicUrl(\App\Support\CookieConsentSettings::all()['policy_url']) }}" data-cookie-preferences>Cookie Preferences</a><strong>{{ $footerBottomStatement }}</strong></div>
        </div>
    </div>
</footer>
