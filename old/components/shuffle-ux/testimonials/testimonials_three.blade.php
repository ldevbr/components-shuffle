<section class="relative overflow-x-hidden py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 my-auto">
        <div class="overflow-hidden">
          <div :class="{ 'hidden': activeSlide != 0 }">
              <p class="text-2xl font-bold font-heading">Danny Bailey</p>
              <p class="mb-10 text-lg text-gray-500">CEO &amp; Founder</p>
              <h2 class="mb-10 text-5xl font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
          </div>
          <div :class="{ 'hidden': activeSlide != 1 }" class="hidden">
              <p class="text-2xl font-bold font-heading">Emily Smith</p>
              <p class="mb-10 text-lg text-gray-500">Co-Founder &amp; CEO</p>
              <h2 class="mb-10 text-5xl font-bold font-heading">Vivamus ut urna eu purus pretium interdum</h2>
          </div>
          <div :class="{ 'hidden': activeSlide != 2 }" class="hidden">
              <p class="text-2xl font-bold font-heading">Alex Johnson</p>
              <p class="mb-10 text-lg text-gray-500">Founder &amp; Chief Executive Officer</p>
              <h2 class="mb-10 text-5xl font-bold font-heading">Integer nec justo nec mi consectetur posuere</h2>
          </div>
        </div>
        <div class="flex items-center">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-16 h-16 p-5 mr-5 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="relative w-full lg:w-1/2 px-4 flex flex-wrap items-center justify-center mb-6 lg:mb-0">
        <div class="lg:hidden mb-12">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-14 h-14 p-3 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-14 h-14 p-3 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <img class="relative w-full lg:w-112 h-96 mx-auto object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <img class="relative w-full lg:w-112 h-96 mx-auto object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <img class="relative w-full lg:w-112 h-96 mx-auto object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>