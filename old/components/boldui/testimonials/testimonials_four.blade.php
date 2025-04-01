<section class="py-20 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap lg:flex-nowrap justify-center">
      <div class="hidden lg:block flex-shrink-0 w-auto">
        <img class="w-64 h-64 rounded-circle" src="boldui-assets/images/team-circle2.png" alt="">
      </div>
      <div class="flex-shrink-0 w-full lg:max-w-5xl mx-auto lg:px-20">
        <div class="flex flex-wrap items-center -mx-4">
          <div class="w-full md:w-2/5 px-4 mb-6 md:mb-0">
            <img class="w-40 md:w-64 h-40 md:h-64 mx-auto rounded-circle" src="boldui-assets/images/team-circle.png" alt="">
          </div>
          <div class="realtive w-full md:w-3/5 px-4">
            <img class="absolute top-0 md:bottom-0 right-0" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <p class="mb-10 text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <p class="mb-10 text-gray-500">Unlock the potential of your business with innovative marketing techniques. Discover the strategies that will elevate your brand and captivate your audience.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <p class="mb-10 text-gray-500">Transform your brand's voice and engage your audience with compelling content. Learn the art of storytelling and take your business to new heights.</p>
                    </div>
                </div>
            </div>
            <div class="relative flex flex-wrap justify-between items-center">
              <div class="w-full md:w-auto mb-6 md:mb-0 flex-1">
                <p class="text-sm text-gray-500 uppercase font-semibold tracking-widest">MARKETING STRATEGIST</p>
              </div>
              <div class="w-full md:w-auto">
                <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block order-first mr-4 p-6 bg-black border hover:border-gray-700 rounded-full">
                  <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.49 4.08057H16.5V6.1639H4.49V9.2889L0.5 5.12223L4.49 0.955566V4.08057Z" fill="#FFEC3E"></path>
                  </svg>
                </button>
                <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block p-6 bg-black border hover:border-gray-700 rounded-full">
                  <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12.51 4.08057H0.5V6.1639H12.51V9.2889L16.5 5.12223L12.51 0.955566V4.08057Z" fill="#FFEC3E"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="hidden lg:block flex-shrink-0 w-auto">
        <img class="w-64 h-64 rounded-circle" src="boldui-assets/images/team-circle3.png" alt="">
      </div>
    </div>
  </div>
</section>