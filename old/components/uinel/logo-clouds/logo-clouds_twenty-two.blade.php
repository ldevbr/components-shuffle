<section class="py-20 xl:pb-24 bg-darkBlueGray-500" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="text-center">
      <h2 class="mb-14 md:mb-24 text-6xl leading-relaxed text-white font-heading font-medium">Trusted by brands all over the world</h2>
      <div class="sm:flex sm:items-center mb-24 md:mb-40">
        <div class="hidden sm:block flex-1">
          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="block text-white hover:text-darkBlueGray-400 max-w-max">
            <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M7.21015 10.4594C7.59662 10.8128 7.59662 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966169 6.28579 -0.0966169 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880363 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
            </svg>
          </button>
        </div>
        <div class="sm:px-10">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                    <div class="inline-block w-full whitespace-normal">
                        <div class="flex justify-center items-center flex-wrap -mx-4">
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 lg:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 sm:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                        </div>
                    </div>
                    <div class="inline-block w-full whitespace-normal">
                        <div class="flex justify-center items-center flex-wrap -mx-4">
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 lg:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 sm:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                        </div>
                    </div>
                    <div class="inline-block w-full whitespace-normal">
                        <div class="flex justify-center items-center flex-wrap -mx-4">
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/5 px-4 mb-24">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/fedex_logo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 xl:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/aol.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 lg:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4 mb-24 sm:mb-0">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                          <div class="w-1/2 sm:w-1/3 lg:w-1/4 xl:w-1/6 px-4">
                            <img class="mx-auto opacity-50" src="uinel-assets/elements/ecommerce-logo-clouds/dslogo.svg" alt="">
                          </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden sm:block flex-1">
          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="block ml-auto text-white hover:text-darkBlueGray-400 max-w-max">
            <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="sm:hidden flex justify-between mx-auto mb-14 w-48">
        <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="text-white hover:text-darkBlueGray-400">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.21015 10.4594C7.59662 10.8128 7.59662 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966169 6.28579 -0.0966169 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880363 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
          </svg>
        </button>
        <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="text-white hover:text-darkBlueGray-400">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
          </svg>
        </button>
      </div>
      <div class="bg-white mx-auto w-56 lg:w-96" style="height: 2px;">
        <div class="h-full w-1/3 bg-indigo-500" :class="{ 'w-1/3': activeSlide == 1, 'w-2/3': activeSlide == 2, 'w-full': activeSlide == 3 }"></div>
      </div>
    </div>
  </div>
</section>