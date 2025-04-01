<section class="overflow-hidden" x-data="{ mobileNavOpen: false }">
  <div class="bg-indigo-500">
    <div class="container px-4 mx-auto">
      <div class="flex items-center justify-between py-5">
        <div class="w-auto">
          <div class="flex flex-wrap items-center">
            <div class="w-auto pr-2">
              <a href="#">
                <img src="basko-assets/logos/basko-logo-light.png" alt="">
              </a>
            </div>
          </div>
        </div>
        <div class="w-auto">
          <div class="flex flex-wrap items-center">
            <div class="w-auto hidden lg:block">
              <ul class="flex items-center mr-8">
                <li class="mr-14 font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Features</a></li>
                <li class="mr-14 font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Pricing</a></li>
                <li class="mr-8 font-medium text-white hover:text-gray-200 tracking-tight border-r border-gray-500 pr-8"><a href="#">Automation</a></li>
                <li class="font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Customer Login</a></li>
              </ul>
            </div>
            <div class="w-auto hidden lg:block">
              <div class="inline-block"><a class="inline-block px-5 py-3 text-white hover:text-indigo-500 font-semibold text-center tracking-tight bg-indigo-500 hover:bg-white border rounded-lg focus:ring-4 focus:ring-indigo-300 transition duration-200" href="#">Try 14 Days Free Trial</a></div>
            </div>
            <div class="w-auto lg:hidden">
              <button x-on:click="mobileNavOpen = !mobileNavOpen">
                <svg class="text-indigo-600" width="51" height="51" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                  <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-4/6 sm:max-w-xs z-50">
      <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-80"></div>
      <nav class="relative z-10 px-9 pt-8 bg-black h-full overflow-y-auto">
        <div class="flex flex-wrap justify-between h-full">
          <div class="w-full">
            <div class="flex items-center justify-between -m-2">
              <div class="w-auto p-2">
                <a class="inline-block" href="#">
                  <img src="basko-assets/logos/basko-logo-light.png" alt="">
                </a>
              </div>
              <div class="w-auto p-2">
                <button x-on:click="mobileNavOpen = !mobileNavOpen" class="text-white">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </button>
              </div>
            </div>
          </div>
          <div class="flex flex-col justify-center py-16 w-full">
            <ul>
              <li class="mb-12 font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Features</a></li>
              <li class="mb-12 font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Pricing</a></li>
              <li class="mb-12 font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Automation</a></li>
              <li class="font-medium text-white hover:text-gray-200 tracking-tight"><a href="#">Customer Login</a></li>
            </ul>
          </div>
          <div class="flex flex-col justify-end w-full pb-8"><a class="inline-block px-5 py-3 text-white font-semibold text-center tracking-tight bg-indigo-500 hover:bg-indigo-600 rounded-lg focus:ring-4 focus:ring-indigo-300 transition duration-200" href="#">Try 14 Days Free Trial</a></div>
        </div>
      </nav>
    </div>
  </div>
  <div class="relative pt-9 pb-28 bg-indigo-500 overflow-hidden">
    <div class="container px-4 mx-auto">
      <div class="mb-16 max-w-3xl mx-auto text-center">
        <h1 class="font-heading mb-4 text-6xl md:text-7xl text-white tracking-tighter">Engage your target audience and build brand</h1>
        <p class="mb-8 text-xl text-white max-w-xl mx-auto">Use and reuse tons of responsive sections to create the perfect layout. Sections are ready.</p>
        <div class="flex flex-wrap justify-center -m-1.5 mb-5">
          <div class="w-auto p-1.5">
            <input class="block w-full px-5 py-4 text-white bg-transparent outline-none placeholder-white border border-white rounded-lg focus:ring-4 focus:ring-indigo-300 transition duration-200" type="text" placeholder="Enter your email address">
          </div>
          <div class="w-auto p-1.5"><a class="inline-block px-5 py-4 font-semibold tracking-tight bg-gray-50 hover:bg-gray-200 rounded-lg focus:ring-4 focus:ring-indigo-300 transition duration-200" href="#">Try 14 Days Free Trial</a></div>
        </div>
        <div class="max-w-md mx-auto">
          <p class="text-sm text-gray-300 tracking-tight">This website uses cookies and other tracking tools to provide you with the best experience.</p>
        </div>
      </div>
      <div class="relative z-10 overflow-hidden rounded-xl">
        <div class="bg-black px-3 py-2.5">
          <div class="flex flex-wrap items-center -m-2">
            <div class="w-auto p-2">
              <div class="flex flex-row">
                <div class="w-auto p-1">
                  <div class="w-2 h-2 bg-red-400 border border-red-500 rounded-full"></div>
                </div>
                <div class="w-auto p-1">
                  <div class="w-2 h-2 bg-yellow-400 border border-yellow-500 rounded-full"></div>
                </div>
                <div class="w-auto p-1">
                  <div class="w-2 h-2 bg-green-400 border border-green-500 rounded-full"></div>
                </div>
              </div>
            </div>
            <div class="flex-1 p-2">
              <div class="max-w-xs mx-auto py-0.5 px-4 text-sm text-white text-opacity-50 text-center bg-white bg-opacity-10 tracking-tight rounded">
                <span>basko.co</span>
              </div>
            </div>
          </div>
        </div>
        <div class="p-12 bg-gray-700">
          <div class="flex flex-wrap lg:items-center -m-8">
            <div class="w-full md:w-1/2 p-8">
              <div class="max-w-md">
                <div class="flex flex-wrap -m-4">
                  <div class="w-full p-4">
                    <div class="flex flex-wrap -m-2">
                      <div class="w-auto p-2">
                        <span class="inline-block text-xl text-white font-semibold tracking-tight">1.</span>
                      </div>
                      <div class="flex-1 p-2">
                        <h3 class="mb-3 text-xl text-white font-semibold tracking-tight">Choose the right tool</h3>
                        <p class="text-xl text-gray-500 tracking-tight">Use and re-use tons of responsive sections too a main create the perfect layout.</p>
                      </div>
                    </div>
                  </div>
                  <div class="w-full p-4">
                    <div class="flex flex-wrap -m-2">
                      <div class="w-auto p-2">
                        <span class="inline-block text-xl text-white font-semibold tracking-tight">2.</span>
                      </div>
                      <div class="flex-1 p-2">
                        <h3 class="mb-3 text-xl text-white font-semibold tracking-tight">Set up your account</h3>
                        <p class="text-xl text-gray-500 tracking-tight">Use and re-use tons of responsive sections too a main create the perfect layout.</p>
                      </div>
                    </div>
                  </div>
                  <div class="w-full p-4">
                    <div class="flex flex-wrap -m-2">
                      <div class="w-auto p-2">
                        <span class="inline-block text-xl text-white font-semibold tracking-tight">3.</span>
                      </div>
                      <div class="flex-1 p-2">
                        <h3 class="mb-3 text-xl text-white font-semibold tracking-tight">Start using Basko</h3>
                        <p class="text-xl text-gray-500 tracking-tight">Use and re-use tons of responsive sections too a main create the perfect layout.</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="w-full md:w-1/2 p-8">
              <div class="group relative max-w-max ml-auto">
                <a class="absolute top-1/2 left-1/2 z-20 transform -translate-x-1/2 -translate-y-1/2 flex items-center justify-center w-20 h-20 bg-white hover:bg-gray-200 rounded-full transition duration-200" href="#">
                  <svg width="21" height="23" viewBox="0 0 21 23" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.29871 0.690679C2.36694 -0.459709 0.800781 0.482703 0.800781 2.79393V19.8498C0.800781 22.1633 2.36694 23.1045 4.29871 21.9552L18.6583 13.4058C20.5907 12.255 20.5907 10.3905 18.6583 9.23999L4.29871 0.690679Z" fill="#5E27FF"></path>
                  </svg>
                </a>
                <div class="max-w-max overflow-hidden rounded-xl">
                  <img class="transform group-hover:scale-105 transition duration-500" src="basko-assets/images/headers/video.png" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="absolute bottom-0 left-0 w-full">
      <svg class="w-full" width="100%" height="186" preserveAspectRatio="none" viewBox="0 0 1600 186" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M1608 127.618C969.729 -103.398 167.657 31.1518 0 127.618V186H1608V127.618Z" fill="white"></path>
      </svg>
      <div class="h-80 bg-white"></div>
    </div>
  </div>
</section>