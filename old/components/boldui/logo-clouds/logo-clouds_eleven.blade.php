<section class="py-20 bg-black" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap md:flex-nowrap items-center justify-center -mx-4">
      <div class="w-auto px-4 order-first">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block p-6 border hover:border-gray-700 rounded-full">
          <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.49 4.08057H16.5V6.1639H4.49V9.2889L0.5 5.12223L4.49 0.955566V4.08057Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
      <div class="w-full md:w-2/3 lg:w-auto px-4">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap -mx-4">
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/slack-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/spotify-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/dropbox-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/stripe-gray.svg" alt="">
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full sm:w-1/2 xl:w-64 px-4">
                            <div class="relative h-64 w-full flex items-center justify-center">
                              <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                              <img class="h-6" src="boldui-assets/brands/logo-clouds/dropbox-gray.svg" alt="">
                            </div>
                          </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/spotify-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/slack-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/stripe-gray.svg" alt="">
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full sm:w-1/2 xl:w-64 px-4">
                            <div class="relative h-64 w-full flex items-center justify-center">
                              <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                              <img class="h-6" src="boldui-assets/brands/logo-clouds/stripe-gray.svg" alt="">
                            </div>
                          </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/spotify-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/dropbox-gray.svg" alt="">
                        </div>
                      </div>
                      <div class="w-full sm:w-1/2 xl:w-64 px-4">
                        <div class="relative h-64 w-full flex items-center justify-center">
                          <img class="absolute top-0 left-0 h-full w-full object-contain" src="boldui-assets/elements/ellipse.svg" alt="">
                          <img class="h-6" src="boldui-assets/brands/logo-clouds/slack-gray.svg" alt="">
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="w-auto px-4 order-first md:order-last">
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block p-6 border hover:border-gray-700 rounded-full">
          <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.51 4.08057H0.5V6.1639H12.51V9.2889L16.5 5.12223L12.51 0.955566V4.08057Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>