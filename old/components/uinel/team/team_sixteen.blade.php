<section class="bg-blueGray-100 py-24 2xl:py-44 overflow-hidden" style="border-top-left-radius: 80px; border-top-right-radius: 80px;" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-24">
      <span class="text-sm text-gray-300 uppercase">What people say</span>
      <h2 class="mt-8 text-9xl md:text-10xl xl:text-11xl font-heading font-medium">Testimonials</h2>
    </div>
    <div class="flex flex-wrap items-center justify-center mb-16 md:mb-28">
      <div class="w-auto px-4 mb-4 xl:mb-0 text-center order-last sm:order-first">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.21015 10.4594C7.59662 10.8128 7.59662 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.096617 6.28579 -0.096617 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880363 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="black"></path>
          </svg>
        </button>
      </div>
      <div class="overflow-hidden sm:flex-1">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
            <div x-ref="slide1" class="flex-shrink-0 w-full">
                <div class="w-full sm:w-4/5 mx-auto mb-16 sm:mb-0">
                  <div class="bg-gray-50 rounded-7xl shadow-lg">
                    <div class="flex flex-wrap lg:items-end pb-8">
                      <div class="w-full lg:w-1/2 self-stretch rounded-tr-3xl lg:rounded-tr-none rounded-tl-3xl overflow-hidden">
                        <img class="h-full w-full object-cover" src="uinel-assets/images/team/photo-big.png" alt="">
                      </div>
                      <div class="w-full lg:w-1/2">
                        <div class="py-5 pl-8 md:pl-20 pr-8 flex items-center">
                          <span class="text-xl font-medium">4.2</span>
                          <a class="ml-3 mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="inline-block" href="#">
                            <img src="uinel-assets/images/team/star.svg" alt="">
                          </a>
                        </div>
                        <div class="relative pt-16 pb-20 px-8 md:pl-20 bg-white">
                          <img class="absolute top-0 right-0 w-10 mt-10 mr-6 md:mr-0 transform md:translate-x-1/2" src="uinel-assets/images/team/quote-2.svg" alt="">
                          <h3 class="mb-5 text-3xl font-medium font-heading">Thx for amazing tools, Uinel’s family!</h3>
                          <p class="mb-14 text-base text-gray-300">I haretra neque non mi aliquam, finibus hart bibendum molestie. Vestibulum suscipit sagittis lorem sad dignissim mauris neno haretra sagittis.</p>
                          <h4 class="text-xl font-heading font-medium">Jasmine Joy</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full">
                <div class="w-full sm:w-4/5 mx-auto mb-16 sm:mb-0">
                  <div class="bg-gray-50 rounded-7xl shadow-lg">
                    <div class="flex flex-wrap lg:items-end pb-8">
                      <div class="w-full lg:w-1/2 self-stretch rounded-tr-3xl lg:rounded-tr-none rounded-tl-3xl overflow-hidden">
                        <img class="h-full w-full object-cover" src="uinel-assets/images/team/photo-big.png" alt="">
                      </div>
                      <div class="w-full lg:w-1/2">
                        <div class="py-5 pl-8 md:pl-20 pr-8 flex items-center">
                          <span class="text-xl font-medium">4.8</span>
                          <a class="ml-3 mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="inline-block" href="#">
                            <img src="uinel-assets/images/team/star.svg" alt="">
                          </a>
                        </div>
                        <div class="relative pt-16 pb-20 px-8 md:pl-20 bg-white">
                          <img class="absolute top-0 right-0 w-10 mt-10 mr-6 md:mr-0 transform md:translate-x-1/2" src="uinel-assets/images/team/quote-2.svg" alt="">
                          <h3 class="mb-5 text-3xl font-medium font-heading">Celebrating Our Community: A Tribute to the Garcia Family</h3>
                          <p class="mb-14 text-base text-gray-300">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam eget purus ac nisi aliquam accumsan in eget tortor. Fusce porta sapien quis est malesuada consequat.</p>
                          <h4 class="text-xl font-heading font-medium">Emily Evans</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full">
                <div class="w-full sm:w-4/5 mx-auto mb-16 sm:mb-0">
                  <div class="bg-gray-50 rounded-7xl shadow-lg">
                    <div class="flex flex-wrap lg:items-end pb-8">
                      <div class="w-full lg:w-1/2 self-stretch rounded-tr-3xl lg:rounded-tr-none rounded-tl-3xl overflow-hidden">
                        <img class="h-full w-full object-cover" src="uinel-assets/images/team/photo-big.png" alt="">
                      </div>
                      <div class="w-full lg:w-1/2">
                        <div class="py-5 pl-8 md:pl-20 pr-8 flex items-center">
                          <span class="text-xl font-medium">4.5</span>
                          <a class="ml-3 mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="mr-1 inline-block" href="#">
                            <img src="uinel-assets/images/team/star-gold.svg" alt="">
                          </a>
                          <a class="inline-block" href="#">
                            <img src="uinel-assets/images/team/star.svg" alt="">
                          </a>
                        </div>
                        <div class="relative pt-16 pb-20 px-8 md:pl-20 bg-white">
                          <img class="absolute top-0 right-0 w-10 mt-10 mr-6 md:mr-0 transform md:translate-x-1/2" src="uinel-assets/images/team/quote-2.svg" alt="">
                          <h3 class="mb-5 text-3xl font-medium font-heading">Gratitude Galore: Honoring the Smith Family's Generosity</h3>
                          <p class="mb-14 text-base text-gray-300">Duis at justo vitae nulla vestibulum fermentum eu id turpis. Cras eget elit id leo suscipit feugiat sit amet et ligula. Integer gravida diam id diam placerat, non faucibus lorem semper.</p>
                          <h4 class="text-xl font-heading font-medium">Benjamin Black</h4>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
      <div class="w-auto px-4 mb-4 xl:mb-0 text-center order-last">
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289848 1.54064C-0.0966159 1.18719 -0.0966159 0.615929 0.289848 0.265087C0.676312 -0.0870581 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.096616 11.3824 -0.096616 10.8112 0.289848 10.4603L4.81927 5.99853L0.289848 1.54064Z" fill="black"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="h-1 mx-auto">
      <div class="bg-gray-100 h-1/2 w-64 mx-auto rounded-full">
        <div class="h-full bg-purple-500 w-1/3 rounded-full" :class="{ 'w-1/3': activeSlide == 0, 'w-2/3': activeSlide == 1, 'w-full': activeSlide == 2 }"></div>
      </div>
    </div>
  </div>
</section>