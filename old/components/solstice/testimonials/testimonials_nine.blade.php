<section class="py-24 overflow-hidden bg-orange-50" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/3 p-4">
        <div class="max-w-xs">
          <h1 class="text-4xl lg:text-5xl font-bold font-heading mb-6">What our users say</h1>
          <p class="text-gray-600 mb-10">Hundreds of companies and thousands of happy users</p>
        </div>
        <div class="flex flex-wrap gap-6 mb-16">
          <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="rounded-full border border-orange-100 bg-white hover:bg-gray-50 p-3 focus:ring focus:ring-orange-200 transition duration-200 shadow" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
          <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="rounded-full border border-orange-100 bg-white hover:bg-gray-50 p-3 focus:ring focus:ring-orange-200 transition duration-200 shadow" href="#">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
              <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="#282828" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
        </div>
      </div>
      <div class="w-full lg:w-2/3 p-4 relative h-96">
        <div class="lg:absolute lg:top-0 lg:transform lg:-right-3/4">
          <div class="hidden lg:block relative mb-16 w-80 lg:w-128 mx-auto lg:mx-0">
            <div class="absolute inset-0 h-0.5 bg-orange-100 w-full"></div>
            <div class="absolute left-0 top-0 h-0.5 w-1/3 bg-orange-500"></div>
          </div>
          <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -mx-4">
              <div x-ref="slide1" class="flex-shrink-0 w-full max-w-sm px-4">
                <div class="flex flex-col justify-between h-full border border-purple-800 bg-purple-900 p-8 rounded-3xl">
                  <h2 class="text-white text-lg font-semibold mb-20">“Since I started using the Solstice app, I've been more productive and my academic performance is getting better every semester, a big thank you!”</h2>
                  <div class="flex items-center gap-4 flex-wrap">
                    <div class="rounded-full bg-amber-200 overflow-hidden">
                      <img src="solstice-assets/images/testimonials/woman-avatar2.png" alt="">
                    </div>
                    <div>
                      <h2 class="text-white font-semibold mb-1">Elena Rae</h2>
                      <p class="text-purple-200 text-sm">Student</p>
                    </div>
                  </div>
                </div>
              </div>
              <div x-ref="slide2" class="flex-shrink-0 w-full max-w-sm px-4">
                <div class="flex flex-col justify-between h-full border border-purple-800 bg-purple-900 p-8 rounded-3xl">
                  <h2 class="text-white text-lg font-semibold mb-20">“Yesterday I had my first day to study. What a great experience learning something so useful in simple ways! Thank you Solstice.”</h2>
                  <div class="flex items-center gap-4 flex-wrap">
                    <div class="rounded-full bg-orange-50 overflow-hidden">
                      <img src="solstice-assets/images/testimonials/man-avatar1.png" alt="">
                    </div>
                    <div>
                      <h2 class="text-white font-semibold mb-1">Hanna Stanton</h2>
                      <p class="text-purple-200 text-sm">Student</p>
                    </div>
                  </div>
                </div>
              </div>
              <div x-ref="slide3" class="flex-shrink-0 w-full max-w-sm px-4">
                <div class="flex flex-col justify-between h-full border border-purple-800 bg-purple-900 p-8 rounded-3xl">
                  <h2 class="text-white text-lg font-semibold mb-20">“They shipping a platform that took learning to the next level. I can invite my friend to study in specific topic together in just two-click.”</h2>
                  <div class="flex items-center gap-4 flex-wrap">
                    <div class="rounded-full bg-orange-300 overflow-hidden">
                      <img src="solstice-assets/images/testimonials/man-avatar3.png" alt="">
                    </div>
                    <div>
                      <h2 class="text-white font-semibold mb-1">Rob Schapiro</h2>
                      <p class="text-purple-200 text-sm">Student</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>