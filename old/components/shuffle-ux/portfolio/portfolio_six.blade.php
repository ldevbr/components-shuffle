<section class="py-20 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" x-init="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-end -mx-4 mb-6">
      <div class="w-full lg:w-3/5 px-4 mb-6 lg:mb-0">
        <span class="text-sm uppercase text-gray-200">Lorem Ipsum</span>
        <h2 class="text-4xl lg:text-5xl font-bold font-heading">Lorem ispum dolor sit amet consectutar</h2>
      </div>
      <div class="w-full lg:w-2/5 px-4 flex lg:justify-end">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 w-16 h-16 p-5 rounded-full bg-gray-50">
          <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
          </svg>
        </button>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-16 h-16 p-5 rounded-full bg-gray-50">
          <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="relative">
      <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
          <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
              <img class="mb-6 w-full h-112 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
              <div>
                <h3 class="mb-4 text-2xl font-bold font-heading">Neque porro quisquam est</h3>
                <p class="text-lg text-gray-500 leading-loose">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum, erat augue imperdiet neque, quis rutrum odio sem vitae velit. Donec sodales nibh eu risus laoreet molestie.</p>
              </div>
          </div>
          <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
              <img class="mb-6 w-full h-112 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
              <div>
                <h3 class="mb-4 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet</h3>
                <p class="text-lg text-gray-500 leading-loose">Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae; Mauris dignissim dolor vitae justo maximus, quis convallis eros tincidunt. Integer aliquam libero sed sapien dictum, sed interdum mauris vestibulum.</p>
              </div>
          </div>
          <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
              <img class="mb-6 w-full h-112 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
              <div>
                <h3 class="mb-4 text-2xl font-bold font-heading">Fusce ac leo ac nisi fringilla ultrices</h3>
                <p class="text-lg text-gray-500 leading-loose">Nullam sodales neque at leo bibendum, nec fermentum diam posuere. Curabitur scelerisque neque nec nibh bibendum, vel fermentum sapien tincidunt. Sed eget risus vel enim consequat vehicula. Sed laoreet eros non est fermentum, vitae ultricies libero laoreet.</p>
              </div>
          </div>
      </div>
    </div>
  </div>
</section>