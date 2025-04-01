<section class="bg-blue-50 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="max-w-4xl px-4 mx-auto py-24">
    <div class="flex flex-wrap items-end mb-12 -mx-4">
      <div class="w-full lg:w-3/5 px-4 mb-10 lg:mb-0">
        <span class="text-base uppercase text-blue-500 font-semibold">Lorem ipsum</span>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-3 sm:mb-2 lg:mb-0 text-4xl font-bold text-blue-800 font-heading">Lorem ispum dolor sit amet consectutar</h2>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-3 sm:mb-2 lg:mb-0 text-4xl font-bold text-blue-800 font-heading">Vivamus Efficitur Euismod Dui</h2>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-3 sm:mb-2 lg:mb-0 text-4xl font-bold text-blue-800 font-heading">Proin Tristique Ipsum Velit</h2>
                </div>
            </div>
        </div>
      </div>
      <div class="w-full lg:w-2/5 px-4 flex justify-end">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-16 h-16 border-2 border-blue-800 hover:bg-blue-100 text-blue-800">
          <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
          </svg>
        </button>
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-16 h-16 border-2 border-blue-800 border-l-0 hover:bg-blue-100 text-blue-800">
          <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="relative container mx-auto px-4">
      <div class="hidden lg:block absolute top-0 left-0 -ml-96">
        <img class="w-full h-96 object-cover" src="https://images.unsplash.com/photo-1536851101967-55988a52f455?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
      </div>
      <div class="hidden lg:block absolute top-0 right-0 -mr-96">
        <img class="h-96 w-full object-cover" src="https://images.unsplash.com/photo-1552844657-1d8b11fad02e?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1003&amp;q=80" alt="">
      </div>
      <div class="relative lg:-ml-10 lg:-mr-32">
        <img class="w-full h-64 lg:h-96 mb-10 object-cover clip-path-both" src="https://images.unsplash.com/photo-1593776805861-74972b600999?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        <div class="max-w-3xl">
          <div :class="{ 'hidden': activeSlide != 0}">
              <h3 class="mb-6 text-xl uppercase font-bold font-heading text-blue-800">Quick problem-solving contact</h3>
              <p class="text-base text-gray-500">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum, erat augue imperdiet neque, quis rutrum odio sem vitae velit. Donec sodales nibh eu risus laoreet molestie.</p>
          </div>
          <div class="hidden" :class="{ 'hidden': activeSlide != 1}">
              <h3 class="mb-6 text-xl uppercase font-bold font-heading text-blue-800">Rapid Solutions Network</h3>
              <p class="text-base text-gray-500">Nulla facilisi. Aliquam erat volutpat. Sed malesuada orci vitae justo imperdiet, vel sagittis mauris feugiat. Curabitur ac nisi eu purus blandit dapibus sit amet ac magna.</p>
          </div>
          <div class="hidden" :class="{ 'hidden': activeSlide != 2}">
              <h3 class="mb-6 text-xl uppercase font-bold font-heading text-blue-800">Instant Troubleshooting Connection</h3>
              <p class="text-base text-gray-500">Fusce id ante a magna bibendum dignissim. Ut fermentum tincidunt dolor, eget fringilla neque sodales ac. Vivamus consequat ipsum in metus faucibus, quis luctus felis suscipit.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>