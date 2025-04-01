<section x-data="{ activeSlide: 1, slideCount: 3 }" class="py-12 md:py-24 bg-radial-dark-green">
  <div class="container px-4 mx-auto">
    <div class="max-w-sm mx-auto md:max-w-none">
      <div class="flex flex-wrap -mx-4 mb-20 items-center justify-between">
        <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
          <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-white">Testimonials</h1>
        </div>
        <div class="w-full md:w-1/2 px-4">
          <div class="flex items-center md:justify-end">
            <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="group flex justify-center h-14 w-14 mr-6 p-px text-center text-sm text-gray-400 hover:text-white font-semibold rounded-lg" href="#">
              <div class="inline-flex items-stretch w-full h-full p-0.5 rounded-lg bg-gradient-to-b from-gray-700 via-gray-700 to-gray-700 group-hover:from-gray-500 group-hover:via-gray-700 group-hover:to-gray-700">
                <div class="flex w-full items-center justify-center px-4 bg-gray-800 bg-opacity-40 group-hover:bg-gray-700 rounded-md transition duration-300">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M15 6L9 12L15 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </button>
            <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="group flex justify-center h-14 w-14 mr-6 p-px text-center text-sm text-gray-400 hover:text-white font-semibold rounded-lg" href="#">
              <div class="inline-flex items-stretch w-full h-full p-0.5 rounded-lg bg-gradient-to-b from-gray-700 via-gray-700 to-gray-700 group-hover:from-gray-500 group-hover:via-gray-700 group-hover:to-gray-700">
                <div class="flex w-full items-center justify-center px-4 bg-gray-800 bg-opacity-40 group-hover:bg-gray-700 rounded-md transition duration-300">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M9 6L15 12L9 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </div>
            </button>
          </div>
        </div>
      </div>
    </div>
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="mb-8 whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap -mx-4 mb-20">
                  <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar2.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“We've saved tons of time already. Thanks guys, keep up the good work!”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar1.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“We've saved tons of time already. Thanks guys, keep up the good work!”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <div class="flex flex-wrap -mx-4 mb-20">
                  <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar2.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar1.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <div class="flex flex-wrap -mx-4 mb-20">
                  <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar2.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4">
                    <div class="max-w-sm mx-auto lg:max-w-none bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl overflow-hidden">
                      <div class="flex flex-wrap">
                        <div class="w-full lg:w-5/12">
                          <img class="w-full h-96 lg:h-full rounded-xl object-cover object-top" src="aurora-assets/testimonials/testimonials-avatar1.png" alt="">
                        </div>
                        <div class="w-full lg:w-7/12">
                          <div class="flex flex-col h-full py-8 px-6 sm:px-10">
                            <p class="text-2xl text-white font-semibold mb-24">“Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.”</p>
                            <div class="mt-auto">
                              <span class="block text-white font-semibold">Ethan Rauf</span>
                              <span class="text-sm text-gray-200">Founder of AIME Inc.</span>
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
    <div class="flex justify-center items-center">
      <button x-on:click="activeSlide=1" class="inline-block pt-1.5 w-4 transform hover:scale-x-150 mr-2 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 1 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
      <button x-on:click="activeSlide=2" class="inline-block pt-1.5 w-4 mr-2 transform hover:scale-x-150 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 2 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
      <button x-on:click="activeSlide=3" class="inline-block pt-1.5 w-4 transform hover:scale-x-150 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 3 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
    </div>
  </div>
</section>