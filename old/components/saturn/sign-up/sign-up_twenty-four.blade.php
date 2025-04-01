<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative py-20 lg:py-10 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4 xl:items-end">
        <div class="w-full lg:w-1/2 px-4 order-last lg:order-first">
          <div class="relative max-w-md mx-auto lg:mx-0 lg:max-w-2xl h-full">
            <img class="block w-full h-166 sm:h-full object-cover rounded-3xl" src="saturn-assets/images/sign-up/image-blue-scary.png" alt="">
            <div class="absolute top-0 left-0 h-full w-full p-8 pb-16 xs:p-16">
              <div class="flex flex-col h-full justify-between">
                <div class="flex items-start justify-between">
                  <a class="inline-block mt-2" href="#">
                    <img class="h-8" src="saturn-assets/logos/logo-saturn-light.svg" alt="">
                  </a>
                  <div>
                    <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" :class="{'bg-orange-900': activeSlide === 0, 'bg-white hover:bg-orange-100': activeSlide !== 0 }" class="bg-orange-900 inline-block mr-2 h-1 w-5 rounded-full cursor-pointer"></button>
                    <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" :class="{'bg-orange-900': activeSlide === 1, 'bg-white hover:bg-orange-100': activeSlide !== 1 }" class="bg-white hover:bg-orange-100 inline-block mr-2 h-1 w-5 rounded-full cursor-pointer"></button>
                    <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" :class="{'bg-orange-900': activeSlide === 2, 'bg-white hover:bg-orange-100': activeSlide !== 2 }" class="bg-white hover:bg-orange-100 inline-block h-1 w-5 rounded-full cursor-pointer"></button>
                  </div>
                </div>
                <div class="max-w-sm">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                            <div x-ref="slide1" class="flex-shrink-0 h-full w-full p-5">
                                <div class="flex mb-6 items-center">
                                  <img class="h-8" src="saturn-assets/images/sign-up/avatar-small-5.png" alt="">
                                  <div class="ml-4">
                                    <span class="block text-white font-medium leading-none">Maria Jola</span>
                                    <span class="text-xs text-white opacity-50">Staff Accounting</span>
                                  </div>
                                </div>
                                <p class="text-white font-medium">I’m impressed with the result I’ve seen since starting to use this product, I begin receiving client and project in the first week.</p>
                            </div>
                            <div x-ref="slide2" class="flex-shrink-0 h-full w-full p-5">
                                <div class="flex mb-6 items-center">
                                  <img class="h-8" src="saturn-assets/images/sign-up/avatar-small-3.png" alt="">
                                  <div class="ml-4">
                                    <span class="block text-white font-medium leading-none">Kristin Watson</span>
                                    <span class="text-xs text-white opacity-50">Medical Assistant</span>
                                  </div>
                                </div>
                                <p class="text-white font-medium">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</p>
                            </div>
                            <div x-ref="slide3" class="flex-shrink-0 h-full w-full p-5">
                                <div class="flex mb-6 items-center">
                                  <img class="h-8" src="saturn-assets/images/sign-up/avatar-small-4.png" alt="">
                                  <div class="ml-4">
                                    <span class="block text-white font-medium leading-none">Darrell Steward</span>
                                    <span class="text-xs text-white opacity-50">Marketing Coordinator</span>
                                  </div>
                                </div>
                                <p class="text-white font-medium">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                            </div>
                        </div>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-md mx-auto lg:mr-0 lg:py-12 xl:py-0">
            <h3 class="font-heading text-4xl text-gray-900 font-semibold mb-4">Sign up to your account</h3>
            <p class="text-lg text-gray-500 mb-10">See our software in action with the demo version</p>
            <form action="">
              <div class="mb-5">
                <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="text" placeholder="Enter your Name">
              </div>
              <div class="mb-5">
                <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="text" placeholder="Enter your email">
              </div>
              <div class="mb-5">
                <div class="relative">
                  <input class="w-full py-3 px-4 text-sm text-gray-900 placeholder-gray-400 border border-gray-200 focus:border-purple-500 focus:outline-purple rounded-lg" type="password" placeholder="min 12 cars">
                  <button class="absolute top-1/2 right-0 mr-3 transform -translate-y-1/2 inline-block hover:scale-110 transition duration-100">
                    <img src="saturn-assets/images/sign-up/icon-eye.svg" alt="">
                  </button>
                </div>
              </div>
              <div class="flex mb-6 items-center">
                <input type="checkbox" value="" id="">
                <label class="ml-2 text-xs text-gray-800" for="">Remember me</label>
              </div>
              <button class="relative group block w-full mb-6 py-3 px-5 text-center text-sm font-semibold text-orange-50 bg-orange-900 rounded-full overflow-hidden" type="submit">
                <div class="absolute top-0 right-full w-full h-full bg-gray-900 transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
                <span class="relative">Login</span>
              </button>
              <div class="flex mb-6 items-center">
                <div class="w-full h-px bg-gray-300"></div>
                <span class="mx-4 text-sm font-semibold text-gray-500">Or</span>
                <div class="w-full h-px bg-gray-300"></div>
              </div>
              <a class="inline-flex w-full mb-5 py-3 px-4 items-center justify-center rounded-full border border-gray-200 hover:border-gray-400 transition duration-100" href="#">
                <img src="saturn-assets/images/sign-up/icon-facebook.svg" alt="">
                <span class="ml-4 text-sm font-semibold text-gray-500">Login with Facebook</span>
              </a>
              <a class="inline-flex w-full mb-16 py-3 px-4 items-center justify-center rounded-full border border-gray-200 hover:border-gray-400 transition duration-100" href="#">
                <img src="saturn-assets/images/sign-up/icon-apple.svg" alt="">
                <span class="ml-4 text-sm font-semibold text-gray-500">Login with Apple</span>
              </a>
              <div class="text-center">
                <span class="text-xs font-semibold text-gray-900">
                  <span>Already have an account?</span>
                  <a class="inline-block ml-1 text-blue-900 hover:text-blue-700" href="#">Sign in</a>
                </span>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>