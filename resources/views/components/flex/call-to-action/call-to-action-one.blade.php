{{--
  Componente: Flex Call To Action One
  Descrição: CTA simples centralizado com título, descrição e botão
  Tema: Flex
--}}

@props([
    'bgPattern' => 'flex-ui-assets/elements/pattern-white.svg',
    'heading' => 'The fastest way from idea to live site. Period.',
    'description' => 'Flex is a Small SaaS Business. Flex isn't a traditional company. We believe a diverse team, approaches to work and transparency are key to our success.',
    'ctaText' => 'Get Started',
    'ctaUrl' => '#',
])

<section class="py-20 md:py-28 bg-white" style="background-image: url('{{ $bgPattern }}'); background-position: center;">
  <div class="container px-4 mx-auto">
    <div class="max-w-4xl mx-auto text-center">
      <h2 class="mb-4 text-3xl md:text-4xl font-heading font-bold">{{ $heading }}</h2>
      <p class="mb-6 text-lg md:text-xl font-heading font-medium text-coolGray-500">{{ $description }}</p>
      <a class="inline-block py-3 px-7 w-full md:w-auto text-lg leading-7 text-green-50 bg-green-500 hover:bg-green-600 font-medium text-center focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 border border-transparent rounded-md shadow-sm" href="{{ $ctaUrl }}">
        {{ $ctaText }}
      </a>
    </div>
  </div>
</section>
