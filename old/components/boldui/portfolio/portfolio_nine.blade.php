<section class="bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="flex items-center justify-center">
    <div class="hidden lg:inline-block flex-shrink-0 w-1/2 -mr-20">
      <div class="clip-path transform rotate-45">
        <img src="boldui-assets/images/photo-big.png" alt="">
      </div>
    </div>
    <div class="hidden lg:inline-flex flex-shrink-0 mb-8 items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
        <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.96998 6.04599L16.98 6.04599L16.98 3.95368L4.96998 3.95368L4.96998 0.815218L0.97998 4.99983L4.96998 9.18445L4.96998 6.04599Z" fill="#FFEC3E"></path>
        </svg>
      </button>
    </div>
    <div class="relative flex-shrink-0 inline-block -mx-20 w-full md:w-1/2 px-4">
      <img class="absolute inset-y-0 right-0 -mr-20" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
      <div class="clip-path transform rotate-45">
        <div class="relative transform -rotate-45">
          <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 max-w-xs px-2 md:px-0 text-center">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                    <div x-ref="slide1" class="flex-shrink-0 h-full w-full">
                        <h3 class="mb-6 text-base md:text-2xl text-white uppercase font-heading">Making changes simple and easy</h3>
                        <a class="inline-flex items-center text-white hover:underline" href="#">
                          <span class="text-sm mr-2 font-heading">Show</span>
                          <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.01 3.13858H0V5.23089H12.01V8.36935L16 4.18474L12.01 0.00012207V3.13858Z" fill="#FFEC3E"></path>
                          </svg>
                        </a>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 h-full w-full">
                        <h3 class="mb-6 text-base md:text-2xl text-white uppercase font-heading">BOOST YOUR BRAND'S PROFITS</h3>
                        <a class="inline-flex items-center text-white hover:underline" href="#">
                          <span class="text-sm mr-2 font-heading">Show</span>
                          <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.01 3.13858H0V5.23089H12.01V8.36935L16 4.18474L12.01 0.00012207V3.13858Z" fill="#FFEC3E"></path>
                          </svg>
                        </a>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 h-full w-full">
                        <h3 class="mb-6 text-base md:text-2xl text-white uppercase font-heading">MAXIMIZE YOUR BRAND'S EARNINGS</h3>
                        <a class="inline-flex items-center text-white hover:underline" href="#">
                          <span class="text-sm mr-2 font-heading">Show</span>
                          <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.01 3.13858H0V5.23089H12.01V8.36935L16 4.18474L12.01 0.00012207V3.13858Z" fill="#FFEC3E"></path>
                          </svg>
                        </a>
                    </div>
                </div>
            </div>
          </div>
          <img src="boldui-assets/images/photo-big.png" alt="">
        </div>
      </div>
      <div class="lg:hidden flex items-center justify-center">
        <div class="inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4.96998 6.04599L16.98 6.04599L16.98 3.95368L4.96998 3.95368L4.96998 0.815218L0.97998 4.99983L4.96998 9.18445L4.96998 6.04599Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
        <div class="inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.0305 3.95389L0.0205078 3.95389L0.0205078 6.0462L12.0305 6.0462L12.0305 9.18466L16.0205 5.00005L12.0305 0.81543V3.95389Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="hidden lg:inline-flex relative flex-shrink-0 items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
        <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.0305 3.95389L0.0205078 3.95389L0.0205078 6.0462L12.0305 6.0462L12.0305 9.18466L16.0205 5.00005L12.0305 0.81543V3.95389Z" fill="#FFEC3E"></path>
        </svg>
      </button>
    </div>
    <div class="hidden lg:inline-block flex-shrink-0 w-1/2 -ml-20">
      <div class="clip-path transform rotate-45">
        <img src="boldui-assets/images/photo-big.png" alt="">
      </div>
    </div>
  </div>
</section>