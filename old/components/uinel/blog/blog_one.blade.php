<section class="pt-24 pb-10 md:pb-24 2xl:py-52 font-medium bg-blueGray-100 overflow-hidden rounded-b-10xl" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="relative container px-4 mx-auto">
    <span class="block mb-9 uppercase tracking-widest text-xs leading-4 text-gray-300">Discover out blog</span>
    <h2 class="mb-16 font-heading text-9xl md:text-10xl xl:text-11xl leading-tight">Latest blog</h2>
    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex items-start w-full transition-transform duration-500 ease-in-out">
      <div x-ref="slide1" class="flex-shrink-0 w-full md:w-1/2 xl:w-1/3 lg:mt-52 mr-32">
        <div class="relative">
          <a class="block" href="#">
            <img class="w-full" src="uinel-assets/images/blog/blog1-learning.png" alt="">
          </a>
          <div class="absolute left-1/2 transform -translate-x-1/2 bottom-12 px-2 w-full">
            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md">
              <div class="flex items-center mb-4">
                <a class="inline-block font-heading text-lg text-purple-500 hover:text-purple-600 leading-5" href="#">New in Uinel</a>
                <div class="w-px mx-4 h-6 bg-gray-50"></div>
                <p class="uppercase tracking-widest text-xs text-gray-300">2 june</p>
              </div>
              <a class="inline-block hover:underline" href="#">
                <h3 class="font-heading text-3xl xl:text-7xl leading-normal">Get inspired from the all designers</h3>
              </a>
            </div>
          </div>
          <div class="h-44 bg-gray-50 rounded-b-9xl"></div>
        </div>
      </div>
      <div x-ref="slide2" class="flex-shrink-0 w-full md:w-1/2 xl:w-1/3 mr-32">
        <div class="relative">
          <a class="block" href="#">
            <img class="w-full" src="uinel-assets/images/blog/blog1-travel.png" alt="">
          </a>
          <div class="absolute left-1/2 transform -translate-x-1/2 bottom-12 px-2 w-full">
            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md">
              <div class="flex items-center mb-4">
                <a class="inline-block font-heading text-lg text-purple-500 hover:text-purple-600 leading-5" href="#">Community</a>
                <div class="w-px mx-4 h-6 bg-gray-50"></div>
                <p class="uppercase tracking-widest text-xs text-gray-300">1 june</p>
              </div>
              <a class="inline-block hover:underline" href="#">
                <h3 class="font-heading text-3xl xl:text-7xl leading-normal">Get inspired from the all designers</h3>
              </a>
            </div>
          </div>
          <div class="h-44 bg-gray-50 rounded-b-9xl"></div>
        </div>
      </div>
      <div x-ref="slide3" class="flex-shrink-0 w-full md:w-1/2 xl:w-1/3">
        <div class="relative">
          <a class="block" href="#">
            <img class="w-full" src="uinel-assets/images/blog/blog1-travel.png" alt="">
          </a>
          <div class="absolute left-1/2 transform -translate-x-1/2 bottom-12 px-2 w-full">
            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md">
              <div class="flex items-center mb-4">
                <a class="inline-block font-heading text-lg text-purple-500 hover:text-purple-600 leading-5" href="#">UX Design</a>
                <div class="w-px mx-4 h-6 bg-gray-50"></div>
                <p class="uppercase tracking-widest text-xs text-gray-300">1 june</p>
              </div>
              <a class="inline-block hover:underline" href="#">
                <h3 class="font-heading text-3xl xl:text-7xl leading-normal">Get inspired from the all designers</h3>
              </a>
            </div>
          </div>
          <div class="h-44 bg-gray-50 rounded-b-9xl"></div>
        </div>
      </div>
    </div>
    <div class="md:hidden mt-10 text-center">
      <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth + 128) : null" class="inline-block transform rotate-180" href="#">
        <img src="uinel-assets/elements/blog/scroll.svg" alt="">
      </a>
      <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth + 128) : activeSlide = slideCount - 1" class="inline-block" href="#">
        <img src="uinel-assets/elements/blog/scroll.svg" alt="">
      </a>
    </div>
    <div class="hidden md:block">
      <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth + 128) : null" :class="{ 'hidden': activeSlide <= 0 }" class="hidden absolute bottom-0 -mb-12 right-64 transform rotate-180" href="#">
        <img src="uinel-assets/elements/blog/scroll.svg" alt="">
      </a>
    </div>
    <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth + 128) : activeSlide = slideCount - 1" class="hidden md:inline-block absolute bottom-0 -mb-12 right-0 lg:right-24" href="#">
      <img src="uinel-assets/elements/blog/scroll.svg" alt="">
    </a>
  </div>
</section>