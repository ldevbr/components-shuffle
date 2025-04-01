<section class="py-24 relative overflow-hidden bg-purple-900" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="container mx-auto px-4">
    <h1 class="text-white text-4xl lg:text-5xl text-center font-bold font-heading max-w-md lg:max-w-xl mx-auto mb-24">For those seeking an enjoyable way to learn</h1>
    <div class="h-96 mb-32 lg:mb-16">
      <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -mx-4">
        <div x-ref="slide1" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-gray-100 bg-white shadow rounded-3xl p-8">
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="bg-orange-50 rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/man-avatar3.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-gray-50 bg-opacity-50">
                <p>
                  <span class="font-bold font-heading">Ethan Maynard,</span>
                  <span></span>
                  <span class="text-gray-400">Student</span>
                </p>
              </div>
            </div>
            <p class="text-gray-700 text-lg">“Yesterday I had my first day to study. What a great experience learning something so useful in simple ways!.”</p>
          </div>
        </div>  
        <div x-ref="slide2" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-gray-100 bg-white shadow rounded-3xl p-8">
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="bg-orange-50 rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/man-avatar1.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-gray-50 bg-opacity-50">
                <p>
                  <span class="font-bold font-heading">Steven Klein,</span>
                  <span></span>
                  <span class="text-gray-400">Student</span>
                </p>
              </div>
            </div>
            <p class="text-gray-700 text-lg">“I've been more productive with Solstice and my academic performance is getting better every semester.”</p>
          </div>
        </div>  
        <div x-ref="slide3" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-gray-100 bg-white shadow rounded-3xl px-8 lg:px-12 py-8 lg:py-14 relative">
            <div class="absolute bottom-20 -right-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="57" height="65" viewBox="0 0 57 65" fill="none">
                <g filter="url(#filter0_d_185_3282)">
                  <path d="M2.57076 1.83286C2.48332 1.4058 2.93358 1.07148 3.304 1.28843L54.6184 31.3429C54.9928 31.5622 54.9274 32.1332 54.5129 32.2635L28.9156 40.3104C28.8037 40.3456 28.7074 40.4199 28.6437 40.5202L15.5706 61.1006C15.3297 61.4799 14.7611 61.3747 14.6709 60.9342L2.57076 1.83286Z" fill="#FF7100"></path>
                  <path d="M26.9838 39.4298L26.9837 39.4298L15.8744 56.9188L5.189 4.72776L50.666 31.3633L28.3433 38.3808C27.7839 38.5567 27.3024 38.9282 26.9838 39.4298Z" stroke="white" stroke-width="4"></path>
                </g>
                <defs><filter id="filter0_d_185_3282" x="0.559814" y="0.220398" width="56.3052" height="64.1128" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix><feOffset dy="1"></feOffset><feGaussianBlur stdDeviation="1"></feGaussianBlur><feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.28 0"></feColorMatrix><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_185_3282"></feBlend><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_185_3282" result="shape"></feBlend></filter></defs>
              </svg>
            </div>
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/woman-avatar1.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-gray-50 bg-opacity-50">
                <p>
                  <span class="font-bold font-heading">Hanna Stanton,</span>
                  <span></span>
                  <span class="text-gray-400">Student</span>
                </p>
              </div>
            </div>
            <p class="font-medium text-xl">“I can invite my friend to study in specific topic together. They took learning to the next level.”</p>
          </div>
        </div>  
        <div x-ref="slide4" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-gray-100 bg-white shadow rounded-3xl p-8">
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/man-avatar2.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-gray-50 bg-opacity-50">
                <p>
                  <span class="font-bold font-heading">Levin Sandoval,</span>
                  <span></span>
                  <span class="text-gray-400">Student</span>
                </p>
              </div>
            </div>
            <p class="text-gray-700 text-lg">“What a great learning experience. I had my first day to study learning something so useful in simple ways!”</p>
          </div>
        </div>  
        <div x-ref="slide5" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-gray-100 bg-white shadow rounded-3xl p-8">
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="bg-orange-50 rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/woman-avatar2.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-gray-50 bg-opacity-50">
                <p>
                  <span class="font-bold font-heading">Elena Rae,</span>
                  <span></span>
                  <span class="text-gray-400">Student</span>
                </p>
              </div>
            </div>
            <p class="text-gray-700 text-lg">“Yesterday I had my first day to study. What a great experience learning something so useful in simple ways! ”</p>
          </div>
        </div>  
      </div>
    </div>
    <div class="flex mx-auto w-40 h-1.5 bg-purple-700 rounded-full">
      <a href="#" x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" :class="{ 'bg-orange-500': activeSlide == 0 }" class="block w-1/5 h-1.5 bg-orange-500 rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" :class="{ 'bg-orange-500': activeSlide == 1 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" :class="{ 'bg-orange-500': activeSlide == 2 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" :class="{ 'bg-orange-500': activeSlide == 3 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4" :class="{ 'bg-orange-500': activeSlide == 4 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
    </div>
  </div>
</section>