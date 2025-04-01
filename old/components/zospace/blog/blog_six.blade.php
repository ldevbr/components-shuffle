<section class="relative py-20 2xl:py-40 bg-blue-50 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="mb-12 md:mb-24 lg:ml-32">
      <span class="text-lg text-blue-500 font-bold">What's new at Shuffle</span>
      <h2 class="mt-8 text-6xl lg:text-7xl font-bold font-heading">Latest blog</h2>
    </div>
    <div class="flex flex-wrap lg:flex-nowrap -m-5 items-center">
      <div class="flex-shrink-0 w-full lg:w-1/12 p-5">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="relative z-10 inline-flex w-14 h-14 items-center justify-center bg-blue-500 hover:bg-blue-600 rounded-full">
          <svg class="w-2 h-3" width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.84708 12.1077C7.05097 12.3133 7.05097 12.6436 6.84708 12.8476C6.64319 13.0517 6.31377 13.0525 6.10988 12.8476L0.152917 6.8708C-0.0509739 6.66673 -0.0509738 6.33645 0.152917 6.13087L6.10988 0.154027C6.31377 -0.0500387 6.64319 -0.0500386 6.84708 0.154027C7.05098 0.358848 7.05098 0.689887 6.84708 0.893952L1.4143 6.50121L6.84708 12.1077Z" fill="white"></path>
          </svg>
        </button>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="relative z-10 lg:hidden inline-flex ml-6 w-14 h-14 items-center justify-center bg-blue-500 hover:bg-blue-600 rounded-full">
          <svg class="w-2 h-3" width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.152917 0.894235C-0.0509742 0.688658 -0.0509742 0.358375 0.152917 0.15431C0.356808 -0.0497557 0.686228 -0.0505119 0.89012 0.15431L6.84708 6.13116C7.05097 6.33522 7.05097 6.6655 6.84708 6.87108L0.890119 12.8479C0.686227 13.052 0.356807 13.052 0.152916 12.8479C-0.0509753 12.6431 -0.0509753 12.3121 0.152916 12.108L5.5857 6.50074L0.152917 0.894235Z" fill="white"></path>
          </svg>
        </button>
      </div>
      <div class="flex-shrink-0 w-full lg:w-5/6 p-5">
        <div>
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-16">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-16">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/6822288/pexels-photo-6822288.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">29</p>
                                    <p class="text-xs uppercase text-gray-300">Feb</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">New: Is remote work working? A one year check-in</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/5325768/pexels-photo-5325768.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">28</p>
                                    <p class="text-xs uppercase text-gray-300">Feb</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">10 ways to keep your remote teams engaged</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-16">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/6822288/pexels-photo-6822288.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">04</p>
                                    <p class="text-xs uppercase text-gray-300">Apr</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">Navigating the Future of Work: Lessons from a Year of Remote Collaboration</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/5325768/pexels-photo-5325768.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">10</p>
                                    <p class="text-xs uppercase text-gray-300">Apr</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">Unlocking Productivity: Strategies for Managing Remote Teams Effectively</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-16">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/6822288/pexels-photo-6822288.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">04</p>
                                    <p class="text-xs uppercase text-gray-300">May</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">Visualizing Success: Harnessing Concept Mapping for Enhanced Learning and Creativity</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                        <div class="w-full lg:w-1/2 p-5">
                            <div class="pt-6 pb-14 h-full bg-white rounded-lg">
                                <div class="relative mb-8 h-52">
                                  <a href="#">
                                    <img class="w-full h-full object-cover object-top" src="https://images.pexels.com/photos/5325768/pexels-photo-5325768.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
                                  </a>
                                  <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
                                    <p class="text-xl font-bold">14</p>
                                    <p class="text-xs uppercase text-gray-300">May</p>
                                  </div>
                                </div>
                                <div class="px-14">
                                  <div class="pt-6 border-t border-gray-100">
                                    <a class="inline-block mb-6 text-lg font-bold" href="#">Remote Revolution: Adapting to the New Normal in Work Culture</a>
                                    <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
                                  </div>
                                </div>
                              </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
      <div class="flex-shrink-0 hidden lg:block w-1/12 px-4">
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="relative z-10 inline-flex w-14 h-14 items-center justify-center bg-blue-500 hover:bg-blue-600 rounded-full">
          <svg class="w-2 h-3" width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.152917 0.894235C-0.0509742 0.688658 -0.0509742 0.358375 0.152917 0.15431C0.356808 -0.0497557 0.686228 -0.0505119 0.89012 0.15431L6.84708 6.13116C7.05097 6.33522 7.05097 6.6655 6.84708 6.87108L0.890119 12.8479C0.686227 13.052 0.356807 13.052 0.152916 12.8479C-0.0509753 12.6431 -0.0509753 12.3121 0.152916 12.108L5.5857 6.50074L0.152917 0.894235Z" fill="white"></path>
          </svg>
        </button>
      </div>
      <div class="flex-shrink-0 hidden lg:blockx w-5/12 p-5">
        <div class="pt-6 pb-14 h-full bg-white rounded-lg">
          <div class="relative mb-8 h-52">
            <a href="#">
              <img class="w-full h-full object-cover" src="https://images.pexels.com/photos/5325708/pexels-photo-5325708.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
            </a>
            <div class="absolute bottom-0 left-0 ml-8 mb-6 px-3 pb-3 pt-1 inline-block bg-white rounded-b-2xl border-t-4 border-blue-500">
              <p class="text-xl font-bold">14</p>
              <p class="text-xs uppercase text-gray-300">Feb</p>
            </div>
          </div>
          <div class="px-14">
            <div class="pt-6 border-t border-gray-100">
              <a class="inline-block mb-6 text-lg font-bold" href="#">10 ways to keep your remote teams engaged</a>
              <p class="text-lg text-gray-300">This morning, platea dictumst nec nunc in hac habitasse dignissim accumsan.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-14 lg:mt-24 text-center"><a class="inline-block py-5 px-12 mr-4 bg-blue-500 hover:bg-blue-600 rounded-full text-white font-bold transition duration-200" href="#">See all</a></div>
  </div>
</section>