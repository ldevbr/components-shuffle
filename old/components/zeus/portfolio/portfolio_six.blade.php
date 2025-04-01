<section class="relative overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="hidden xl:block absolute top-0 left-0 mt-10" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden xl:block absolute bottom-0 right-0 mb-10" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="relative max-w-4xl px-4 mx-auto py-10">
    <div class="flex flex-wrap items-end mb-6 lg:mb-14 -mx-4">
      <div class="w-full lg:w-3/5 px-4">
        <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
        <h2 class="mt-8 sm:mb-2 lg:mb-0 text-4xl font-semibold">Lorem ispum dolor sit amet consectutar</h2>
      </div>
      <div class="w-full lg:w-2/5 px-4 flex justify-end">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 w-16 h-16 p-5 rounded-full border hover:bg-gray-50">
          <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.30018 6.25128L18.2502 6.25128" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30017 1.25031L1.36317 6.25131L9.30017 11.2523L9.30017 1.25031Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-16 h-16 p-5 rounded-full border hover:bg-gray-50">
          <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.69982 6.74872L0.749817 6.74872" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69983 11.7497L17.6368 6.74869L9.69983 1.74769V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="relative">
        <div class="hidden lg:block absolute top-0 left-0 -ml-96">
            <img class="-ml-32 h-96 rounded-lg" src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
        </div>
        <div class="hidden lg:block absolute top-0 right-0 -mr-96">
            <img class="-mr-60 h-96 rounded-lg object-cover" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
        </div>
        <div class="relative max-w-4xl mx-auto">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <img class="w-full h-96 mb-6 lg:mb-12 object-cover rounded-lg" src="https://images.unsplash.com/photo-1525130413817-d45c1d127c42?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
                        <h3 class="mb-6 text-2xl font-semibold font-heading">Quick problem-solving contact</h3>
                        <p class="text-xl text-gray-500">With this tool, you will get much better results at work and develop new skills. Will you take the risk of trying the latest version of our application?</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <img class="w-full h-96 mb-6 lg:mb-12 object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717305-f9c88f2897bc?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                        <h3 class="mb-6 text-2xl font-semibold font-heading">Rapid Solutions Hub</h3>
                        <p class="text-xl text-gray-500">Elevate your productivity and master new competencies effortlessly. Dare to explore the cutting-edge features of our updated platform?</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <img class="w-full h-96 mb-6 lg:mb-12 object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                        <h3 class="mb-6 text-2xl font-semibold font-heading">Instant Troubleshooting Interface</h3>
                        <p class="text-xl text-gray-500">Enhance your efficiency and expand your expertise with ease. Are you ready to embrace the innovations of our latest software iteration?</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>