{{--
  Componente: Flex Pricing One
  Descrição: Tabela de preços com 3 planos
  Tema: Flex
--}}

@props([
    'badge' => 'Pricing',
    'heading' => 'Flexible pricing plan for your startup',
    'description' => 'Pricing that scales with your business immediately.',
    'plans' => [
        [
            'name' => 'Basic Plan',
            'price' => '10',
            'period' => '/mo',
            'billing' => 'Billed annually',
            'features' => [
                'Complete documentation',
                'Working materials in Figma',
                '100GB cloud storage',
                '500 team members',
            ],
            'ctaText' => 'Request a Demo',
            'ctaUrl' => '#',
        ],
        [
            'name' => 'Freelancer Plan',
            'price' => '99',
            'period' => '/mo',
            'billing' => 'Billed annually',
            'features' => [
                'Complete documentation',
                'Working materials in Figma',
                '100GB cloud storage',
                '500 team members',
            ],
            'ctaText' => 'Request a Demo',
            'ctaUrl' => '#',
        ],
        [
            'name' => 'Agency Plan',
            'price' => '199',
            'period' => '/mo',
            'billing' => 'Billed annually',
            'features' => [
                'Complete documentation',
                'Working materials in Figma',
                '100GB cloud storage',
                '500 team members',
            ],
            'ctaText' => 'Request a Demo',
            'ctaUrl' => '#',
        ],
    ],
])

<section class="py-20 bg-white">
  <div class="container px-4 mx-auto">
    {{-- Header --}}
    <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">
      {{ $badge }}
    </span>
    <h3 class="mb-4 text-3xl md:text-5xl text-coolGray-900 font-bold tracking-tighter">
      {{ $heading }}
    </h3>
    <p class="mb-12 text-lg md:text-xl text-coolGray-500 font-medium">
      {{ $description }}
    </p>

    {{-- Pricing Cards --}}
    <div class="flex flex-wrap justify-center -mx-4">
      @foreach($plans as $plan)
        <div class="w-full md:w-1/2 lg:w-1/3 p-4">
          <div class="flex flex-col items-center pt-10 px-8 pb-8 bg-coolGray-50 rounded-md shadow-md hover:scale-105 transition duration-500">
            <span class="inline-block py-px px-2 mb-6 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">
              {{ $badge }}
            </span>
            <h3 class="mb-4 text-lg md:text-xl text-green-500 font-medium">
              {{ $plan['name'] }}
            </h3>
            <div class="mb-4">
              <span class="relative -top-6 right-1 text-2xl text-coolGray-900 font-medium">$</span>
              <span class="text-5xl text-coolGray-900 font-medium">{{ $plan['price'] }}</span>
              <span class="text-3xl text-coolGray-900 font-medium">{{ $plan['period'] }}</span>
            </div>
            <p class="mb-7 text-lg md:text-xl text-coolGray-400 font-medium">
              {{ $plan['billing'] }}
            </p>
            <ul class="self-start mb-8">
              @foreach($plan['features'] as $feature)
                <li class="flex items-center mb-3 text-coolGray-500 font-medium">
                  <img class="mr-3" src="flex-ui-assets/elements/pricing/checkbox-green.svg" alt="">
                  <span>{{ $feature }}</span>
                </li>
              @endforeach
            </ul>
            <a class="inline-block py-3 px-7 w-full text-green-50 font-medium text-center bg-green-500 hover:bg-green-600 focus:ring-2 focus:ring-green-500 focus:ring-opacity-50 rounded-md shadow-sm" href="{{ $plan['ctaUrl'] }}">
              {{ $plan['ctaText'] }}
            </a>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
