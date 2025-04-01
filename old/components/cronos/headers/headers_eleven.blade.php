<section x-data="{ mobileNavOpen: false }" class="bg-gray-100">
    <div class="pb-60 mb-80 relative bg-green-500">
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between py-5 -px-4 relative">
              <div class="w-auto">
                <div class="flex flex-wrap items-center">
                  <div class="w-auto mr-14">
                    <a href="#">
                      <img src="cronos-assets/logos/cronos-logo-white.svg" alt="">
                    </a>
                  </div>
                </div>
              </div>
              <div class="absolute left-1/2 transform -translate-x-1/2">
                  <div class="flex flex-wrap items-center">
                    <div class="w-auto hidden lg:block">
                      <ul class="flex items-center">
                        <li class="mr-9 text-sm text-green-50 hover:text-green-100"><a href="#">About</a></li>
                        <li class="mr-9 text-sm text-green-50 hover:text-green-100"><a href="#">Company</a></li>
                        <li class="mr-9 text-sm text-green-50 hover:text-green-100"><a href="#">Services</a></li>
                        <li class="text-sm text-green-50 hover:text-green-100"><a href="#">Testimonials</a></li>
                      </ul>
                    </div>
                  </div>
              </div>
              <div class="w-auto">
                <div class="hidden lg:block">
                    <div class="inline-block">
                        <a class="px-6 py-3 bg-green-600 text-sm text-green-50 font-bold hover:bg-green-700 focus:ring focus:ring-green-300 transition duration-200" href="#">Request Demo</a>
                    </div>
                </div>
                <div class="lg:hidden flex items-center">
                    <button x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3.5 7C3.22386 7 3 6.77614 3 6.5C3 6.22386 3.22386 6 3.5 6H20.5C20.7761 6 21 6.22386 21 6.5C21 6.77614 20.7761 7 20.5 7H3.5ZM3.5 12C3.22386 12 3 11.7761 3 11.5C3 11.2239 3.22386 11 3.5 11H20.5C20.7761 11 21 11.2239 21 11.5C21 11.7761 20.7761 12 20.5 12H3.5ZM3 16.5C3 16.7761 3.22386 17 3.5 17H20.5C20.7761 17 21 16.7761 21 16.5C21 16.2239 20.7761 16 20.5 16H3.5C3.22386 16 3 16.2239 3 16.5Z" fill="white"></path>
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
        <div class="container mx-auto p-4 mt-8 pb-12">
            <h1 class="text-center text-white text-5xl lg:text-6xl font-bold max-w-xl lg:max-w-4xl mx-auto mb-6">
                <span>Take care of your</span> 
                <span class="text-yellow-500">performance</span>
                <span>every day.</span>
            </h1>
            <p class="text-center text-white mb-12 max-w-xl mx-auto">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
            <div class="flex flex-wrap justify-center -m-2 mb-20">
                <div class="p-2 w-full sm:w-auto">
                    <a class="px-6 py-3 bg-yellow-500 text-sm block text-center text-yellow-900 font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Track your performance</a>
                </div>
                <div class="p-2 w-full sm:w-auto">
                    <a class="px-6 py-3 bg-green-600 text-sm block text-center text-green-50 font-bold hover:bg-green-700 focus:ring focus:ring-green-300 transition duration-200" href="#">Learn More</a>
                </div>
            </div>
        </div>
        <div class="max-w-4xl mx-auto relative">
            <div class="absolute left-0 right-0 flex">
                <div class="relative w-full">
                    <img class="mt-4 w-full object-cover" style="height: 446px;" src="https://images.unsplash.com/photo-1488190211105-8b0e65b80b4e?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                    <button class="absolute left-1/2 top-1/2 z-10 transform -translate-x-1/2 -translate-y-1/2">
                      <svg width="74" height="74" viewBox="0 0 74 74" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M0.333313 37C0.333313 57.2504 16.7495 73.6667 37 73.6667C57.2504 73.6667 73.6666 57.2504 73.6666 37C73.6666 16.7496 57.2504 0.333328 37 0.333328C16.7495 0.333328 0.333313 16.7496 0.333313 37ZM70 37C70 55.2254 55.2254 70 37 70C18.7746 70 3.99999 55.2254 3.99999 37C3.99999 18.7746 18.7746 4 37 4C55.2254 4 70 18.7746 70 37ZM22.3333 25.3326C22.3333 24.1181 22.6684 22.9272 23.3017 21.891C25.2024 18.7807 29.2646 17.8002 32.3749 19.7009L52.491 31.9941C53.2851 32.4794 53.9524 33.1467 54.4377 33.9408C56.1273 36.7055 55.2557 40.3164 52.491 42.0059L32.3749 54.2991C31.3386 54.9323 30.1477 55.2674 28.9333 55.2674C25.2882 55.2674 22.3333 52.3125 22.3333 48.6674V25.3326ZM26 48.6674V25.3325C26 24.7928 26.1489 24.2635 26.4304 23.803C27.2751 22.4206 29.0806 21.9848 30.4629 22.8296L50.579 35.1228C50.8768 35.3047 51.127 35.555 51.309 35.8528C51.9426 36.8895 51.6158 38.2436 50.579 38.8772L30.4629 51.1704C30.0023 51.4518 29.4731 51.6007 28.9333 51.6007C27.3133 51.6007 26 50.2874 26 48.6674Z" fill="white"></path>
                      </svg>
                    </button>
                </div>
                <div class="absolute hidden lg:block bottom-0 left-0" style="margin-left: -160px;">
                    <img class="block w-full" style="width: 320px;" src="cronos-assets/elements/square-group.svg" alt="">
                </div>
                <div class="mt-4 -mr-40 absolute hidden lg:block top-0 right-0" style="margin-right: -160px;">
                    <img class="block w-full" style="width: 160px;" src="cronos-assets/elements/square-group-small.svg" alt="">
                </div>
            </div>
        </div>
    </div>
</section>