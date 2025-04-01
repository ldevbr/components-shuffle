<section class="py-24 2xl:py-44 bg-blueGray-100" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <h2 class="mb-14 xl:mb-24 text-9xl xl:text-10xl font-heading font-medium">Best sellers</h2>
    <div class="flex items-center">
      <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="hidden md:block pr-6 hover:text-darkBlueGray-400">
        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M7.21015 10.4594C7.59661 10.8128 7.59661 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966174 6.28579 -0.0966173 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880364 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
        </svg>
      </button>
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap items-start -mx-3 lg:-mx-0 lg:w-full">
                  <div class="p-3 w-full sm:w-1/2 xl:w-5/12">
                    <div class="p-10 xl:px-12 xl:pt-24 xl:pb-20 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 lg:h-72 object-cover" src="uinel-assets/images/ecommerce-product-list/iphone-12-pro.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Apple iPhone 12 Pro (128GB) Silver</p>
                      </a>
                      <p class="flex items-center mb-5 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>544.90</span>
                      </p>
                      <p class="mb-10 text-darkBlueGray-400 font-heading">I haretra neque non me, finibus hart bibendum molestie.</p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="p-3 w-full sm:w-1/2 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/macbook-pro-17.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">MacBook Pro 17’’</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>2090.59</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="hidden xl:block p-3 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a href="#">
                        <img class="mb-8 xl:mb-20 mx-auto h-40" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Smartwatch Uistore 19</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>120.90</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap items-start -mx-3 lg:-mx-0 lg:w-full">
                  <div class="p-3 w-full sm:w-1/2 xl:w-5/12">
                    <div class="p-10 xl:px-12 xl:pt-24 xl:pb-20 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 lg:h-72 object-cover" src="uinel-assets/images/ecommerce-product-list/iphone-12-pro.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Samsung Galaxy Tab S7+ (256GB) Mystic Black</p>
                      </a>
                      <p class="flex items-center mb-5 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>544.90</span>
                      </p>
                      <p class="mb-10 text-darkBlueGray-400 font-heading">I haretra neque non me, finibus hart bibendum molestie.</p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="p-3 w-full sm:w-1/2 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/macbook-pro-17.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Bose QuietComfort 45 Noise Cancelling Headphones</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>2090.59</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="hidden xl:block p-3 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a href="#">
                        <img class="mb-8 xl:mb-20 mx-auto h-40" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Dell XPS 15 4K Touchscreen Laptop</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>120.90</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap items-start -mx-3 lg:-mx-0 lg:w-full">
                  <div class="p-3 w-full sm:w-1/2 xl:w-5/12">
                    <div class="p-10 xl:px-12 xl:pt-24 xl:pb-20 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 lg:h-72 object-cover" src="uinel-assets/images/ecommerce-product-list/iphone-12-pro.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Fitbit Versa 3 Health &amp; Fitness Smartwatch</p>
                      </a>
                      <p class="flex items-center mb-5 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>544.90</span>
                      </p>
                      <p class="mb-10 text-darkBlueGray-400 font-heading">I haretra neque non me, finibus hart bibendum molestie.</p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="p-3 w-full sm:w-1/2 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
                        <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/macbook-pro-17.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Nikon D850 DSLR Camera Body</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>2090.59</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                  <div class="hidden xl:block p-3 xl:flex-1">
                    <div class="p-10 xl:px-12 xl:pt-32 xl:pb-16 h-full bg-white rounded-3xl">
                      <a href="#">
                        <img class="mb-8 xl:mb-20 mx-auto h-40" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
                      </a>
                      <a href="#">
                        <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Microsoft Surface Book 3 (15-inch, Core i7, 512GB)</p>
                      </a>
                      <p class="flex items-center mb-6 xl:mb-10 text-xl text-blue-500 font-heading font-medium tracking-tighter">
                        <span class="mr-2 text-xs">$</span>
                        <span>120.90</span>
                      </p>
                      <div class="sm:max-w-max"><a class="block py-4 px-10 w-full text-lg leading-5 text-white font-medium tracking-tighter font-heading text-center bg-purple-500 hover:bg-purple-600 focus:ring-2 focus:ring-purple-500 focus:ring-opacity-50 rounded-xl" href="#">Add to cart</a></div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
      <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="hidden md:block pl-6 hover:text-darkBlueGray-400">
        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
    <div class="md:hidden flex justify-center mt-12">
      <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="mx-14 hover:text-darkBlueGray-400">
        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M7.21015 10.4594C7.59661 10.8128 7.59661 11.3841 7.21015 11.7349C6.82369 12.0871 6.19929 12.0897 5.81282 11.7349L0.289847 6.63794C-0.0966174 6.28579 -0.0966173 5.71584 0.289847 5.36108L5.81282 0.264109C6.19785 -0.0880364 6.82369 -0.0880364 7.21015 0.264109C7.59662 0.617558 7.59662 1.18882 7.21015 1.53966L2.68073 6.00147L7.21015 10.4594Z" fill="currentColor"></path>
        </svg>
      </button>
      <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="mx-14 hover:text-darkBlueGray-400">
        <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896664 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
  </div>
</section>