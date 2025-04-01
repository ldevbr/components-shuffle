<section class="py-32 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3, tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="max-w-md mx-auto text-center">
      <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
      <h2 class="mt-6 mb-10 text-2xl text-white uppercase font-heading">Lorem ipsum dolor sit amet consectutar</h2>
    </div>
  </div>
  <div class="md:border-b md:border-gray-800 mb-16">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap items-center justify-center -mb-4">
        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="inline-block w-full md:w-auto text-center mb-2 md:mb-0 md:mr-4 py-2 px-4 text-xs rounded-full uppercase font-bold text-black bg-blue-500 hover:bg-blue-600 transform duration-200" :class="{ 'bg-blue-500 hover:bg-blue-600': tab == $refs.tab1.textContent, 'border hover:border-gray-500 bg-black text-gray-500': tab != $refs.tab1.textContent }" href="#">Lorem ipsum</a>
        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="inline-block w-full md:w-auto text-center mb-2 md:mb-0 md:mr-4 py-2 px-4 text-xs rounded-full uppercase font-bold border hover:border-gray-500 bg-black text-gray-500" :class="{ 'bg-blue-500 hover:bg-blue-600': tab == $refs.tab2.textContent, 'border hover:border-gray-500 bg-black text-gray-500': tab != $refs.tab2.textContent }" href="#">Dolor sit</a>
        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="inline-block w-full md:w-auto text-center py-2 px-4 text-xs rounded-full uppercase font-bold border hover:border-gray-500 bg-black text-gray-500" :class="{ 'bg-blue-500 hover:bg-blue-600': tab == $refs.tab3.textContent, 'border hover:border-gray-500 bg-black text-gray-500': tab != $refs.tab3.textContent }" href="#">Amet consectutar</a></div>
    </div>
  </div>
  <div class="container mx-auto px-4">
    <div class="flex justify-center md:mb-16">
      <div class="hidden lg:block flex-shrink-0 h-64 w-64 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio1.png" alt="">
      </div>
      <div class="hidden lg:block flex-shrink-0 h-64 w-64 mt-16 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio2.png" alt="">
      </div>
      <div class="hidden md:block flex-shrink-0 h-64 w-64 mt-32 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio3.png" alt="">
      </div>
      <a class="block flex-shrink-0 w-full md:h-96 md:w-96 hover:opacity-80" href="#">
        <div class="overflow-hidden h-full">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out h-full -m-3">
                <div x-ref="slide1" class="relative flex-shrink-0 w-full p-3">
                    <h3 class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 text-center text-2xl text-white font-heading">Spectacular team plan</h3>
                    <img class="w-full h-full rounded-full" src="boldui-assets/images/portfolio5-c.png" alt="">
                </div>
                <div x-ref="slide2" class="relative flex-shrink-0 w-full p-3">
                    <h3 class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 text-center text-2xl text-white font-heading">Exceptional Team Strategy</h3>
                    <img class="w-full h-full rounded-full" src="boldui-assets/images/portfolio5-c.png" alt="">
                </div>
                <div x-ref="slide3" class="relative flex-shrink-0 w-full p-3">
                    <h3 class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 text-center text-2xl text-white font-heading">Outstanding Group Blueprint</h3>
                    <img class="w-full h-full rounded-full" src="boldui-assets/images/portfolio5-c.png" alt="">
                </div>
            </div>
        </div>
      </a>
      <div class="hidden md:block flex-shrink-0 h-64 w-64 mt-32 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio4.png" alt="">
      </div>
      <div class="hidden lg:block flex-shrink-0 h-64 w-64 mt-16 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio2.png" alt="">
      </div>
      <div class="hidden lg:block flex-shrink-0 h-64 w-64 clip-path-2 transform rotate-45">
        <img class="transform -rotate-45" src="boldui-assets/images/portfolio1.png" alt="">
      </div>
    </div>
    <div class="md:hidden flex justify-center mb-10">
      <div class="h-40 w-40 clip-path-2 transform rotate-45">
        <img class="w-full h-full transform -rotate-45" src="boldui-assets/images/placeholder-10.png" alt="">
      </div>
      <div class="h-40 w-40 clip-path-2 transform rotate-45">
        <img class="w-full h-full transform -rotate-45" src="boldui-assets/images/placeholder-11.png" alt="">
      </div>
    </div>
    <div class="flex flex-wrap justify-center items-center">
      <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block order-first mr-4 md:mr-0 md:order-0 p-6 border hover:border-gray-400 rounded-full">
        <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.49 4.08057H16.5V6.1639H4.49V9.2889L0.5 5.12223L4.49 0.955566V4.08057Z" fill="#FFEC3E"></path>
        </svg>
      </button>
      <a class="inline-flex w-full md:w-auto mt-6 md:mt-0 md:mx-10 items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
        <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
        </svg>
        <span class="text-sm font-medium uppercase font-heading">Show more</span>
      </a>
      <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block order-first md:order-1 p-6 border hover:border-gray-400 rounded-full">
        <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.51 4.08057H0.5V6.1639H12.51V9.2889L16.5 5.12223L12.51 0.955566V4.08057Z" fill="#FFEC3E"></path>
        </svg>
      </button>
    </div>
  </div>
</section>