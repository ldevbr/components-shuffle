<section class="py-24 bg-black overflow-hidden" x-data="{ showContent: false }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap justify-between items-center mb-16">
      <div class="max-w-xl mb-6 md:mb-0">
        <span class="text-lg text-blue-500 font-medium">Lorem ipsum</span>
        <h2 class="mt-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
      </div>
      <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-flex w-full md:w-auto items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 duration-200" href="#">
        <svg class="text-black mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path>
        </svg>
        <span class="text-sm font-heading">Show more</span>
      </a>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/men3.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/photo-women.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Donec nec cursus nulla, quis aliquet ipsum</h3>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/placeholder1.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/placeholder3.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/placeholder2.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-6">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full object-cover" src="boldui-assets/images/men4-light.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
        </a>
      </div>
      <div class="hidden w-full md:w-1/2 lg:w-1/3 px-4 mb-6 lg:mb-0" :class="{ 'hidden': !showContent }">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/men3.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Quick problem-solving contact</h3>
        </a>
      </div>
      <div class="hidden w-full md:w-1/2 lg:w-1/3 px-4 mb-6 lg:mb-0" :class="{ 'hidden': !showContent }">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/photo-women.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">Donec nec cursus nulla, quis aliquet ipsum</h3>
        </a>
      </div>
      <div class="hidden w-full md:w-1/2 lg:w-1/3 px-4" :class="{ 'hidden': !showContent }">
        <a class="block h-full p-10 border hover:border-gray-600" href="#">
          <div class="transform rotate-45 clip-path-2 h-52 sm:h-80 md:h-72 w-52 sm:w-80 md:w-72 mx-auto">
            <img class="transform -rotate-45 h-full w-full" src="boldui-assets/images/placeholder1.png" alt="">
          </div>
          <span class="font-semibold text-xs text-blue-500">10 jun 2021 | 19:40</span>
          <h3 class="mb-5 mt-2 text-2xl text-white font-heading">In suscipit tellus convallis scelerisque</h3>
        </a>
      </div>
    </div>
  </div>
</section>