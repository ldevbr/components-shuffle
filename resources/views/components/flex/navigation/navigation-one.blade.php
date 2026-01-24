{{--
  Componente: Flex Navigation One
  Descrição: Breadcrumb navigation
  Tema: Flex
--}}

@props([
    'items' => [
        ['label' => 'Home', 'url' => '/'],
        ['label' => 'Products', 'url' => '/products'],
        ['label' => 'Current Page', 'url' => null],
    ],
    'separator' => '/',
])

<nav class="py-4 bg-white">
  <div class="container px-4 mx-auto">
    <ol class="flex items-center space-x-2 text-sm">
      @foreach($items as $index => $item)
        <li class="flex items-center">
          @if($item['url'])
            <a href="{{ $item['url'] }}" class="text-coolGray-500 hover:text-green-500 transition duration-200">
              {{ $item['label'] }}
            </a>
          @else
            <span class="text-coolGray-900 font-medium">{{ $item['label'] }}</span>
          @endif
          
          @if($index < count($items) - 1)
            <span class="mx-2 text-coolGray-400">{{ $separator }}</span>
          @endif
        </li>
      @endforeach
    </ol>
  </div>
</nav>
