<section class="relative bg-black" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="md:absolute md:top-0 md:right-0 w-full md:w-1/2 lg:w-2/5 h-64 md:h-full flex items-end bg-cover bg-no-repeat" style="background-image: url('boldui-assets/images/placeholder-right.png'); background-position: center;">
    <div class="flex w-full items-center justify-center pb-20">
      <div class="inline-flex mr-10 items-center">
        <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-6 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide==0, 'bg-gray-600': activeSlide!=0 }"></button>
        <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-6 bg-gray-600 rounded-full" :class="{ 'bg-blue-500': activeSlide==1, 'bg-gray-600': activeSlide!=1 }"></button>
        <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-6 bg-gray-600 rounded-full" :class="{ 'bg-blue-500': activeSlide==2, 'bg-gray-600': activeSlide!=2 }"></button>
        <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 bg-gray-600 rounded-full" :class="{ 'bg-blue-500': activeSlide==3, 'bg-gray-600': activeSlide!=3 }"></button>
      </div>
      <div class="inline-flex items-center">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block mr-6 py-6 px-6 bg-black hover:bg-gray-900 rounded-full transform duration-300">
          <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.99 3.85468H16V5.93801H3.99V9.06301L0 4.89634L3.99 0.729675V3.85468Z" fill="#FFEC3E"></path>
          </svg>
        </button>
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block py-6 px-6 bg-black hover:bg-gray-900 rounded-full transform duration-300">
          <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.01 3.85468H0V5.93801H12.01V9.06301L16 4.89634L12.01 0.729675V3.85468Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
  <div class="container mx-auto px-4">
    <div class="w-full md:w-1/2 lg:w-1/2 py-20 md:py-32">
      <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                <h2 class="mt-6 mb-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
                <p class="mb-10 text-lg text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                <h2 class="mt-6 mb-6 text-2xl text-white uppercase font-heading">Maximize Your Brand's Revenue Potential with These Proven Strategies.</h2>
                <p class="mb-10 text-lg text-gray-500">Unlock the secrets to elevating your brand's profitability and staying ahead of the competition. Dive into actionable steps that guarantee tangible results for your business.</p>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                <h2 class="mt-6 mb-6 text-2xl text-white uppercase font-heading">Accelerate Your Brand's Growth: Quick Actions for Long-Term Profitability.</h2>
                <p class="mb-10 text-lg text-gray-500">Transform your brand's trajectory with swift and effective measures tailored for sustained success. Learn the art of strategic decision-making to propel your business forward.</p>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                <h2 class="mt-6 mb-6 text-2xl text-white uppercase font-heading">Boost Your Brand's Bottom Line: Fast-Track to Sustainable Profits.</h2>
                <p class="mb-10 text-lg text-gray-500">Discover practical techniques to amplify your brand's earnings and establish a solid foundation for continuous growth. Take decisive actions today for a prosperous tomorrow.</p>
            </div>
        </div>
      </div>
      <div class="-mb-4">
        <a class="inline-flex mb-4 mr-4 items-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
          <svg class="text-black mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path>
          </svg>
          <span class="text-sm font-heading">Activate demo</span>
        </a>
        <a class="inline-flex mb-4 items-center text-white hover:underline" href="#">
          <span class="mr-2 text-sm font-heading">Share with friends</span>
          <svg class="text-yellow-300" width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="currentColor"></path>
          </svg>
        </a>
      </div>
    </div>
  </div>
</section>