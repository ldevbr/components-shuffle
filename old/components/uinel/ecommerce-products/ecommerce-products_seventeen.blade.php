<section class="py-24 2xl:py-44 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 10 }">
  <div class="relative container px-4 mx-auto">
    <h2 class="mb-14 xl:mb-24 text-9xl xl:text-10xl font-heading font-medium">Products</h2>
    <div class="relative px-4 md:px-0">
      <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex -mx-3 mb-5 sm:mb-0 transition-transform duration-500 ease-in-out">
        <div x-ref="slide1" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/phone-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Apple iPhone 12 Pro (128GB) Silver</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>544.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide2" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/headphones-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Headphones SONY 1l X-O</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>44.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide3" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/laptop-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">MacBook Pro 17’’</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>2090.59</span>
            </p>
          </div>
        </div>
        <div x-ref="slide4" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 bg-blueGray-100 h-full rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Smartwatch Uistore Homme Watch 19</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>120.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide5" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 bg-blueGray-100 h-full rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Samsung Galaxy Tab S7+ (256GB) Mystic Black</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>120.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide6" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/phone-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Bose QuietComfort 45 Noise Cancelling Headphones</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>544.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide7" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/headphones-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Dell XPS 15 4K Touchscreen Laptop</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>44.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide8" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 h-full bg-blueGray-100 rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/laptop-background-none.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Fitbit Versa 3 Health &amp; Fitness Smartwatch</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>2090.59</span>
            </p>
          </div>
        </div>
        <div x-ref="slide9" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 bg-blueGray-100 h-full rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Nikon D850 DSLR Camera Body</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>120.90</span>
            </p>
          </div>
        </div>
        <div x-ref="slide10" class="flex-shrink-0 p-3 w-full sm:w-1/2 lg:w-1/3 xl:w-1/4">
          <div class="p-10 xl:px-9 xl:pt-24 xl:pb-12 bg-blueGray-100 h-full rounded-3xl">
            <a class="block mx-auto mb-8 xl:mb-20 max-w-max" href="#">
              <img class="h-40 object-cover" src="uinel-assets/images/ecommerce-product-list/smartwatch-green.png" alt="">
            </a>
            <a href="#">
              <p class="mb-4 text-xl leading-8 font-heading font-medium hover:underline">Microsoft Surface Book 3 (15-inch, Core i7, 512GB)</p>
            </a>
            <p class="flex items-center text-xl text-blue-500 font-heading font-medium tracking-tighter">
              <span class="mr-2 text-xs">$</span>
              <span>120.90</span>
            </p>
          </div>
        </div>
      </div>
      <div :class="{ 'hidden': activeSlide <= 0 }" class="hidden absolute right-20 top-1/2 transform -translate-y-1/2 xl:translate-x-1/2 md:-mr-6 xl:-mr-0">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-18 h-14 flex justify-center items-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 transform rotate-180 rounded-xl">
          <svg class="my-px" width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896662 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="white"></path>
          </svg>
        </button>
      </div>
      <div class="absolute right-0 top-1/2 transform -translate-y-1/2 xl:translate-x-1/2 md:-mr-6 xl:-mr-0">
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-18 h-14 flex justify-center items-center text-white bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl">
          <svg class="my-px" width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.289849 1.54064C-0.0966146 1.18719 -0.0966145 0.615928 0.28985 0.265087C0.676314 -0.087058 1.30071 -0.0896662 1.68718 0.265087L7.21015 5.36206C7.59662 5.71421 7.59662 6.28416 7.21015 6.63892L1.68718 11.7359C1.30215 12.088 0.676312 12.088 0.289848 11.7359C-0.0966159 11.3824 -0.0966159 10.8112 0.289848 10.4603L4.81927 5.99853L0.289849 1.54064Z" fill="white"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>