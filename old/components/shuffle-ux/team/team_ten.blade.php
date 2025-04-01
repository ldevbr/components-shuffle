<section class="relative py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-around">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex-shrink-0 mr-2 hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
        </svg>
      </button>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <div class="max-w-4xl mx-auto">
                      <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-1/2 px-4">
                          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading">Danny Bailey</h2>
                          <p class="mb-4 text-2xl font-bold font-heading">CEO &amp; Founder</p>
                          <p class="mb-6 text-lg text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                          <div class="mb-8 lg:mb-0">
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/facebook.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/twitter.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/instagram.svg">
                            </a>
                            <a class="inline-block" href="#">
                              <img src="mockup-assets/socials/github.svg">
                            </a>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <img class="h-80 w-full mb-6 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                          <div class="block w-full text-center">
                            <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-500 border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 0 }"></button>
                            <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 1 }"></button>
                            <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 2 }"></button>
                            <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 3 }"></button>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <div class="max-w-4xl mx-auto">
                      <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-1/2 px-4">
                          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading">Emily Smith</h2>
                          <p class="mb-4 text-2xl font-bold font-heading">Co-Founder &amp; CEO</p>
                          <p class="mb-6 text-lg text-gray-500 leading-loose">Vivamus ut urna eu purus pretium interdum. Fusce vel justo auctor, dictum velit sed, vestibulum ex.</p>
                          <div class="mb-8 lg:mb-0">
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/facebook.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/twitter.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/instagram.svg">
                            </a>
                            <a class="inline-block" href="#">
                              <img src="mockup-assets/socials/github.svg">
                            </a>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <img class="h-80 w-full mb-6 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                          <div class="block w-full text-center">
                            <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-500 border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 0 }"></button>
                            <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 1 }"></button>
                            <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 2 }"></button>
                            <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 3 }"></button>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <div class="max-w-4xl mx-auto">
                      <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-1/2 px-4">
                          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading">Alex Johnson</h2>
                          <p class="mb-4 text-2xl font-bold font-heading">Founder &amp; Chief Executive Officer</p>
                          <p class="mb-6 text-lg text-gray-500 leading-loose">Integer nec justo nec mi consectetur posuere. Nam quis lacus sit amet odio ultrices congue nec vitae diam.</p>
                          <div class="mb-8 lg:mb-0">
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/facebook.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/twitter.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/instagram.svg">
                            </a>
                            <a class="inline-block" href="#">
                              <img src="mockup-assets/socials/github.svg">
                            </a>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <img class="h-80 w-full mb-6 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                          <div class="block w-full text-center">
                            <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-500 border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 0 }"></button>
                            <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 1 }"></button>
                            <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 2 }"></button>
                            <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 3 }"></button>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                    <div class="max-w-4xl mx-auto">
                      <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full lg:w-1/2 px-4">
                          <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading">Sarah Williams</h2>
                          <p class="mb-4 text-2xl font-bold font-heading">CEO and Founder</p>
                          <p class="mb-6 text-lg text-gray-500 leading-loose">Etiam vehicula odio at aliquam efficitur. Donec eget leo nec sem gravida consequat eu vitae sapien.</p>
                          <div class="mb-8 lg:mb-0">
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/facebook.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/twitter.svg">
                            </a>
                            <a class="inline-block mr-5" href="#">
                              <img src="mockup-assets/socials/instagram.svg">
                            </a>
                            <a class="inline-block" href="#">
                              <img src="mockup-assets/socials/github.svg">
                            </a>
                          </div>
                        </div>
                        <div class="w-full lg:w-1/2 px-4">
                          <img class="h-80 w-full mb-6 object-cover rounded-lg" src="mockup-assets/images/gray-500-horizontal.png" alt="">
                          <div class="block w-full text-center">
                            <button x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-3 h-3 mr-2 rounded-full bg-gray-500 border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 0 }"></button>
                            <button x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 1 }"></button>
                            <button x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-3 h-3 mr-2 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 2 }"></button>
                            <button x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-3 h-3 rounded-full bg-transparent border border-gray-500" :class="{ 'bg-gray-500': activeSlide == 3 }"></button>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex-shrink-0 ml-2 hidden lg:block w-16 h-16 p-5 rounded-full bg-gray-50 hover:bg-gray-100">
        <svg class="text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
        </svg>
      </button>
    </div>
  </div>
</section>