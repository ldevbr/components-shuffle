<div x-data="{ category: '', slideWidth: 0, activeSlide: 0, slideCount: 3 }" x-init="category = $refs.category1.textContent">
  <section class="p-8 pb-0 font-medium bg-blueGray-100">
    <div class="relative py-24 2xl:py-44 bg-white z-10 rounded-t-10xl">
      <div class="container px-4 mx-auto">
        <h2 class="mb-16 xl:mb-28 font-heading text-9xl md:text-10xl xl:text-11xl leading-tight">Works</h2>
        <div class="py-6 px-5 mb-20 xl:py-3 font-heading text-xl leading-7 bg-gray-50 rounded-8xl">
          <div class="md:grid md:grid-cols-2 xl:grid-cols-5 md:text-center xl:max-w-max xl:mx-auto">
            <a x-ref="category1" class="block py-5 px-8 2xl:px-14 rounded-5xl shadow-lg bg-white" :class="{'bg-white shadow-lg': category == $refs.category1.textContent}" x-on:click.prevent="category = $refs.category1.textContent" href="#">Mobile Apps</a>
            <a x-ref="category2" class="block py-5 2xl:px-14 px-8 rounded-5xl" :class="{'bg-white shadow-lg': category == $refs.category2.textContent}" x-on:click.prevent="category = $refs.category2.textContent" href="#">Web Design</a>
            <a x-ref="category3" class="block py-5 px-8 2xl:px-14 rounded-5xl" :class="{'bg-white shadow-lg': category == $refs.category3.textContent}" x-on:click.prevent="category = $refs.category3.textContent" href="#">Commercial</a>
            <a x-ref="category4" class="block py-5 px-8 2xl:px-14 rounded-5xl" :class="{'bg-white shadow-lg': category == $refs.category4.textContent}" x-on:click.prevent="category = $refs.category4.textContent" href="#">Social media</a>
            <a x-ref="category5" class="block py-5 px-8 2xl:px-14 rounded-5xl" :class="{'bg-white shadow-lg': category == $refs.category5.textContent}" x-on:click.prevent="category = $refs.category5.textContent" href="#">UX Design</a>
          </div>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap -mx-4 mb-20 xl:mb-36">
                      <div class="w-full lg:w-6/12 px-4 mb-6 lg:mb-0">
                        <div class="relative max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-glass.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">XAOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">Xaos Redesign</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4 mb-6 md:mb-0">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-man.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">ASOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">New site for asos</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-dark.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">UNF CO</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">New site for UNF</a></div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap -mx-4 mb-20 xl:mb-36">
                      <div class="w-full lg:w-6/12 px-4 mb-6 lg:mb-0">
                        <div class="relative max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-glass.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">XAOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">R3volution Redux</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4 mb-6 md:mb-0">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-man.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">ASOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">InnovateX Metamorphosis</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-dark.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">UNF CO</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">ElevateX: A Transformation Tale</a></div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap -mx-4 mb-20 xl:mb-36">
                      <div class="w-full lg:w-6/12 px-4 mb-6 lg:mb-0">
                        <div class="relative max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-glass.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl shadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">XAOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">VisionX Phoenix: A Resurgence</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4 mb-6 md:mb-0">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-man.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">ASOS LTD</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">NexGen 2.0: Redefined Xperience</a></div>
                          </div>
                        </div>
                      </div>
                      <div class="w-full md:w-1/2 lg:w-3/12 px-4">
                        <div class="relative mx-auto max-w-max" href="#">
                          <img src="uinel-assets/images/portfolio/portfolio5-dark.png" alt="">
                          <div class="h-32 bg-gray-50 bg-opacity-70 rounded-b-9xl"></div>
                          <div class="absolute bottom-12 w-full px-2">
                            <div class="py-12 px-6 md:px-14 bg-white rounded-5xl hadow-md"><a class="block mb-3 text-lg font-heading leading-5 text-purple-500 hover:text-purple-600" href="#">UNF CO</a><a class="font-heading leading-normal text-3xl xl:text-7xl hover:underline" href="#">RenovateX: The Redesign Journey</a></div>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex items-center mx-auto max-w-max">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-8 md:mr-48">
            <img src="uinel-assets/elements/portfolio/arrow-left-black.svg" alt="">
          </button>
          <div class="flex w-44 h-1 bg-gray-100 mx-auto">
            <a class="bg-indigo-500 w-1/3" :class="{ 'w-1/3': activeSlide == 0, 'w-2/3': activeSlide == 1, 'w-full': activeSlide == 2 }" href="#"></a>
          </div>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="ml-8 md:ml-48">
            <img src="uinel-assets/elements/portfolio/arrow-right-black.svg" alt="">
          </button>
        </div>
      </div>
    </div>
  </section>
  <div class="h-24 bg-yellow-500 -mt-16"></div>
</div>