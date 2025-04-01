<section class="relative pb-12 bg-black overflow-hidden" x-data="{ mobileNavOpen: false, slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="relative w-2/3 ml-auto">
    <div class="absolute top-0 left-0 lg:mt-20 rounded-full h-20 md:h-160 w-80 md:w-160">
      <img class="object-contain transform scale-200" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
    </div>
    <div class="absolute top-1/2 right-0 -mr-64 mt-40 xl:mt-20 rounded-full h-20 lg:h-160 w-80 lg:w-160">
      <img class="object-contain transform scale-200" src="boldui-assets/elements/shadow-light-7.svg" alt="">
    </div>
    <div class="absolute top-0 right-0 -mt-52 lg:-mt-0 -mr-64">
      <div class="transform rotate-45 clip-path md:-mt-20">
        <img class="mt-40 lg:mt-0 transform -rotate-45 h-full" src="boldui-assets/images/photo-women.png" alt="">
      </div>
    </div>
  </div>
  <nav class="relative flex px-16 justify-between bg-transparent border-b">
    <div class="pr-14 py-8 lg:border-r">
      <a class="inline-block text-xl text-white font-medium font-heading" href="#">
        <img class="h-8" width="auto" src="boldui-assets/logo/logo-boldui-light.svg" alt="">
      </a>
    </div>
    <button x-on:click="mobileNavOpen = !mobileNavOpen" class="lg:hidden self-center">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect y="6" width="24" height="2" fill="white"></rect><rect y="11" width="24" height="2" fill="white"></rect><rect y="16" width="24" height="2" fill="white"></rect></svg>
    </button>
    <div class="hidden lg:flex items-center pl-16 py-8 border-l">
      <div class="flex items-center">
        <a class="inline-block text-white hover:underline text-sm font-heading" href="#">Sign In</a>
        <span class="mx-2 text-white">/</span>
        <a class="inline-block text-white hover:underline text-sm font-heading" href="#">Support</a>
      </div>
    </div>
  </nav>
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap py-24 xl:pb-52">
      <div class="w-full md:w-1/2 mb-6 md:mb-0 lg:mt-16">
        <div class="max-w-sm">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-white uppercase font-heading">Take care of your performance every day</h2>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-white uppercase font-heading">Maximize Your Brand's Revenue Potential</h2>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-white uppercase font-heading">Accelerate Your Brand's Growth:</h2>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                        <h2 class="mb-10 text-2xl sm:text-4xl md:text-5xl text-white uppercase font-heading">Boost Your Brand's Bottom Line</h2>
                    </div>
                </div>
            </div>
          <a class="inline-flex items-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
            <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
            </svg>
            <span class="text-sm uppercase font-heading">Start for free</span>
          </a>
        </div>
      </div>
      <div class="w-full md:w-1/2">
        <div class="flex flex-wrap h-full">
          <div class="hidden md:block w-full">
            <div class="flex items-center justify-end">
              <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-3 h-3 mr-6 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide==0, 'bg-gray-300': activeSlide!=0 }"></button>
              <button x-on:click="activeSlide = 1, slideWidth = $refs['slide1'].offsetWidth * 1" class="inline-block w-3 h-3 mr-6 bg-gray-300 rounded-full" :class="{ 'bg-blue-500': activeSlide==1, 'bg-gray-300': activeSlide!=1 }"></button>
              <button x-on:click="activeSlide = 2, slideWidth = $refs['slide1'].offsetWidth * 2" class="inline-block w-3 h-3 mr-6 bg-gray-300 rounded-full" :class="{ 'bg-blue-500': activeSlide==2, 'bg-gray-300': activeSlide!=2 }"></button>
              <button x-on:click="activeSlide = 3, slideWidth = $refs['slide1'].offsetWidth * 3" class="inline-block w-3 h-3 bg-gray-300 rounded-full" :class="{ 'bg-blue-500': activeSlide==3, 'bg-gray-300': activeSlide!=3 }"></button>
            </div>
          </div>
          <a class="mt-4 md:mt-0 flex md:ml-auto items-end text-white hover:underline" href="#">
            <span class="mr-2 font-heading">Request a demo</span>
            <svg class="mb-2" width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="#FFEC3E"></path>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-25"></div>
    <nav class="relative flex flex-col py-8 px-10 w-full h-full bg-black border-r overflow-y-auto">
      <a class="inline-block text-xl text-white font-medium font-heading mb-16 md:mb-32" href="#">
        <img class="h-8" width="auto" src="boldui-assets/logo/logo-boldui-light.svg" alt="">
      </a>
      <ul class="mb-32">
        <li class="mb-10">
          <a class="flex items-center" href="#">
            <span class="mr-3 text-lg text-white">About</span>
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.48047H0V5.57278H12.01V8.71124L16 4.52663L12.01 0.34201V3.48047Z" fill="#FFEC3E"></path>
            </svg>
          </a>
        </li>
        <li class="mb-10">
          <a class="flex items-center" href="#">
            <span class="mr-3 text-lg text-white">Company</span>
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.48047H0V5.57278H12.01V8.71124L16 4.52663L12.01 0.34201V3.48047Z" fill="#FFEC3E"></path>
            </svg>
          </a>
        </li>
        <li class="mb-10">
          <a class="flex items-center" href="#">
            <span class="mr-3 text-lg text-white">Services</span>
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.48047H0V5.57278H12.01V8.71124L16 4.52663L12.01 0.34201V3.48047Z" fill="#FFEC3E"></path>
            </svg>
          </a>
        </li>
        <li>
          <a class="flex items-center" href="#">
            <span class="mr-3 text-lg text-white">Contact</span>
            <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.48047H0V5.57278H12.01V8.71124L16 4.52663L12.01 0.34201V3.48047Z" fill="#FFEC3E"></path>
            </svg>
          </a>
        </li>
      </ul>
      <a class="flex mb-8 items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
        <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
        </svg>
        <span class="text-sm font-medium uppercase tracking-wider">Sign Up</span>
      </a>
      <a class="flex mb-10 items-center text-white hover:underline" href="#">
        <span class="mr-2 text-sm">Log In</span>
        <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M12.01 3.95383H0V6.04614H12.01V9.1846L16 4.99998L12.01 0.815369V3.95383Z" fill="#FFEC3E"></path>
        </svg>
      </a>
      <p class="text-sm text-gray-500">All rights reserved © BoldUI 2021</p>
    </nav>
  </div>
</section>