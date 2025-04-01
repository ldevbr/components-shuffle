<section class="py-20 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="hidden md:block md:w-1/4 px-4">
        <div class="inline-flex items-center justify-center h-52 w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99 3.13846H16V5.23077H3.99V8.36923L0 4.18462L3.99 0V3.13846Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="w-full md:w-2/4 px-4 text-center self-center">
        <div class="max-w-md mx-auto py-20">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
                        <p class="mb-12 text-lg text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-6 text-2xl text-white uppercase font-heading">Maximize Your Brand's Revenue Potential with These Proven Strategies.</h2>
                        <p class="mb-12 text-lg text-gray-500">Unlock the secrets to elevating your brand's profitability and staying ahead of the competition. Dive into actionable steps that guarantee tangible results for your business.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-6 text-2xl text-white uppercase font-heading">Accelerate Your Brand's Growth: Quick Actions for Long-Term Profitability.</h2>
                        <p class="mb-12 text-lg text-gray-500">Transform your brand's trajectory with swift and effective measures tailored for sustained success. Learn the art of strategic decision-making to propel your business forward.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-6 text-2xl text-white uppercase font-heading">Boost Your Brand's Bottom Line: Fast-Track to Sustainable Profits.</h2>
                        <p class="mb-12 text-lg text-gray-500">Discover practical techniques to amplify your brand's earnings and establish a solid foundation for continuous growth. Take decisive actions today for a prosperous tomorrow.</p>
                    </div>
                </div>
            </div>
          <div class="flex justify-center">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block mr-6 h-3 w-3 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 0, 'bg-gray-500': activeSlide != 0 }"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block mr-6 h-3 w-3 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 1, 'bg-gray-500': activeSlide != 1 }"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block mr-6 h-3 w-3 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 2, 'bg-gray-500': activeSlide != 2 }"></button>
            <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block h-3 w-3 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 3, 'bg-gray-500': activeSlide != 3 }"></button>
          </div>
        </div>
      </div>
      <div class="hidden md:block md:w-1/4 px-4 text-right self-end">
        <div class="inline-flex items-center justify-center h-52 w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
            <svg width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.9905 3.45383H0.980469V5.54614H12.9905V8.6846L16.9805 4.49998L12.9905 0.315369V3.45383Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>