{{--
  Componente: Flex Testimonials One
  Descrição: Carrossel de depoimentos com Alpine.js
  Tema: Flex
--}}

@props([
    'bgPattern' => 'flex-ui-assets/elements/pattern-white.svg',
    'testimonials' => [
        [
            'badge' => 'Quotes',
            'quote' => 'The best solution for anyone who wants to work a flexible schedule but still earn a full-time income.',
            'avatar' => 'flex-ui-assets/images/testimonials/avatar1.png',
            'name' => 'Darren Dunlap',
            'role' => 'CEO & Founder at Flex.co',
        ],
    ],
])

<section x-data="{ current: 0 }" class="py-24 md:pb-28 bg-white" style="background-image: url('{{ $bgPattern }}'); background-position: center;">
  <div class="container px-4 mx-auto">
    @foreach($testimonials as $index => $testimonial)
      <div x-show="current === {{ $index }}">
        {{-- Quote --}}
        <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
          <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
          <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
          <div class="relative">
            <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">
              {{ $testimonial['badge'] }}
            </span>
            <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter">
              {{ $testimonial['quote'] }}
            </h2>
          </div>
        </div>

        {{-- Author --}}
        <div class="text-center mb-8">
          <img class="w-24 h-24 mx-auto mb-6 rounded-full" src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}">
          <h3 class="mb-2 text-xl md:text-2xl font-semibold">{{ $testimonial['name'] }}</h3>
          <span class="text-lg text-coolGray-500 font-medium">{{ $testimonial['role'] }}</span>
        </div>
      </div>
    @endforeach

    {{-- Navigation --}}
    @if(count($testimonials) > 1)
      <div class="flex justify-center space-x-2">
        @foreach($testimonials as $index => $testimonial)
          <button 
            x-on:click="current = {{ $index }}" 
            :class="current === {{ $index }} ? 'bg-green-500' : 'bg-coolGray-300'"
            class="w-3 h-3 rounded-full transition-colors duration-200"
            aria-label="Go to testimonial {{ $index + 1 }}"
          ></button>
        @endforeach
      </div>
    @endif
  </div>
</section>
