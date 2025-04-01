<section class="relative py-20 lg:py-40" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="hidden lg:block absolute top-0 left-0 w-4/5 h-full bg-blue-50 rounded-r-full"></div>
  <div class="relative container px-4 h-full mx-auto">
    <div class="relative flex flex-wrap items-center justify-center -mx-4">
      <div class="relative w-full md:w-auto lg:w-1/5 px-4">
        <div class="max-w-max mx-auto lg:mx-0">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-flex lg:flex items-center justify-center mb-4 w-12 h-12 bg-blue-100 hover:bg-blue-200 rounded-full">
            <svg width="13" height="19" viewBox="0 0 13 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.74805 9.30018L6.74805 18.2502" stroke="#0AADFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M11.75 9.30017L6.749 1.36317L1.748 9.30017L11.75 9.30017Z" stroke="#0AADFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-flex lg:flex items-center justify-center w-12 h-12 bg-blue-100 hover:bg-blue-200 rounded-full">
            <svg width="13" height="19" viewBox="0 0 13 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6.25195 9.69982V0.749817" stroke="#0AADFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M1.25 9.69983L6.251 17.6368L11.252 9.69983H1.25Z" stroke="#0AADFF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="relative z-10 w-full md:w-auto lg:w-3/5 px-4">
        <div class="mx-auto text-center">
          <span class="text-teal-500 font-semibold">What's new at Shuffle</span>
          <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-6 lg:mb-10 text-4xl font-semibold font-heading">Expand your brand with this excellent extension tool.</h2>
                    <p class="mb-8 lg:mb-12 text-gray-500">A short message that will bring your customers into the world of your imagination. And will allow them to become more familiar with your brand.</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-6 lg:mb-10 text-4xl font-semibold font-heading">Boost Your Brand with This Powerful Tool.</h2>
                    <p class="mb-8 lg:mb-12 text-gray-500">Captivate your audience with a compelling narrative, drawing them deeper into the essence of your brand and fostering a lasting connection.</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-6 lg:mb-10 text-4xl font-semibold font-heading">Maximize Your Reach: Unlock the Potential of this Brand Expander.</h2>
                    <p class="mb-8 lg:mb-12 text-gray-500">Craft a captivating story that beckons your audience to explore the boundless possibilities of your brand, forging a stronger bond and fostering brand loyalty.</p>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-6 lg:mb-10 text-4xl font-semibold font-heading">Propel Your Brand: Embrace this Versatile Expansion Resource.</h2>
                    <p class="mb-8 lg:mb-12 text-gray-500">Ignite curiosity and inspire engagement with a narrative that transports your audience into the heart of your brand, cultivating meaningful connections and driving brand advocacy.</p>
                </div>
            </div>
          </div>    
          <a class="px-10 py-4 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200" href="#">Try Demo</a>
        </div>
      </div>
      <div class="relative z-10 w-full md:w-auto lg:w-1/5 px-4">
        <div class="hidden lg:block max-w-max ml-auto">
          <button class="block mb-6 w-2 h-2 bg-blue-400 rounded-full" :class="{'bg-blue-400': activeSlide == 0, 'bg-gray-100': activeSlide != 0}" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
          <button class="block mb-6 w-2 h-2 bg-gray-100 rounded-full" :class="{'bg-blue-400': activeSlide == 1, 'bg-gray-100': activeSlide != 1}" x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1"></button>
          <button class="block mb-6 w-2 h-2 bg-gray-100 rounded-full" :class="{'bg-blue-400': activeSlide == 2, 'bg-gray-100': activeSlide != 2}" x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2"></button>
          <button class="block w-2 h-2 bg-gray-100 rounded-full" :class="{'bg-blue-400': activeSlide == 3, 'bg-gray-100': activeSlide != 3}" x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3"></button>
        </div>
      </div>
    </div>
  </div>
</section>