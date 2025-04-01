<section class="bg-blue-900 overflow-x-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="flex flex-wrap items-center -mx-4">
    <div class="w-full lg:w-2/5 px-4">
      <div class="hidden lg:flex relative">
        <img class="w-1/2 h-96 object-cover clip-path-right-top" src="https://images.unsplash.com/photo-1541855492-581f618f69a0?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        <img class="w-1/2 h-96 object-cover clip-path-left-top -ml-12 xl:-ml-16" src="https://images.unsplash.com/photo-1556474835-b0f3ac40d4d1?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        <div class="hidden lg:block absolute left-1/2 bottom-0 mb-8">
          <svg idth="74" height="56" viewBox="0 0 74 56" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M43.2468 56V33.1017L63.6688 0H74L60.5455 29.3051L70.9967 29.8983V56H43.2468ZM0 56V33.1017L20.5422 0H30.8734L17.4188 29.3051L27.75 29.8983V56H0Z" fill="white"></path>
          </svg>
        </div>
      </div>
    </div>
    <div class="w-full lg:w-2/5 px-4">
      <div class="max-w-md px-4 lg:px-0 py-10 lg:py-0">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 text-3xl font-medium text-white">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh.</h2>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 text-3xl font-medium text-white">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</h2>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 text-3xl font-medium text-white">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h2>
                </div>
            </div>
        </div>
        <div>
          <div class="flex">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="h-16 w-16 border-4 border-r-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
              <svg class="mx-auto" width="12" height="17" viewBox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.75 0.409668L11.25 2.90967L5.75 8.40967L11.25 13.9097L8.75 16.4097L0.75 8.40967L8.75 0.409668Z" fill="currentColor"></path>
              </svg>
            </button>
            <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="h-16 w-16 border-4 border-l-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
              <svg class="mx-auto" width="12" height="17" viewBox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.25 0.409668L0.75 2.90967L6.25 8.40967L0.75 13.9097L3.25 16.4097L11.25 8.40967L3.25 0.409668Z" fill="currentColor"></path>
              </svg>
            </button>
            <div class="self-center inline-block ml-10">
                <div :class="{ 'hidden': activeSlide != 0 }">
                    <p class="text-lg font-semibold text-white">Sara Harris</p>
                    <p class="text-sm text-white">UI Designer</p>
                </div>
                <div class="hidden" :class="{ 'hidden': activeSlide != 1 }">
                    <p class="text-lg font-semibold text-white">John Smith</p>
                    <p class="text-sm text-white">UX Researcher</p>
                </div>
                <div class="hidden" :class="{ 'hidden': activeSlide != 2 }">
                    <p class="text-lg font-semibold text-white">Emily Johnson</p>
                    <p class="text-sm text-white">Graphic Designer</p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="w-full lg:w-1/5 px-4">
      <div class="bg-blue-800 clip-path-left-wide">
        <img class="clip-path-left-wide w-full ml-auto -mr-6 h-128 lg:h-96 object-cover" src="https://images.unsplash.com/photo-1491349174775-aaafddd81942?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=634&amp;q=80" alt="">
      </div>
    </div>
  </div>
</section>