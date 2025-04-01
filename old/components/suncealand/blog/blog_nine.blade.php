<section class="py-20 md:pt-36 md:pb-32 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl">
      <div class="inline-flex py-2 px-5 items-center bg-gray-900 rounded-full mb-10">
        <span class="block w-2 h-2 mr-2 rounded-full bg-blue-500"></span>
        <span class="uppercase text-sm text-gray-100 font-medium tracking-tight">BLOG</span>
      </div>
      <h2 class="text-5xl sm:text-7xl lg:text-8xl font-heading font-semibold text-white">Always hungry for new knowledge</h2>
    </div>
  </div>
  <div class="ml-10 mt-18 mb-16 border-b border-gray-500 border-opacity-40"></div>
  <div class="relative">
    <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden md:flex absolute top-0 right-0 z-10 mt-28 sm:mt-48 mr-8 w-16 h-16 items-center justify-center bg-gray-900 rounded-full hover:bg-black transition duration-300 ease-in-out">
      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1.00193 0.666504L0.0585938 1.60984L3.78193 5.33317L4.50195 5.99984L3.78193 6.6665L0.0585938 10.3898L1.00193 11.3332L6.33526 5.99984L1.00193 0.666504Z" fill="white"></path>
      </svg>
    </button>
    <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" :class="{ 'flex': activeSlide > 0, 'hidden': activeSlide < 1 }" class="hidden absolute top-0 right-0 z-10 mt-28 sm:mt-48 mr-28 w-16 h-16 items-center justify-center bg-gray-900 rounded-full hover:bg-black transform rotate-180 transition duration-300 ease-in-out">
      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1.00193 0.666504L0.0585938 1.60984L3.78193 5.33317L4.50195 5.99984L3.78193 6.6665L0.0585938 10.3898L1.00193 11.3332L6.33526 5.99984L1.00193 0.666504Z" fill="white"></path>
      </svg>
    </button>
    <div class="container px-4 mx-auto">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-6">
          <div x-ref="slide1" class="flex-shrink-0 w-full md:max-w-md lg:max-w-2xl 2xl:max-w-4xl p-6">
            <a class="group block" href="#">
              <img class="transform group-hover:translate-y-3 transition ease-in-out duration-1000 h-72 sm:h-112 w-full mb-12 rounded-4xl object-cover" src="suncealand-assets/images/purple-fill-blog-placeholder.png" alt="">
              <div class="max-w-md">
                <h4 class="font-heading text-3xl sm:text-4xl font-semibold text-white mb-12">How to Start a Podcast: Step by Step Guide</h4>
                <span class="inline-block mr-6 text-2xs text-gray-200 font-medium">15 JUN 22</span>
                <span class="inline-flex items-center font-base text-white font-semibold">
                  <span class="mr-2">Learn more</span>
                  <div class="relative transition duration-500 animate-pulse">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                    </svg>
                    <div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                  </div>
                </span>
              </div>
            </a>
          </div>
          <div x-ref="slide2" class="flex-shrink-0 w-full md:max-w-md lg:max-w-2xl 2xl:max-w-4xl p-6">
            <a class="group block" href="#">
              <img class="transform group-hover:translate-y-3 transition ease-in-out duration-1000 h-72 sm:h-112 w-full mb-12 rounded-4xl object-cover" src="suncealand-assets/images/blog-photo-large-photograph-view.png" alt="">
              <div class="max-w-md">
                <h4 class="font-heading text-4xl font-semibold text-white mb-12">Best Free Podcast Courses for 2022</h4>
                <span class="inline-block mr-6 text-2xs text-gray-200 font-medium">15 JUN 22</span>
                <span class="inline-flex items-center font-base text-white font-semibold">
                  <span class="mr-2">Learn more</span>
                  <div class="relative transition duration-500 animate-pulse">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                    </svg>
                    <div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                  </div>
                </span>
              </div>
            </a>
          </div>
          <div x-ref="slide3" class="flex-shrink-0 w-full md:max-w-md lg:max-w-2xl 2xl:max-w-4xl p-6">
            <a class="group block" href="#">
              <img class="transform group-hover:translate-y-3 transition ease-in-out duration-1000 h-72 sm:h-112 w-full mb-12 rounded-4xl object-cover" src="suncealand-assets/images/purple-fill-blog-placeholder.png" alt="">
              <div class="max-w-md">
                <h4 class="font-heading text-3xl sm:text-4xl font-semibold text-white mb-12">Podcasting 101: A Beginner's Guide to Launching Your Show</h4>
                <span class="inline-block mr-6 text-2xs text-gray-200 font-medium">25 JUN 22</span>
                <span class="inline-flex items-center font-base text-white font-semibold">
                  <span class="mr-2">Learn more</span>
                  <div class="relative transition duration-500 animate-pulse">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                    </svg>
                    <div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                  </div>
                </span>
              </div>
            </a>
          </div>
          <div x-ref="slide4" class="flex-shrink-0 w-full md:max-w-md lg:max-w-2xl 2xl:max-w-4xl p-6">
            <a class="group block" href="#">
              <img class="transform group-hover:translate-y-3 transition ease-in-out duration-1000 h-72 sm:h-112 w-full mb-12 rounded-4xl object-cover" src="suncealand-assets/images/blog-photo-large-photograph-view.png" alt="">
              <div class="max-w-md">
                <h4 class="font-heading text-4xl font-semibold text-white mb-12">Unlocking Your Voice: The Ultimate Podcasting Primer</h4>
                <span class="inline-block mr-6 text-2xs text-gray-200 font-medium">26 JUN 22</span>
                <span class="inline-flex items-center font-base text-white font-semibold">
                  <span class="mr-2">Learn more</span>
                  <div class="relative transition duration-500 animate-pulse">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                    </svg>
                    <div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                  </div>
                </span>
              </div>
            </a>
          </div>
          <div x-ref="slide5" class="flex-shrink-0 w-full md:max-w-md lg:max-w-2xl 2xl:max-w-4xl p-6">
            <a class="group block" href="#">
              <img class="transform group-hover:translate-y-3 transition ease-in-out duration-1000 h-72 sm:h-112 w-full mb-12 rounded-4xl object-cover" src="suncealand-assets/images/purple-fill-blog-placeholder.png" alt="">
              <div class="max-w-md">
                <h4 class="font-heading text-3xl sm:text-4xl font-semibold text-white mb-12">Mastering Podcasting: Essential Tools and Techniques</h4>
                <span class="inline-block mr-6 text-2xs text-gray-200 font-medium">27 JUN 22</span>
                <span class="inline-flex items-center font-base text-white font-semibold">
                  <span class="mr-2">Learn more</span>
                  <div class="relative transition duration-500 animate-pulse">
                    <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                    </svg>
                    <div class="absolute top-0 right-0 -mr-2 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                    <div class="absolute top-0 right-0 -mr-4 opacity-0 group-hover:opacity-100 transition-opacity duration-500">
                      <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.00193 0.666626L0.0585938 1.60996L3.78193 5.33329L4.50195 5.99996L3.78193 6.66663L0.0585938 10.39L1.00193 11.3333L6.33526 5.99996L1.00193 0.666626Z" fill="currentColor"></path>
                      </svg>
                    </div>
                  </div>
                </span>
              </div>
            </a>
          </div>
        </div>
        <div class="flex mt-20">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex md:hidden mx-auto w-16 h-16 items-center justify-center bg-gray-900 rounded-full hover:bg-black transform rotate-180 transition duration-300 ease-in-out">
            <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1.00193 0.666504L0.0585938 1.60984L3.78193 5.33317L4.50195 5.99984L3.78193 6.6665L0.0585938 10.3898L1.00193 11.3332L6.33526 5.99984L1.00193 0.666504Z" fill="white"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex md:hidden mx-auto w-16 h-16 items-center justify-center bg-gray-900 rounded-full hover:bg-black transition duration-300 ease-in-out">
            <svg width="7" height="12" viewBox="0 0 7 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1.00193 0.666504L0.0585938 1.60984L3.78193 5.33317L4.50195 5.99984L3.78193 6.6665L0.0585938 10.3898L1.00193 11.3332L6.33526 5.99984L1.00193 0.666504Z" fill="white"></path>
            </svg>
          </button>
        </div>
    </div>
  </div>
  <div class="ml-10 mt-16 md:mt-52 border-t border-gray-500 border-opacity-40"></div>
</section>