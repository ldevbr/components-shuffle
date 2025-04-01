<section class="py-10 bg-gray-50 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="py-16 px-8 overflow-hidden bg-white rounded-3xl">
      <div class="max-w-7xl mx-auto mb-20">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex flex-nowrap -m-4 transition-transform duration-500 ease-in-out">
          <div x-ref="slide1" class="relative flex-shrink-0 max-w-3xl w-full p-4">
            <div :class="{ 'hidden': activeSlide == 0 }" class="hidden absolute z-10 top-0 left-0 bg-white bg-opacity-80 w-full h-full"></div>
            <div class="flex flex-wrap items-center -m-4">
              <div class="w-auto p-4">
                <img class="rounded-3xl" src="zanrly-assets/images/teams/woman.png" alt="">
              </div>
              <div class="flex-1 p-4">
                <div class="flex flex-col justify-between h-full">
                  <div class="flex-initial mb-6">
                    <h3 class="font-heading mb-2 text-4xl text-gray-900 font-black tracking-tight">Monica Johnson</h3>
                    <p class="text-lg text-gray-500 font-bold">CEO &amp; Founder</p>
                  </div>
                  <div class="flex-initial">
                    <p class="mb-8 text-gray-700 font-bold">Renowned for his experience in brand strategy and visual identities, lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</p>
                    <div class="flex flex-wrap -m-1.5">
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/insta.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/fb.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div x-ref="slide2" class="relative flex-shrink-0 max-w-3xl w-full p-4">
            <div :class="{ 'hidden': activeSlide == 1 }" class="absolute z-10 top-0 left-0 bg-white bg-opacity-80 w-full h-full"></div>
            <div class="flex flex-wrap items-center -m-4">
              <div class="w-auto p-4">
                <div class="relative">
                  <img class="rounded-3xl" src="zanrly-assets/images/teams/woman.png" alt="">
                  <div class="absolute z-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 flex items-center justify-center w-16 h-16 bg-gray-700 hover:bg-gray-600 rounded-full cursor-pointer">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.0198 5.31999L13.2298 8.52999L15.1998 10.49C16.0298 11.32 16.0298 12.67 15.1998 13.5L10.0198 18.68C9.33977 19.36 8.17977 18.87 8.17977 17.92V12.31V6.07999C8.17977 5.11999 9.33977 4.63999 10.0198 5.31999Z" fill="white"></path>
                    </svg>
                  </div>
                </div>
              </div>
              <div class="flex-1 p-4">
                <div class="flex flex-col justify-between h-full">
                  <div class="flex-initial mb-6">
                    <h3 class="font-heading mb-2 text-4xl text-gray-900 font-black tracking-tight">Monica Johnson</h3>
                    <p class="text-lg text-gray-500 font-bold">CEO &amp; Founder</p>
                  </div>
                  <div class="flex-initial">
                    <p class="mb-8 text-gray-700 font-bold">Renowned for his experience in brand strategy and visual identities, lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</p>
                    <div class="flex flex-wrap -m-1.5">
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/insta.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/fb.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div x-ref="slide3" class="relative flex-shrink-0 max-w-3xl w-full p-4">
            <div :class="{ 'hidden': activeSlide == 2 }" class="absolute z-10 top-0 left-0 bg-white bg-opacity-80 w-full h-full"></div>
            <div class="flex flex-wrap items-center -m-4">
              <div class="w-auto p-4">
                <img class="rounded-3xl" src="zanrly-assets/images/teams/woman.png" alt="">
              </div>
              <div class="flex-1 p-4">
                <div class="flex flex-col justify-between h-full">
                  <div class="flex-initial mb-6">
                    <h3 class="font-heading mb-2 text-4xl text-gray-900 font-black tracking-tight">Monica Johnson</h3>
                    <p class="text-lg text-gray-500 font-bold">CEO &amp; Founder</p>
                  </div>
                  <div class="flex-initial">
                    <p class="mb-8 text-gray-700 font-bold">Renowned for his experience in brand strategy and visual identities, lorem ipsum dolor sit amet, consectetur adipiscing elit. Suspendisse varius enim in eros elementum tristique.</p>
                    <div class="flex flex-wrap -m-1.5">
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/insta.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/fb.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap justify-center -m-1">
        <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-2 h-2 rounded-full bg-blue-500" :class="{'bg-blue-500': activeSlide == 0, 'bg-gray-300': activeSlide !== 0}" href="#"></a></div>
        <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block w-2 h-2 rounded-full bg-gray-700" :class="{'bg-blue-500': activeSlide == 1, 'bg-gray-300': activeSlide !== 1}" href="#"></a></div>
        <div class="w-auto p-1"><a x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block w-2 h-2 rounded-full bg-gray-700" :class="{'bg-blue-500': activeSlide == 2, 'bg-gray-300': activeSlide !== 2}" href="#"></a></div>
      </div>
    </div>
  </div>
</section>