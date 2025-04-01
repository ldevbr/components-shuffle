<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative py-20 md:py-32 overflow-hidden">
  <img class="absolute top-0 left-0 mt-4 -ml-20 md:-ml-0" src="saturn-assets/images/content/stars-left-top.svg" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="text-center mb-18">
      <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold text-orange-900 bg-orange-50 rounded-full">SOCIAL MEDIA</span>
      <h1 class="font-heading text-4xl xs:text-6xl md:text-7xl font-bold text-gray-900 mb-4">
        <span>Follow us on</span>
        <span class="font-serif italic">instagram</span>
      </h1>
      <p class="text-gray-500">Risus viverra justo sagittis vestibulum metus.</p>
    </div>
    <div class="relative max-w-sm sm:max-w-7xl mx-auto">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="absolute z-10 top-1/2 left-0 transform -translate-y-1/2 flex items-center justify-center w-12 h-12 bg-white rounded-full border border-gray-200 hover:border-orange-900 transition duration-200">
        <img src="saturn-assets/images/instagram-photos/left-arrow.svg" alt="">
      </button>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="absolute z-10 top-1/2 right-0 transform -translate-y-1/2 flex items-center justify-center w-12 h-12 bg-white rounded-full border border-gray-200 hover:border-orange-900 transition duration-200">
        <img src="saturn-assets/images/instagram-photos/right-arrow.svg" alt="">
      </button>
      <div class="px-6">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <div class="flex -mx-4">
                      <div class="w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color3.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden sm:block w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color4.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden md:block md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color1.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden lg:block lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color2.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <div class="flex -mx-4">
                      <div class="w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color1.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden sm:block w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color8.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden md:block md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color7.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden lg:block lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color3.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <div class="flex -mx-4">
                      <div class="w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color1.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden sm:block w-full md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color8.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden md:block md:w-1/3 lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color6.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                      <div class="hidden lg:block lg:w-1/4 px-4">
                        <a class="group block max-w-sm mx-auto md:max-w-none h-full" href="#">
                          <div class="relative w-full h-72 mb-3">
                            <div class="hidden group-hover:flex items-center justify-center absolute top-0 left-0 w-full h-full bg-gray-800 bg-opacity-40">
                              <img src="saturn-assets/images/instagram-photos/icon-insta-white.svg" alt="">
                            </div>
                            <img class="block w-full h-full" src="saturn-assets/images/instagram-photos/photos-insta-color4.png" alt="">
                          </div>
                          <span class="text-sm text-black">@saturn_ui</span>
                        </a>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>