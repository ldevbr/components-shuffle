<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="py-12 md:py-24">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap items-center">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:flex items-center justify-center w-14 h-14 rounded-full border hover:bg-gray-50">
          <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.3 6.25128L18.25 6.25128" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30078 1.25031L1.36378 6.25131L9.30078 11.2523L9.30078 1.25031Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="lg:hidden w-full text-center mb-10">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-12 h-12 mr-2 p-2 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.3 6.25128L18.25 6.25128" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30078 1.25031L1.36378 6.25131L9.30078 11.2523L9.30078 1.25031Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-12 h-12 p-2 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.7 6.74872L0.75 6.74872" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69922 11.7497L17.6362 6.74869L9.69922 1.74769V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="overflow-hidden mx-auto">
            <div class="max-w-2xl mb-16 mx-auto text-center">
                <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading">Expand your brand with this excellent extension tool.</h2>
                        <p class="mb-6 lg:mb-12 text-lg text-gray-500">A short message that will bring your customers into the world of your imagination. And will allow them to become more familiar with your brand.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading">Boost Your Brand with This Powerful Tool.</h2>
                        <p class="mb-6 lg:mb-12 text-lg text-gray-500">Captivate your audience with a compelling narrative, drawing them deeper into the essence of your brand and fostering a lasting connection.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading">Maximize Your Reach: Unlock the Potential of this Brand Expander.</h2>
                        <p class="mb-6 lg:mb-12 text-lg text-gray-500">Craft a captivating story that beckons your audience to explore the boundless possibilities of your brand, forging a stronger bond and fostering brand loyalty.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading">Propel Your Brand: Embrace this Versatile Expansion Resource.</h2>
                        <p class="mb-6 lg:mb-12 text-lg text-gray-500">Ignite curiosity and inspire engagement with a narrative that transports your audience into the heart of your brand, cultivating meaningful connections and driving brand advocacy.</p>
                    </div>
                    <div x-ref="slide5" class="flex-shrink-0 w-full p-5">
                        <h2 class="mt-8 mb-4 lg:mb-10 text-4xl font-semibold font-heading">Embody Your Brand's Essence with This Tool.</h2>
                        <p class="mb-6 lg:mb-12 text-lg text-gray-500">Paint a vivid picture that invites your audience to embark on a journey through your brand's universe, fostering understanding and fostering a sense of belonging.</p>
                    </div>
                </div>
                <a class="inline-block px-14 py-4 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200" href="#">Try Demo</a>
            </div>
        </div>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:flex items-center justify-center w-14 h-14 rounded-full border hover:bg-gray-50">
          <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.7 6.74872L0.75 6.74872" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69922 11.7497L17.6362 6.74869L9.69922 1.74769V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="hidden md:block w-full text-center pb-10">
          <button class="w-2 h-2 mr-2 px-3 bg-blue-500 rounded-full transition-all duration-200" :class="{'px-3 bg-blue-500': activeSlide == 0, 'bg-gray-200': activeSlide != 0}" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
          <button class="w-2 h-2 mr-2 bg-gray-200 rounded-full transition-all duration-200" :class="{'px-3 bg-blue-500': activeSlide == 1, 'bg-gray-200': activeSlide != 1}" x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1"></button>
          <button class="w-2 h-2 mr-2 bg-gray-200 rounded-full transition-all duration-200" :class="{'px-3 bg-blue-500': activeSlide == 2, 'bg-gray-200': activeSlide != 2}" x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2"></button>
          <button class="w-2 h-2 mr-2 bg-gray-200 rounded-full transition-all duration-200" :class="{'px-3 bg-blue-500': activeSlide == 3, 'bg-gray-200': activeSlide != 3}" x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3"></button>
          <button class="w-2 h-2 bg-gray-200 rounded-full transition-all duration-200" :class="{'px-3 bg-blue-500': activeSlide == 4, 'bg-gray-200': activeSlide != 4}" x-on:click="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4"></button>
        </div>
      </div>
    </div>
  </div>
</section>