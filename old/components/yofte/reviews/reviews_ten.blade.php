<section class="relative py-20 bg-gray-100 overflow-x-hidden" x-data="{ showContent: false, slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <h2 class="mb-20 text-5xl font-bold font-heading">Product Reviews</h2>
    <div class="overflow-hidden">
      <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
        <div x-ref="slide1" class="flex-shrink-0 w-full">
          <div class="relative flex mb-20 flex-wrap bg-white">
            <div class="hidden md:block absolute top-1/2 left-0 w-64 h-2/3 -ml-6 transform -translate-y-1/2 bg-blue-200"></div>
            <div class="relative w-full md:w-1/2 lg:w-1/3 h-64 md:h-auto">
              <img class="h-full w-full object-cover" src="yofte-assets/images/bottles-big.png" alt="">
            </div>
            <div class="w-full md:w-1/2 lg:w-2/3 p-6 self-center">
              <div class="max-w-lg mx-auto">
                <div class="mb-10 pb-10 border-b">
                  <h2 class="mb-2 text-3xl font-bold font-heading">BRILE water filter carafe</h2>
                  <span class="text-lg font-bold font-heading text-blue-300">$29.99</span>
                </div>
                <div class="mb-10">
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gray.svg" alt="">
                  </button>
                </div>
                <p class="mb-12 md:mb-20 text-lg text-gray-500">“Great bottle, I had interdum at ante porta, eleifend feugiat nunc. In semper euismod mi a accumsan. Thank you, thank you so much! 👏💥”</p>
                <div class="flex flex-wrap items-center">
                  <p class="font-bold font-heading text-gray-800">Alice Kenowski, NYC</p>
                  <div class="ml-auto flex items-center justify-end">
                    <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 flex items-center justify-center w-12 h-12 bg-orange-300 hover:bg-orange-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                      </svg>
                    </button>
                    <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-12 h-12 bg-blue-300 hover:bg-blue-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-ref="slide2" class="flex-shrink-0 w-full">
          <div class="relative flex mb-20 flex-wrap bg-white">
            <div class="hidden md:block absolute top-1/2 left-0 w-64 h-2/3 -ml-6 transform -translate-y-1/2 bg-blue-200"></div>
            <div class="relative w-full md:w-1/2 lg:w-1/3 h-64 md:h-auto">
              <img class="h-full w-full object-cover" src="yofte-assets/images/bottles-big.png" alt="">
            </div>
            <div class="w-full md:w-1/2 lg:w-2/3 p-6 self-center">
              <div class="max-w-lg mx-auto">
                <div class="mb-10 pb-10 border-b">
                  <h2 class="mb-2 text-3xl font-bold font-heading">AirMax Basketball Pro</h2>
                  <span class="text-lg font-bold font-heading text-blue-300">$59.99</span>
                </div>
                <div class="mb-10">
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gray.svg" alt="">
                  </button>
                </div>
                <p class="mb-12 md:mb-20 text-lg text-gray-500">“Embracing Serendipity: A Spontaneous Encounter with Interdum at Ante Porta”</p>
                <div class="flex flex-wrap items-center">
                  <p class="font-bold font-heading text-gray-800">John Doe, NYC</p>
                  <div class="ml-auto flex items-center justify-end">
                    <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 flex items-center justify-center w-12 h-12 bg-orange-300 hover:bg-orange-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                      </svg>
                    </button>
                    <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-12 h-12 bg-blue-300 hover:bg-blue-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-ref="slide3" class="flex-shrink-0 w-full">
          <div class="relative flex mb-20 flex-wrap bg-white">
            <div class="hidden md:block absolute top-1/2 left-0 w-64 h-2/3 -ml-6 transform -translate-y-1/2 bg-blue-200"></div>
            <div class="relative w-full md:w-1/2 lg:w-1/3 h-64 md:h-auto">
              <img class="h-full w-full object-cover" src="yofte-assets/images/bottles-big.png" alt="">
            </div>
            <div class="w-full md:w-1/2 lg:w-2/3 p-6 self-center">
              <div class="max-w-lg mx-auto">
                <div class="mb-10 pb-10 border-b">
                  <h2 class="mb-2 text-3xl font-bold font-heading">WindRide Kiteboard Pro</h2>
                  <span class="text-lg font-bold font-heading text-blue-300">$129.99</span>
                </div>
                <div class="mb-10">
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gray.svg" alt="">
                  </button>
                </div>
                <p class="mb-12 md:mb-20 text-lg text-gray-500">“Through the Lens of Taste: Capturing the Essence of Interdum at Ante Porta”</p>
                <div class="flex flex-wrap items-center">
                  <p class="font-bold font-heading text-gray-800">Anthony Smith, NYC</p>
                  <div class="ml-auto flex items-center justify-end">
                    <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 flex items-center justify-center w-12 h-12 bg-orange-300 hover:bg-orange-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                      </svg>
                    </button>
                    <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-12 h-12 bg-blue-300 hover:bg-blue-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-ref="slide4" :class="{ 'hidden': !showContent }" class="hidden flex-shrink-0 w-full">
          <div class="relative flex mb-20 flex-wrap bg-white">
            <div class="hidden md:block absolute top-1/2 left-0 w-64 h-2/3 -ml-6 transform -translate-y-1/2 bg-blue-200"></div>
            <div class="relative w-full md:w-1/2 lg:w-1/3 h-64 md:h-auto">
              <img class="h-full w-full object-cover" src="yofte-assets/images/bottles-big.png" alt="">
            </div>
            <div class="w-full md:w-1/2 lg:w-2/3 p-6 self-center">
              <div class="max-w-lg mx-auto">
                <div class="mb-10 pb-10 border-b">
                  <h2 class="mb-2 text-3xl font-bold font-heading">WindRide Kiteboard Pro</h2>
                  <span class="text-lg font-bold font-heading text-blue-300">$129.99</span>
                </div>
                <div class="mb-10">
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
                  </button>
                  <button>
                    <img class="h-6" src="yofte-assets/elements/star-gray.svg" alt="">
                  </button>
                </div>
                <p class="mb-12 md:mb-20 text-lg text-gray-500">“Through the Lens of Taste: Capturing the Essence of Interdum at Ante Porta”</p>
                <div class="flex flex-wrap items-center">
                  <p class="font-bold font-heading text-gray-800">Anthony Smith, NYC</p>
                  <div class="ml-auto flex items-center justify-end">
                    <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 flex items-center justify-center w-12 h-12 bg-orange-300 hover:bg-orange-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.02344 5.99748L7.14844 10.1225L5.97043 11.3008L0.66742 5.99748L5.97043 0.694179L7.14844 1.87248L3.02344 5.99748Z" fill="white"></path>
                      </svg>
                    </button>
                    <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-12 h-12 bg-blue-300 hover:bg-blue-400 rounded-md">
                      <svg width="8" height="12" viewBox="0 0 8 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4.97656 6.00252L0.851562 1.87752L2.02957 0.699219L7.33258 6.00252L2.02957 11.3058L0.851562 10.1275L4.97656 6.00252Z" fill="white"></path>
                      </svg>
                    </button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center">
      <a x-on:click.prevent="showContent = true, slideCount = 4" :class="{ 'hidden': showContent }" class="inline-block bg-blue-800 hover:bg-blue-900 text-white font-bold font-heading py-5 px-8 rounded-md uppercase" href="#">Show More</a>
    </div>
  </div>
</section>