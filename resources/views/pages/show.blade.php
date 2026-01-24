<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->meta_title ?? $page->title }}</title>
    
    @if($page->meta_description)
        <meta name="description" content="{{ $page->meta_description }}">
    @endif
    
    @if($page->meta_image)
        <meta property="og:image" content="{{ $page->meta_image }}">
    @endif
    
    {{-- Tailwind CSS CDN (para desenvolvimento) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    
    {{-- Alpine.js (necessário para componentes interativos) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    {{-- Tailwind Config Customizado --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        coolGray: {
                            50: '#f9fafb',
                            100: '#f3f4f6',
                            200: '#e5e7eb',
                            300: '#d1d5db',
                            400: '#9ca3af',
                            500: '#6b7280',
                            600: '#4b5563',
                            700: '#374151',
                            800: '#1f2937',
                            900: '#111827',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="antialiased">
    {{-- Renderiza todos os blocos da página --}}
    @foreach($page->blocks ?? [] as $block)
        @php
            // Mapeia o tipo do bloco para o componente Blade
            $componentName = match($block['type']) {
                'flex_navbar_one' => 'flex.navbar.navbar-one',
                'flex_headers_one' => 'flex.headers.headers-one',
                'flex_footer_one' => 'flex.footer.footer-one',
                'flex_call_to_action_one' => 'flex.call-to-action.call-to-action-one',
                'flex_features_one' => 'flex.features.features-one',
                'flex_pricing_one' => 'flex.pricing.pricing-one',
                'flex_testimonials_one' => 'flex.testimonials.testimonials-one',
                'flex_newsletter_one' => 'flex.newsletter.newsletter-one',
                'flex_faq_one' => 'flex.faq.faq-one',
                'flex_stats_one' => 'flex.stats.stats-one',
                'flex_blog_one' => 'flex.blog.blog-one',
                'flex_contact_one' => 'flex.contact.contact-one',
                'flex_team_one' => 'flex.team.team-one',
                'flex_cards_one' => 'flex.cards.cards-one',
                'flex_navigation_one' => 'flex.navigation.navigation-one',
                default => null,
            };
        @endphp

        @if($componentName)
            <x-dynamic-component 
                :component="$componentName" 
                v-bind="$block['data']"
            />
        @else
            {{-- Componente não encontrado --}}
            <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4" role="alert">
                <p class="font-bold">Componente não encontrado</p>
                <p>Tipo: {{ $block['type'] }}</p>
            </div>
        @endif
    @endforeach
</body>
</html>
