{{--
  Componente: Flex Stats One
  Descrição: Grid de estatísticas
  Tema: Flex
--}}

@props([
    'stats' => [
        [
            'label' => 'Summary',
            'value' => '21',
            'badge' => 'Due Tasks',
            'badgeColor' => 'green',
        ],
    ],
])

<section class="bg-coolGray-50 py-4">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -m-3">
      @foreach($stats as $stat)
        <div class="w-full md:w-1/2 xl:w-1/4 p-3">
          <div class="p-6 pb-10 bg-white border border-coolGray-100 rounded-md shadow-dashboard">
            <div class="flex flex-wrap items-end justify-between -m-2 mb-7">
              <div class="w-auto p-2">
                <h3 class="text-sm text-coolGray-500 font-medium">{{ $stat['label'] }}</h3>
              </div>
            </div>
            <h2 class="text-center font-medium text-5xl text-coolGray-900 tracking-tighter">
              {{ $stat['value'] }}
            </h2>
            <p class="text-center max-w-max mx-auto px-2 py-1 text-{{ $stat['badgeColor'] ?? 'green' }}-500 font-medium text-xs bg-{{ $stat['badgeColor'] ?? 'green' }}-100 rounded-full">
              {{ $stat['badge'] }}
            </p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
