<section class="py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
      <div class="max-w-3xl w-full mx-auto flex flex-wrap items-center">
        <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
            <div x-ref="slide1" class="flex flex-wrap items-center flex-shrink-0 w-full p-5">
              <div class="w-full lg:w-2/5 mb-4 lg:mb-0 flex flex-wrap items-center justify-between">
                <div>
                  <img class="mb-2 h-12 w-12 object-cover rounded-full" src="mockup-assets/images/gray-300-avatar.png" alt="">
                  <p class="text-2xl font-bold font-heading">Danny Bailey</p>
                  <p class="text-lg text-gray-500">CEO &amp; Founder</p>
                </div>
              </div>
              <div class="w-full lg:w-3/5">
                <div class="inline-block w-full whitespace-normal">
                    <p class="text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales. Sed a ex accumsan, pellentesque sem eget, scelerisque dolor.</p>
                </div>
              </div>
            </div>
            <div x-ref="slide2" class="flex flex-wrap items-center flex-shrink-0 w-full p-5">
              <div class="w-full lg:w-2/5 mb-4 lg:mb-0 flex flex-wrap items-center justify-between">
                <div>
                  <img class="mb-2 h-12 w-12 object-cover rounded-full" src="mockup-assets/images/gray-300-avatar.png" alt="">
                  <p class="text-2xl font-bold font-heading">Sarah Johnson</p>
                  <p class="text-lg text-gray-500">Marketing Director</p>
                </div>
              </div>
              <div class="w-full lg:w-3/5">
                <div class="inline-block w-full whitespace-normal">
                    <p class="text-gray-500 leading-loose">Vivamus consectetur velit id arcu molestie, sed vulputate ex vestibulum. Sed vehicula metus non leo eleifend, vel ultrices libero rutrum. Phasellus non neque ut nulla ullamcorper laoreet.</p>
                </div>
              </div>
            </div>
            <div x-ref="slide3" class="flex flex-wrap items-center flex-shrink-0 w-full p-5">
              <div class="w-full lg:w-2/5 mb-4 lg:mb-0 flex flex-wrap items-center justify-between">
                <div>
                  <img class="mb-2 h-12 w-12 object-cover rounded-full" src="mockup-assets/images/gray-300-avatar.png" alt="">
                  <p class="text-2xl font-bold font-heading">Michael Smith</p>
                  <p class="text-lg text-gray-500">Creative Director</p>
                </div>
              </div>
              <div class="w-full lg:w-3/5">
                <div class="inline-block w-full whitespace-normal">
                    <p class="text-gray-500 leading-loose">Fusce commodo lorem non risus mattis, ac convallis risus molestie. Nam vel eros nec nisl fermentum interdum nec a dolor. Integer convallis mi at justo rutrum, vel ultricies libero posuere.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="lg:hidden pt-4">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-12 h-12 p-2 mr-2 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-12 h-12 p-2 rounded-full bg-gray-50 hover:bg-gray-100">
            <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
          </button>
        </div>
      </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
  </div>
</section>