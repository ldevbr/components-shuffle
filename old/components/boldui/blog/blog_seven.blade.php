<section class="py-24 bg-black overflow-hidden" x-data="{ showContent: false }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-between items-center mb-16">
      <div class="max-w-xl mb-6 md:mb-0">
        <span class="text-lg text-blue-500 font-medium">Lorem ipsum</span>
        <h2 class="mt-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
      </div>
      <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-flex w-full md:w-auto items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 duration-200" href="#">
        <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
        </svg>
        <span class="text-sm font-heading">Show more</span>
      </a>
    </div>
    <div class="flex flex-wrap">
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Donec nec cursus nulla, quis aliquet ipsum</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Donec nec cursus nulla, quis aliquet ipsum</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="relative w-full md:w-1/2 lg:w-1/3">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="hidden relative w-full md:w-1/2 lg:w-1/3" :class="{ 'hidden': !showContent }">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="hidden relative w-full md:w-1/2 lg:w-1/3" :class="{ 'hidden': !showContent }">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Donec nec cursus nulla, quis aliquet ipsum</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
      <div class="hidden relative w-full md:w-1/2 lg:w-1/3" :class="{ 'hidden': !showContent }">
        <a class="block h-full pt-12 pb-20 px-10 border hover:border-gray-600" href="#">
          <img class="absolute top-0 left-0 transform h-64" src="boldui-assets/elements/ellipse-dark.svg" alt="">
          <div class="relative">
            <div class="max-w-xs">
              <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
              <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
              <p class="text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat.</p>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>