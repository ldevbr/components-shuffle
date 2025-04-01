<section class="py-20 bg-gray-100 overflow-x-hidden" x-data="{ showContent: false, slideWidth: 0, activeSlide: 0, slideCount: 6 }">
  <div class="container mx-auto px-4">
    <h2 class="mb-16 md:mb-24 text-4xl md:text-5xl font-bold font-heading">The Latest And The Greatest</h2>
    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="mb-16 flex transition-transform duration-500 ease-in-out -m-8">
      <div x-ref="slide1" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-snapshot.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">LIFE Bottle 2.0</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$10.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$11.90</span>
              </p>
              <p class="text-blue-100">Great quality, eco material.</p>
            </div>
          </div>
        </a>
      </div>
      <div x-ref="slide2" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-playing-tennis.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">Tennis racket Sanks 2</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$295.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$330.90</span>
              </p>
              <p class="text-blue-100">Great quality, light and pleasant.</p>
            </div>
          </div>
        </a>
      </div>
      <div x-ref="slide3" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-snapshot.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">Eco-Friendly Bamboo Toothbrush</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$15.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$20.90</span>
              </p>
              <p class="text-blue-100">Eco-conscious choice for oral care.</p>
            </div>
          </div>
        </a>
      </div>
      <div x-ref="slide4" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-playing-tennis.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">Reusable Stainless Steel Straw Set</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$150.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$170.90</span>
              </p>
              <p class="text-blue-100">Crafted for durability and eco-friendliness.</p>
            </div>
          </div>
        </a>
      </div>
      <div x-ref="slide5" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-snapshot.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">Organic Cotton Tote Bag</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$59.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$70.90</span>
              </p>
              <p class="text-blue-100">Stylish, sustainable, and spacious.</p>
            </div>
          </div>
        </a>
      </div>
      <div x-ref="slide6" class="flex-shrink-0 max-w-3xl w-full p-8">
        <a class="relative h-full block bg-blue-300" href="#">
          <span class="absolute top-0 left-0 ml-6 mt-6 px-2 py-1 text-xs font-bold font-heading bg-white border-2 border-red-500 rounded-full text-red-500">-15%</span>
          <img class="w-full h-64 object-cover" src="yofte-assets/images/placeholder-playing-tennis.png" alt="">
          <div class="px-6 pb-16 mt-12">
            <div class="px-6 mb-2">
              <h3 class="mb-3 text-3xl text-white font-bold font-heading">Solar-Powered LED Garden Lights</h3>
              <p class="mb-4 text-xl font-bold font-heading text-white">
                <span>$499.30</span>
                <span class="text-xs text-blue-100 font-semibold font-heading line-through">$649.90</span>
              </p>
              <p class="text-blue-100">Illuminate your garden, sustainably.</p>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="mb-16 w-full md:px-3 flex items-center justify-between">
      <div class="relative mr-4 bg-gray-200 h-1 w-full md:w-10/12">
        <div class="absolute top-0 bottom-0 left-0 bg-blue-300 w-1/3"></div>
      </div>
      <div class="ml-auto md:w-2/12 flex items-center justify-end">
        <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-5 flex items-center justify-center w-12 h-12 bg-orange-300 hover:bg-orange-400 rounded-md" href="#">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
          </svg>
        </a>
        <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-12 h-12 bg-blue-300 hover:bg-blue-400 rounded-md" href="#">
          <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
          </svg>
        </a>
      </div>
    </div>
    <div class="text-center">
      <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" class="inline-block bg-blue-900 hover:bg-blue-800 text-white font-bold font-heading py-5 px-8 rounded-md uppercase" href="#">All products</a>
    </div>
  </div>
</section>