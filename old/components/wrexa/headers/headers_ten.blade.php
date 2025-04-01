<section class="bg-gray-100" x-data="{ mobileNavOpen: false, slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <nav class="relative px-10 py-5 bg-white shadow">
    <a class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-block w-12 h-12" href="#">
      <img src="wrexa-assets/logos/logo-wrexa.svg" alt="" width="48">
    </a>
    <div class="flex w-full">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="3xl:hidden flex ml-auto items-center justify-center w-14 h-14 rounded-full bg-gray-100 hover:bg-gray-200">
        <svg width="20" height="9" viewBox="0 0 20 9" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.75" y1="1.25" x2="19.25" y2="1.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line><line x1="0.75" y1="8.25" x2="13.25" y2="8.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line></svg>
      </button>
      <ul class="hidden 3xl:flex mr-auto items-center">
        <li class="mr-14">
          <a class="inline-flex items-center text-sm text-gray-900 hover:text-gray-700" href="#">
            <span class="mr-4">Collection</span>
            <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </a>
        </li>
        <li class="mr-14"><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">Projects</a></li>
        <li class="mr-14"><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">About</a></li>
        <li><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">How to Start</a></li>
      </ul>
      <ul class="hidden 3xl:flex mr-16 items-center">
        <li class="mr-14"><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">Design</a></li>
        <li><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">Saved (3)</a></li>
      </ul>
      <a class="hidden 3xl:flex items-center" href="#">
        <div class="relative mr-4">
          <img class="w-12 h-12 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
          <div class="absolute bottom-0 left-0 -ml-2 flex items-center justify-center w-6 h-6 bg-green-800 rounded-full text-white text-xs">1</div>
        </div>
        <div class="pr-10 mr-auto">
          <h4 class="text-xs text-gray-400">Account</h4>
          <span>matloay</span>
        </div>
        <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </nav>
  <div class="container px-4 mx-auto">
    <div class="pt-32 mx-auto">
      <div class="flex flex-wrap justify-center items-center -mx-4 mb-14">
        <div class="w-full px-4 mb-10 text-center">
          <span class="text-lg">Welcome to Wrexa App</span>
        </div>
        <div class="hidden lg:block w-auto px-4">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block">
            <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="w-full lg:w-2/3 px-4 text-center">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                    <div x-ref="slide1" class="flex-shrink-0 w-full">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl">Customize your architectual design</h1>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl">Personalizing Your Architectural Vision</h1>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full">
                        <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl">Designing Architecture to Suit Your Style</h1>
                    </div>
                </div>
            </div>
          <div class="lg:hidden mt-16">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block mr-4">
              <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9 18L1 10L9 2" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </button>
            <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
              <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2 2L11 10L2 18" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </button>
          </div>
        </div>
        <div class="hidden lg:block w-auto px-4">
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
            <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="w-full mt-16 px-4 text-center"><a class="inline-block w-full sm:w-auto px-8 sm:px-16 py-4 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Discover Now</a></div>
      </div>
      <div class="max-w-max mx-auto mb-14">
        <div class="h-14 w-px bg-gray-900"></div>
        <div class="h-26 w-px bg-white"></div>
      </div>
      <img class="block w-full mx-auto" src="wrexa-assets/images/image-app-placeholder.png" alt="">
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 sm:max-w-xs z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-80"></div>
    <nav class="relative flex flex-col pt-12 pb-40 h-full w-full bg-gray-200 overflow-y-auto">
      <div class="px-12">
        <div>
          <a class="inline-block mb-52" href="#">
            <img src="wrexa-assets/logos/logo-wrexa.svg" alt="" width="auto">
          </a>
          <button type="button" aria-label="Close"></button>
        </div>
        <ul>
          <li class="mb-6">
            <a class="flex items-center justify-between" href="#">
              <span>Collection</span>
              <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </a>
          </li>
          <li class="mb-6"><a class="inline-block" href="#">Projects</a></li>
          <li class="mb-16"><a class="inline-block" href="#">About</a></li>
          <li class="mb-6"><a class="inline-block" href="#">How to Start</a></li>
          <li><a class="inline-block" href="#">Design</a></li>
        </ul>
      </div>
    </nav>
    <div class="absolute bottom-0 left-0 w-full">
      <a class="flex items-center pt-4 pb-5 pl-6 pr-4 bg-white" href="#">
        <div class="relative mr-4">
          <img class="w-12 h-12 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
          <div class="absolute bottom-0 left-0 -ml-2 flex items-center justify-center w-6 h-6 bg-green-800 rounded-full text-white text-xs">1</div>
        </div>
        <div class="pr-5 mr-auto">
          <h4 class="text-xs text-gray-400">Account</h4>
          <span>matloay</span>
        </div>
        <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </div>
</section>