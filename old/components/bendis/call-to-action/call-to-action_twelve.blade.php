<section class="bg-blue-800" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="py-12 md:py-24">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap lg:flex-nowrap items-center">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden flex-shrink-0 lg:flex items-center justify-center p-5 border-2 border-blue-300 hover:bg-blue-900">
          <svg class="text-blue-300 w-6 h-6" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
          </svg>
        </button>
        <div class="lg:hidden w-full text-center mb-10">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-2 p-5 border-2 border-blue-300 hover:bg-blue-900">
            <svg class="text-blue-300 w-6 h-6" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L14.115 21.885L5.745 13.5L24 13.5L24 10.5L5.745 10.5L14.13 2.13L12 -5.24537e-07L1.38281e-06 12L12 24Z"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="p-5 border-2 border-blue-300 hover:bg-blue-900">
            <svg class="text-blue-300 w-6 h-6" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 24L9.885 21.885L18.255 13.5L5.90104e-07 13.5L4.5897e-07 10.5L18.255 10.5L9.87 2.13L12 -5.24537e-07L24 12L12 24Z"></path>
            </svg>
          </button>
        </div>
        <div class="max-w-xs sm:max-w-xl md:max-w-2xl lg:max-w-4xl mx-auto text-center">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Take quick action that increases your brand's regular profit.</h2>
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-gray-50">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Unlock Your Brand's Potential: Proven Strategies for Sustainable Growth.</h2>
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-gray-50">Discover actionable insights to propel your brand forward and ensure long-term profitability.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Maximizing Your Brand's Bottom Line: Innovative Tactics for Lasting Success.</h2>
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-gray-50">Learn the latest techniques and tools to enhance your brand's regular profit and solidify its position in the market.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                        <h2 class="mb-6 text-4xl lg:text-5xl font-bold text-white">Elevate Your Brand: Practical Steps to Boost Profitability and Expand Reach.</h2>
                        <p class="max-w-3xl mx-auto mb-8 text-lg text-gray-50">Explore effective methods to increase your brand's regular profit while simultaneously widening its audience reach and impact.</p>
                    </div>
                </div>
            </div>
          <a class="inline-block w-full md:w-auto mb-20 py-5 px-8 text-sm font-bold uppercase bg-yellow-500 hover:bg-yellow-400 text-blue-800 transition duration-200" href="#">Try Demo</a>
          <div class="hidden md:flex justify-center items-center w-full text-center pb-10">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="mr-10 w-3 h-3 bg-blue-500" :class="{ 'bg-blue-500 w-3 h-3': activeSlide == 0, 'bg-blue-300 w-1 h-1 rounded-full': activeSlide != 0 }"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="mr-10 w-1 h-1 bg-blue-300" :class="{ 'bg-blue-500 w-3 h-3': activeSlide == 1, 'bg-blue-300 w-1 h-1 rounded-full': activeSlide != 1 }"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="mr-10 w-1 h-1 bg-blue-300" :class="{ 'bg-blue-500 w-3 h-3': activeSlide == 2, 'bg-blue-300 w-1 h-1 rounded-full': activeSlide != 2 }"></button>
            <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="mr-10 w-1 h-1 bg-blue-300" :class="{ 'bg-blue-500 w-3 h-3': activeSlide == 3, 'bg-blue-300 w-1 h-1 rounded-full': activeSlide != 3 }"></button>
          </div>
        </div>
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden flex-shrink-0 lg:flex items-center justify-center p-5 border-2 border-blue-300 hover:bg-blue-900">
          <svg class="text-blue-300 w-6 h-6" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 24L9.885 21.885L18.255 13.5L5.90104e-07 13.5L4.5897e-07 10.5L18.255 10.5L9.87 2.13L12 -5.24537e-07L24 12L12 24Z"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>