<section x-data="{ mobileNavOpen: false, activeSlide: 1, slideCount: 3 }" class="bg-orange-50 relative">
    <div class="absolute top-0 bottom-0 left-0 bg-white w-1/3 hidden lg:block"></div>
    <div class="container mx-auto px-4 relative z-50">
        <div class="flex items-center justify-between py-5 -px-4">
            <div class="w-auto">
                <div class="flex flex-wrap items-center">
                <div class="w-auto mr-14">
                    <a href="#">
                    <img src="cronos-assets/logos/cronos-logo.svg" alt="">
                    </a>
                </div>
                </div>
            </div>
            <div class="w-auto">
                <div class="hidden lg:flex flex-wrap items-center">
                    <ul class="flex items-center mr-16">
                        <li class="mr-9 text-sm hover:text-gray-700"><a href="#">About</a></li>
                        <li class="mr-9 text-sm hover:text-gray-700"><a href="#">Company</a></li>
                        <li class="text-sm hover:text-gray-700"><a href="#">Services</a></li>
                    </ul>
                    <div class="flex items-center">
                        <a class="px-6 py-3 text-sm font-bold text-yellow-900 hover:underline mr-2" href="#">Sign In</a>
                        <a class="px-6 py-3 bg-yellow-500 text-sm text-yellow-900 font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Sign Up</a>
                    </div>
                </div>
                <div class="lg:hidden flex items-center">
                    <button x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 7C3.22386 7 3 6.77614 3 6.5C3 6.22386 3.22386 6 3.5 6H20.5C20.7761 6 21 6.22386 21 6.5C21 6.77614 20.7761 7 20.5 7H3.5ZM3.5 12C3.22386 12 3 11.7761 3 11.5C3 11.2239 3.22386 11 3.5 11H20.5C20.7761 11 21 11.2239 21 11.5C21 11.7761 20.7761 12 20.5 12H3.5ZM3 16.5C3 16.7761 3.22386 17 3.5 17H20.5C20.7761 17 21 16.7761 21 16.5C21 16.2239 20.7761 16 20.5 16H3.5C3.22386 16 3 16.2239 3 16.5Z" fill="#006251"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-4/6 sm:max-w-xs z-50">
          <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-80"></div>
          <nav class="relative z-10 px-9 pt-8 bg-white h-full overflow-y-auto">
            <div class="flex flex-wrap h-full">
              <div class="w-full">
                <div class="flex items-center justify-between -m-2 mb-10">
                  <div class="w-auto p-2">
                    <a class="inline-block" href="#">
                      <img src="cronos-assets/logos/cronos-logo.svg" alt="">
                    </a>
                  </div>
                  <div class="w-auto p-2">
                    <button x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg style="width: 18px; height: 18px;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                  </div>
                </div>
                <div class="flex flex-col w-full">
                  <ul>
                    <li class="mb-6"><a class="text-sm hover:text-gray-700" href="#">About</a></li>
                    <li class="mb-6"><a class="text-sm hover:text-gray-700" href="#">Company</a></li>
                    <li class="mb-6"><a class="text-sm hover:text-gray-700" href="#">Services</a></li>
                    <li><a class="text-sm hover:text-gray-700" href="#">Testimonials</a></li>
                  </ul>
                </div>
              </div>
              <div class="flex flex-col justify-end w-full pb-8">
                <div class="flex flex-wrap">
                  <div class="w-full">
                    <div class="block">
                        <a class="px-6 py-3 block text-center bg-green-500 text-white text-sm font-bold w-full mb-6 hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Try 14 Days Free Trial</a>
                        <p class="text-sm mb-4 text-center text-gray-500">© 2021 All rights reserved.</p>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </nav>
        </div>
    </div>
    <div class="container mx-auto p-4 mt-8 pb-16">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="relative max-w-md mb-16">
                    <div class="mt-6 -mr-6 ml-6 -mb-6 absolute inset-0 bg-green-500"></div>
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                            <div class="flex-shrink-0 px-4 w-full">
                                <img class="relative object-cover" style="height: 564px" src="https://images.unsplash.com/photo-1593062096033-9a26b09da705?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <img class="relative object-cover" style="height: 564px" src="https://images.unsplash.com/photo-1593062096033-9a26b09da705?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <img class="relative object-cover" style="height: 564px" src="https://images.unsplash.com/photo-1593062096033-9a26b09da705?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                            </div>
                        </div>
                    </div>
                    <div class="absolute bottom-0 right-0 flex">
                        <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="w-16 h-16 flex items-center justify-center bg-yellow-500 hover:bg-yellow-400 transition duration-200">
                            <svg style="width: 12px; height: 9px;" width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M1.70711 4H11.5C11.7761 4 12 4.22386 12 4.5C12 4.77614 11.7761 5 11.5 5H1.70711L4.85355 8.14645C5.04882 8.34171 5.04882 8.65829 4.85355 8.85355C4.65829 9.04882 4.34171 9.04882 4.14645 8.85355L0.146447 4.85355C-0.0488155 4.65829 -0.0488155 4.34171 0.146447 4.14645L4.14645 0.146447C4.34171 -0.0488155 4.65829 -0.0488155 4.85355 0.146447C5.04882 0.341709 5.04882 0.658291 4.85355 0.853553L1.70711 4Z" fill="#322C1C"></path>
                            </svg>
                        </button>
                        <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="w-16 h-16 flex items-center justify-center bg-yellow-500 hover:bg-yellow-400 transition duration-200">
                            <svg style="width: 12px; height: 9px;" width="12" height="9" viewBox="0 0 12 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M10.2929 5H0.5C0.223858 5 0 4.77614 0 4.5C0 4.22386 0.223858 4 0.5 4H10.2929L7.14645 0.853553C6.95118 0.658291 6.95118 0.341709 7.14645 0.146447C7.34171 -0.0488155 7.65829 -0.0488155 7.85355 0.146447L11.8536 4.14645C12.0488 4.34171 12.0488 4.65829 11.8536 4.85355L7.85355 8.85355C7.65829 9.04882 7.34171 9.04882 7.14645 8.85355C6.95118 8.65829 6.95118 8.34171 7.14645 8.14645L10.2929 5Z" fill="#322C1C"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading text-green-500 text-4xl md:text-5xl font-bold mb-5 max-w-xs md:max-w-md">Take care of your performance every day.</h1>
                <p class="text-gray-600 mb-6 max-w-lg">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
                <div class="flex flex-wrap -m-2 mb-20">
                    <div class="p-2 w-full sm:w-auto">
                        <a class="px-6 py-3 block text-center bg-green-500 text-white text-sm font-bold hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Track your performance</a>
                    </div>
                    <div class="p-2 w-full sm:w-auto">
                        <a class="px-6 py-3 block text-center bg-orange-900 text-white text-sm font-bold hover:bg-orange-800 focus:ring focus:ring-orange-700 transition duration-200" href="#">Learn More</a>
                    </div>
                </div>
                <div class="flex flex-wrap -m-4">
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        <img class="h-6 mx-auto" src="cronos-assets/logos/brands/slack-color.svg" alt="">
                    </div>
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        <img class="h-6 mx-auto" src="cronos-assets/logos/brands/dropbox-color.svg" alt="">
                    </div>
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        <img class="h-6 mx-auto" src="cronos-assets/logos/brands/spotify-color.svg" alt="">
                    </div>
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        <img class="h-6 mx-auto" src="cronos-assets/logos/brands/stripe-color.svg" alt="">
                    </div>
                    <div class="w-full sm:w-1/3 lg:w-1/6 p-4">
                        <img class="h-6 mx-auto" src="cronos-assets/logos/brands/netflix-color.svg" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>