<section class="relative py-24 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <img class="absolute top-0 left-1/2 transform -translate-x-1/2" src="boldui-assets/elements/shadow-team-light-blue.svg" alt="">
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap justify-center items-center mb-24">
      <div class="flex-shrink-0 w-1/2 md:w-auto order-first">
        <div class="inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99 3.13846H16V5.23077H3.99V8.36923L0 4.18462L3.99 0V3.13846Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="w-full lg:w-auto max-w-xl text-center mx-auto">
        <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
        <h2 class="mt-6 text-2xl sm:text-3xl text-white uppercase font-heading">Phasellus tincidunt augue sit amet placerat</h2>
      </div>
      <div class="flex-shrink-0 w-1/2 md:w-auto order-first lg:order-last">
        <div class="inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
            <svg width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.9902 3.70731H0.980225V5.79962H12.9902V8.93808L16.9802 4.75346L12.9902 0.568848V3.70731Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="relative mb-16 border-t border-b">
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
            <div x-ref="slide1" class="flex-shrink-0 max-w-4xl w-full p-3">
              <div class="flex-shrink-0 lg:flex-1 w-full max-w-4xl py-10 px-4 md:px-20 border-b lg:border-r">
                <div class="flex flex-wrap md:flex-nowrap items-center">
                  <img class="h-80" src="boldui-assets/images/team2.png" alt="">
                  <div class="pl-10">
                    <span class="text-lg font-semibold text-blue-400">Meet our team</span>
                    <h3 class="mt-6 mb-2 text-2xl text-white font-heading">Peter Dimebag</h3>
                    <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">General Director</p>
                    <p class="text-lg text-gray-600">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 max-w-4xl w-full p-3">
              <div class="flex-shrink-0 lg:flex-1 w-full max-w-4xl py-10 px-4 md:px-20 border-b lg:border-r">
                <div class="flex flex-wrap md:flex-nowrap items-center">
                  <img class="h-80" src="boldui-assets/images/team6.png" alt="">
                  <div class="pl-10">
                    <span class="text-lg font-semibold text-blue-400">Meet our team</span>
                    <h3 class="mt-6 mb-2 text-2xl text-white font-heading">Clara Osborne</h3>
                    <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">Product Designer</p>
                    <p class="text-lg text-gray-600">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 max-w-4xl w-full p-3">
              <div class="flex-shrink-0 lg:flex-1 w-full max-w-4xl py-10 px-4 md:px-20 lg:border-r">
                <div class="flex flex-wrap md:flex-nowrap items-center">
                  <img class="h-80" src="boldui-assets/images/team3.png" alt="">
                  <div class="pl-10">
                    <span class="text-lg font-semibold text-blue-400">Meet our team</span>
                    <h3 class="mt-6 mb-2 text-2xl text-white font-heading">Peter Dimebag</h3>
                    <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">Product Designer</p>
                    <p class="text-lg text-gray-600">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 max-w-4xl w-full p-3">
              <div class="flex-shrink-0 lg:flex-1 w-full max-w-4xl py-10 px-4 md:px-20 lg:border-r">
                <div class="flex flex-wrap md:flex-nowrap items-center">
                  <img class="h-80" src="boldui-assets/images/team2.png" alt="">
                  <div class="pl-10">
                    <span class="text-lg font-semibold text-blue-400">Meet our team</span>
                    <h3 class="mt-6 mb-2 text-2xl text-white font-heading">Mike Midimebag</h3>
                    <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">Product Designer</p>
                    <p class="text-lg text-gray-600">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                  </div>
                </div>
              </div>
            </div>
        </div>
    </div>
  </div>
  <div class="relative text-center">
    <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-3 h-3 mr-6 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 0, 'bg-gray-500': activeSlide != 0 }"></button>
    <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block w-3 h-3 mr-6 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 1, 'bg-gray-500': activeSlide != 1 }"></button>
    <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block w-3 h-3 mr-6 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 2, 'bg-gray-500': activeSlide != 2 }"></button>
    <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block w-3 h-3 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 3, 'bg-gray-500': activeSlide != 3 }"></button>
  </div>
</section>