<section class="py-24 relative overflow-hidden bg-orange-50" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="container mx-auto px-4">
    <h1 class="text-4xl lg:text-5xl text-center font-bold font-heading max-w-md lg:max-w-xl mx-auto mb-24">For those seeking an enjoyable way to learn</h1>
    <div class="h-96 mb-32 lg:mb-16">
      <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -mx-4">
        <div x-ref="slide1" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-orange-100 bg-white shadow rounded-3xl p-8">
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
          <div class="border border-orange-100 bg-white shadow rounded-3xl p-8">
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
            <p class="text-lg">“I've been more productive with Solstice and my academic performance is getting better every semester.”</p>
          </div>
        </div> 
        <div x-ref="slide3" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-orange-400 bg-orange-500 shadow rounded-3xl px-8 lg:px-12 py-8 lg:py-14 relative">
            <div class="absolute bottom-20 -right-6">
              <svg xmlns="http://www.w3.org/2000/svg" width="57" height="65" viewBox="0 0 57 65" fill="none">
                <g filter="url(#filter0_d_185_4740)">
                  <path d="M2.57076 1.83274C2.48332 1.40567 2.93358 1.07136 3.304 1.28831L54.6184 31.3427C54.9928 31.5621 54.9274 32.133 54.5129 32.2634L28.9156 40.3103C28.8037 40.3455 28.7074 40.4198 28.6437 40.5201L15.5706 61.1005C15.3297 61.4798 14.7611 61.3746 14.6709 60.9341L2.57076 1.83274Z" fill="#530031"></path>
                  <path d="M26.9838 39.4296L26.9837 39.4297L15.8744 56.9186L5.189 4.72764L50.666 31.3632L28.3433 38.3807C27.7839 38.5565 27.3024 38.9281 26.9838 39.4296Z" stroke="white" stroke-width="4"></path>
                </g>
                <defs><filter id="filter0_d_185_4740" x="0.559814" y="0.220215" width="56.3052" height="64.1128" filterUnits="userSpaceOnUse" color-interpolation-filters="sRGB"><feFlood flood-opacity="0" result="BackgroundImageFix"></feFlood><feColorMatrix in="SourceAlpha" type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 127 0" result="hardAlpha"></feColorMatrix><feOffset dy="1"></feOffset><feGaussianBlur stdDeviation="1"></feGaussianBlur><feColorMatrix type="matrix" values="0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0 0.28 0"></feColorMatrix><feBlend mode="normal" in2="BackgroundImageFix" result="effect1_dropShadow_185_4740"></feBlend><feBlend mode="normal" in="SourceGraphic" in2="effect1_dropShadow_185_4740" result="shape"></feBlend></filter></defs>
              </svg>
            </div>
            <div class="flex items-center flex-wrap gap-4 mb-20">
              <div class="rounded-xl overflow-hidden">
                <img src="solstice-assets/images/testimonials/woman-avatar1.png" alt="">
              </div>
              <div class="p-2 rounded-lg bg-orange-400">
                <p>
                  <span class="text-white font-bold font-heading">Hanna Stanton,</span>
                  <span></span>
                  <span class="text-orange-50">Student</span>
                </p>
              </div>
            </div>
            <p class="text-white font-medium text-xl">“I can invite my friend to study in specific topic together. They took learning to the next level.”</p>
          </div>
        </div>
        <div x-ref="slide4" class="flex-shrink-0 w-full max-w-sm px-4">
          <div class="border border-orange-100 bg-white shadow rounded-3xl p-8">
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
          <div class="border border-orange-100 bg-white shadow rounded-3xl p-8">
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
    <div class="flex mx-auto w-40 h-1.5 bg-orange-100 rounded-full">
      <a href="#" x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" :class="{ 'bg-orange-500': activeSlide == 0 }" class="block w-1/5 h-1.5 bg-orange-500 rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" :class="{ 'bg-orange-500': activeSlide == 1 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" :class="{ 'bg-orange-500': activeSlide == 2 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" :class="{ 'bg-orange-500': activeSlide == 3 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
      <a href="#" x-on:click.prevent="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4" :class="{ 'bg-orange-500': activeSlide == 4 }" class="block w-1/5 h-1.5 bg-transparent rounded-full"></a>
    </div>
  </div>
</section>