<section class="py-10 bg-gray-50 overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="py-16 px-8 bg-white border border-gray-100 rounded-3xl">
      <div class="max-w-7xl mx-auto">
        <div class="max-w-lg mb-16 mx-auto text-center">
          <span class="inline-block mb-2 text-sm text-blue-500 font-bold uppercase tracking-widest">Testimonials</span>
          <h2 class="font-heading text-4xl md:text-5xl text-gray-900 font-black tracking-tight">Our customer says</h2>
        </div>
        <div class="flex flex-wrap -m-8">
          <div class="w-full md:w-1/2 p-8">
            <img class="mx-auto md:ml-0 rounded-3xl" src="zanrly-assets/images/testimonials/woman.png" alt="">
          </div>
          <div class="w-full md:w-1/2 p-8">
            <div class="flex flex-col justify-between h-full">
              <div class="mb-20">
                <div class="overflow-hidden">
                  <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="mb-8 whitespace-nowrap transition-transform duration-500 ease-in-out">
                      <div class="inline-block w-full whitespace-normal">
                        <p class="mb-10 text-2xl font-bold">"Had some issues where my site crashed and broke, reached out to Shuffle Editor to see if they could help me fix it. Even though we are 12 hours apart in time, they were quick to reply and helpful/willing to do what is needed to fix the issue."</p>
                        <h3 class="font-heading text-2xl font-black">Monica</h3>
                        <p class="text-sm text-gray-700 font-bold">@monicajohnson</p>
                      </div>
                      <div class="visibility-item inline-block w-full whitespace-normal">
                        <p class="mb-10 text-2xl font-bold">"Experienced a sudden website malfunction, leading me to contact Shuffle Editor for assistance. Despite a 12-hour time difference, their prompt response and eagerness to address and resolve the issue were truly commendable. Grateful for their quick and effective support."</p>
                        <h3 class="font-heading text-2xl font-black">Joanna</h3>
                        <p class="text-sm font-bold">@monicajohnson</p>
                      </div>
                      <div class="visibility-item inline-block w-full whitespace-normal">
                        <p class="mb-10 text-2xl font-bold">"Encountered a critical website breakdown, prompting me to seek assistance from Shuffle Editor. Despite a significant 12-hour time gap, their swift response and proactive approach to resolving the issue showcased a commendable dedication to helping clients."</p>
                        <h3 class="font-heading text-2xl font-black">Lily</h3>
                        <p class="text-sm font-bold">@monicajohnson</p>
                      </div>
                  </div>
                </div>
              </div>
              <div class="block">
                <div class="flex flex-wrap items-center justify-between -m-4">
                  <div class="w-auto p-4">
                    <div class="flex flex-wrap -m-1.5">
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/insta-dark.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/twitter-dark.svg" alt="">
                        </a>
                      </div>
                      <div class="w-auto p-1.5">
                        <a class="flex items-center justify-center w-10 h-10 bg-white rounded-full" href="#">
                          <img src="zanrly-assets/images/fb.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-auto p-4">
                    <div class="flex flex-wrap -m-2">
                      <div class="w-auto p-2">
                        <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="inline-block px-10 py-3.5 text-gray-200 hover:text-blue-500 bg-gray-100 hover:bg-gray-50 rounded-full">
                          <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.98023 0.319993L2.77023 3.52999L0.800234 5.48999C-0.0297656 6.31999 -0.0297656 7.66999 0.800234 8.49999L5.98023 13.68C6.66023 14.36 7.82023 13.87 7.82023 12.92V7.30999V1.07999C7.82023 0.119992 6.66023 -0.360007 5.98023 0.319993Z" fill="currentColor"></path>
                          </svg>
                        </button>
                      </div>
                      <div class="w-auto p-2">
                        <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-block px-10 py-3.5 text-blue-500 bg-gray-100 rounded-full">
                          <svg width="8" height="14" viewBox="0 0 8 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.01977 0.319993L5.22977 3.52999L7.19977 5.48999C8.02977 6.31999 8.02977 7.66999 7.19977 8.49999L2.01977 13.68C1.33977 14.36 0.179766 13.87 0.179766 12.92V7.30999V1.07999C0.179766 0.119992 1.33977 -0.360007 2.01977 0.319993Z" fill="currentColor"></path>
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
      </div>
    </div>
  </div>
</section>