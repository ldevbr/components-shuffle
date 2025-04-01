<section class="pt-20 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="relative container mx-auto px-4 mb-20">
    <img class="absolute top-1/2 md:top-0 left-0" src="boldui-assets/elements/shadow-team-light-blue.svg" alt="">
    <div class="relative z-10 flex flex-wrap justify-center items-center">
      <div class="flex-shrink-0 order-first inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
          <svg class="w-6 h-6 md:w-5 md:h-5" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.99 3.13846H16V5.23077H3.99V8.36923L0 4.18462L3.99 0V3.13846Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
      <div class="w-full lg:max-w-xl text-center mx-auto">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <img class="w-40 h-40 mx-auto mb-10" src="boldui-assets/images/team-5.png" alt="">
                    <h2 class="mb-8 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
                    <p class="mb-10 text-lg text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                    <h3 class="text-lg text-white font-heading mb-1">Craig Hoffmann</h3>
                    <p class="text-sm text-gray-500 uppercase font-semibold tracking-widest">UI Designer</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <img class="w-40 h-40 mx-auto mb-10" src="boldui-assets/images/team-5.png" alt="">
                    <h2 class="mb-8 text-2xl text-white uppercase font-heading">UNLOCK THE SECRET TO MAXIMIZING YOUR BUSINESS'S GROWTH.</h2>
                    <p class="mb-10 text-lg text-gray-500">Curious about accelerating your brand's expansion? Discover the strategies that can catapult your business to new heights with this innovative approach.</p>
                    <h3 class="text-lg text-white font-heading mb-1">Sarah Thompson</h3>
                    <p class="text-sm text-gray-500 uppercase font-semibold tracking-widest">Marketing Strategist</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <img class="w-40 h-40 mx-auto mb-10" src="boldui-assets/images/team-5.png" alt="">
                    <h2 class="mb-8 text-2xl text-white uppercase font-heading">TRANSFORM YOUR BRAND WITH CUTTING-EDGE STRATEGIES.</h2>
                    <p class="mb-10 text-lg text-gray-500">Looking to elevate your brand to the next level? Harness these powerful techniques to significantly boost your business's performance and impact.</p>
                    <h3 class="text-lg text-white font-heading mb-1">Daniel Mitchell</h3>
                    <p class="text-sm text-gray-500 uppercase font-semibold tracking-widest">Brand Consultant</p>
                </div>
            </div>
        </div>
      </div>
      <div class="flex-shrink-0 order-first lg:order-last inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
          <svg class="w-6 h-6 md:w-5 md:h-5" width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.9902 3.70731H0.980225V5.79962H12.9902V8.93808L16.9802 4.75346L12.9902 0.568848V3.70731Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>