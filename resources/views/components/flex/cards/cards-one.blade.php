{{--
  Componente: Flex Cards One
  Descrição: Grid de cards genéricos
  Tema: Flex
--}}

@props([
    'cards' => [
        [
            'icon' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none"><path d="M12 2L2 7L12 12L22 7L12 2Z" stroke="currentColor" stroke-width="2"/></svg>',
            'title' => 'Card Title',
            'description' => 'Card description goes here.',
            'url' => '#',
        ],
    ],
])

<section class="py-20 bg-white">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      @foreach($cards as $card)
        <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-8">
          <div class="h-full p-8 bg-coolGray-50 rounded-lg hover:shadow-xl transition duration-200">
            <div class="inline-flex h-16 w-16 mb-6 items-center justify-center text-white bg-green-500 rounded-lg">
              {!! $card['icon'] !!}
            </div>
            <h3 class="mb-4 text-xl md:text-2xl leading-tight font-bold">{{ $card['title'] }}</h3>
            <p class="text-coolGray-500 font-medium mb-4">{{ $card['description'] }}</p>
            @if(isset($card['url']))
              <a href="{{ $card['url'] }}" class="text-green-500 hover:text-green-600 font-medium">Learn more →</a>
            @endif
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
