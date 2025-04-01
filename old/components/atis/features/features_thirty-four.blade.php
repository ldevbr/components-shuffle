<section x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-900 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="relative flex">
        <div class="hidden xl:absolute inset-y-0 left-0 -ml-6 xl:flex items-center">
          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-l-xl rounded-t-xl text-white z-10">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
          </button>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                <div class="inline-block w-full whitespace-normal relative overflow-hidden">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                        <img class="md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded" src="https://images.unsplash.com/photo-1489493512598-d08130f49bea?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1048&amp;q=80" alt="">
                        <div class="xl:hidden mt-12 text-center">
                          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-l-xl rounded-t-xl text-white z-10 transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                          </button>
                          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-r-xl rounded-t-xl text-white transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                          </button>
                        </div>
                        <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded bg-gray-800 border-gray-50 shadow-md text-center">
                          <span class="font-bold text-purple-600">Dolor sit amet consectutar</span>
                          <h2 class="text-5xl font-bold font-heading text-white">Build &amp; Launch without problems</h2>
                          <p class="max-w-xs mx-auto text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque efficitur nisl sodales egestas lobortis.</p>
                        </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal relative overflow-hidden">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                        <img class="md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded" src="https://images.unsplash.com/photo-1489493512598-d08130f49bea?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1048&amp;q=80" alt="">
                        <div class="xl:hidden mt-12 text-center">
                          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-l-xl rounded-t-xl text-white z-10 transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                          </button>
                          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-r-xl rounded-t-xl text-white transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                          </button>
                        </div>
                        <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded bg-gray-800 border-gray-50 shadow-md text-center">
                          <span class="font-bold text-purple-600">Dolor sit amet consectutar</span>
                          <h2 class="text-5xl font-bold font-heading text-white">Smooth Build &amp; Launch</h2>
                          <p class="max-w-xs mx-auto text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque efficitur nisl sodales egestas lobortis.</p>
                        </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal relative overflow-hidden">
                    <div class="w-full xl:w-4/5 xl:ml-auto">
                        <img class="md:max-w-xl xl:max-w-4xl mx-auto relative object-cover rounded" src="https://images.unsplash.com/photo-1489493512598-d08130f49bea?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1048&amp;q=80" alt="">
                        <div class="xl:hidden mt-12 text-center">
                          <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-l-xl rounded-t-xl text-white z-10 transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                          </button>
                          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-r-xl rounded-t-xl text-white transition duration-200">
                            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
                            </svg>
                          </button>
                        </div>
                        <div class="xl:absolute top-0 left-0 mt-12 xl:mt-20 max-w-xl mx-auto xl:mx-0 p-6 xl:py-24 rounded bg-gray-800 border-gray-50 shadow-md text-center">
                          <span class="font-bold text-purple-600">Dolor sit amet consectutar</span>
                          <h2 class="text-5xl font-bold font-heading text-white">Effortless Deployment</h2>
                          <p class="max-w-xs mx-auto text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque efficitur nisl sodales egestas lobortis.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden xl:absolute inset-y-0 right-0 -mr-8 xl:flex items-center">
          <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="p-4 bg-purple-600 hover:bg-purple-700 rounded-r-xl rounded-t-xl text-white">
            <svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>