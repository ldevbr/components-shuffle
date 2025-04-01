<section class="py-20 bg-gray-500" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex-shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50">
        <svg class="text-gray-500 hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Expand your brand with this excellent extension tool.</h2>
                    <p class="mb-6 text-lg text-gray-50">A short message that will bring your customers into the world of your imagination. And will allow them to become more familiar with your brand.</p>
                    <a class="inline-block w-full sm:w-auto px-6 py-2 text-sm text-white font-bold leading-loose bg-gray-600 hover:bg-gray-700 rounded transition duration-200" href="#">Try Demo</a>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Elevate Your Brand Presence: The Ultimate Extension Companion</h2>
                    <p class="mb-6 text-lg text-gray-50">Unlock the gateway to your brand's universe with this innovative tool, inviting customers to explore and engage with your unique story.</p>
                    <a class="inline-block w-full sm:w-auto px-6 py-2 text-sm text-white font-bold leading-loose bg-gray-600 hover:bg-gray-700 rounded transition duration-200" href="#">Try Demo</a>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Enrich Your Brand Story: The Power of Extension Tools</h2>
                    <p class="mb-6 text-lg text-gray-50">Craft compelling narratives and deepen customer connections with this essential resource, guiding them through the vibrant landscape of your brand.</p>
                    <a class="inline-block w-full sm:w-auto px-6 py-2 text-sm text-white font-bold leading-loose bg-gray-600 hover:bg-gray-700 rounded transition duration-200" href="#">Try Demo</a>
                </div>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                <div class="max-w-2xl mb-14 mx-auto text-center">
                    <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Extend Your Brand's Reach: Unleash Creative Potential</h2>
                    <p class="mb-6 text-lg text-gray-50">Ignite curiosity and foster brand loyalty with this indispensable tool, inviting customers to embark on a journey through the captivating realms of your brand</p>
                    <a class="inline-block w-full sm:w-auto px-6 py-2 text-sm text-white font-bold leading-loose bg-gray-600 hover:bg-gray-700 rounded transition duration-200" href="#">Try Demo</a>
                </div>
            </div>
        </div>
    </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex-shrink-0 hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50">
        <svg class="text-gray-500 hover:text-gray-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
    <div class="w-full text-center">
      <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-50 border border-gray-50" :class="{ 'bg-gray-50': activeSlide == 0 }"></button>
      <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full border border-gray-50" :class="{ 'bg-gray-50': activeSlide == 1 }"></button>
      <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full border border-gray-50" :class="{ 'bg-gray-50': activeSlide == 2 }"></button>
      <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full border border-gray-50" :class="{ 'bg-gray-50': activeSlide == 3 }"></button>
    </div>
  </div>
</section>