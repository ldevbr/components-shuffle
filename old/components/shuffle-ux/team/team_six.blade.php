<section class="py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-24 text-center">
      <span class="text-sm text-gray-200 uppercase">Lorem Ipsum</span>
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
      <p class="text-lg text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
    </div>
    <div class="flex items-center justify-around">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex-shrink-0 hidden md:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
        <div class="overflow-hidden pt-12">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <div class="relative">
                        <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 bg-gray-50 rounded-lg text-center">
                            <div class="absolute inset-0 -mt-10">
                            <img class="w-20 h-20 mx-auto rounded-full mb-6" src="mockup-assets/images/gray-300-avatar.png" alt="">
                            </div>
                            <h3 class="text-2xl font-bold font-heading">Danny Bailey</h3>
                            <p class="mb-4 text-gray-500 text-lg">CEO &amp; Founder</p>
                            <p class="text-gray-500 text-lg leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                        </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <div class="relative">
                        <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 bg-gray-50 rounded-lg text-center">
                            <div class="absolute inset-0 -mt-10">
                            <img class="w-20 h-20 mx-auto rounded-full mb-6" src="mockup-assets/images/gray-300-avatar.png" alt="">
                            </div>
                            <h3 class="text-2xl font-bold font-heading">Emily Smith</h3>
                            <p class="mb-4 text-gray-500 text-lg">Co-Founder &amp; CEO</p>
                            <p class="text-gray-500 text-lg leading-loose">Vivamus ut urna eu purus pretium interdum. Fusce vel justo auctor, dictum velit sed, vestibulum ex.</p>
                        </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <div class="relative">
                        <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 bg-gray-50 rounded-lg text-center">
                            <div class="absolute inset-0 -mt-10">
                            <img class="w-20 h-20 mx-auto rounded-full mb-6" src="mockup-assets/images/gray-300-avatar.png" alt="">
                            </div>
                            <h3 class="text-2xl font-bold font-heading">Alex Johnson</h3>
                            <p class="mb-4 text-gray-500 text-lg">Founder &amp; Chief Executive Officer</p>
                            <p class="text-gray-500 text-lg leading-loose">Integer nec justo nec mi consectetur posuere. Nam quis lacus sit amet odio ultrices congue nec vitae diam.</p>
                        </div>
                    </div>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                    <div class="relative">
                        <div class="max-w-2xl mx-auto py-16 px-12 mb-6 lg:mb-12 bg-gray-50 rounded-lg text-center">
                            <div class="absolute inset-0 -mt-10">
                            <img class="w-20 h-20 mx-auto rounded-full mb-6" src="mockup-assets/images/gray-300-avatar.png" alt="">
                            </div>
                            <h3 class="text-2xl font-bold font-heading">Sarah Williams</h3>
                            <p class="mb-4 text-gray-500 text-lg">CEO and Founder</p>
                            <p class="text-gray-500 text-lg leading-loose">Etiam vehicula odio at aliquam efficitur. Donec eget leo nec sem gravida consequat eu vitae sapien.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex-shrink-0 hidden md:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
    <div class="hidden md:block w-full text-center">
      <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-500 border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 0 }"></button>
      <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 1 }"></button>
      <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 2 }"></button>
      <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 3 }"></button>
    </div>
    <div class="md:hidden w-full text-center">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-12 h-12 p-2 rounded-full bg-gray-50">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-12 h-12 p-2 rounded-full bg-gray-50">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
  </div>
</section>