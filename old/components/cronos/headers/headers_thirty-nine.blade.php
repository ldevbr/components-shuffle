<section x-data="{ mobileNavOpen: false }" class="bg-no-repeat bg-center bg-cover bg-green-500" style="background-image: url('cronos-assets/elements/squares-background.svg');">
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
                    <a class="px-6 py-3 text-sm font-bold text-white hover:underline mr-2" href="#">Sign In</a>
                    <a class="px-6 py-3 bg-yellow-500 text-sm text-yellow-900 font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Sign Up</a>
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
    <div class="container mx-auto px-4 mt-12 pb-20">
        <p class="text-green-50 text-opacity-60 text-sm text-center mb-2">Develop your skills</p>
        <h1 class="text-center text-white text-5xl lg:text-6xl font-bold max-w-sm lg:max-w-lg mx-auto mb-12">
            <span>Take care of your</span> 
            <span class="text-yellow-500">performance</span>
            <span>every day.</span>
        </h1>
        <div class="flex justify-center flex-wrap gap-4 mb-20">
            <a class="px-6 py-3 w-full sm:w-auto text-center bg-yellow-500 text-sm text-yellow-900 font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Get Started Free</a>
            <a class="px-6 py-3 w-full sm:w-auto text-center bg-white text-sm text-green-500 font-bold focus:ring focus:ring-gray-200 transition duration-200" href="#">Request Demo</a>
        </div>
        <div class="flex justify-center">
            <a class="text-center inline-block" href="#">
                <div class="inline-block">
                    <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 64 64" fill="none">
                        <path fill-rule="evenodd" clip-rule="evenodd" d="M5.33325 32C5.33325 46.7276 17.2723 58.6667 31.9999 58.6667C46.7275 58.6667 58.6666 46.7276 58.6666 32C58.6666 17.2724 46.7275 5.33331 31.9999 5.33331C17.2723 5.33331 5.33325 17.2724 5.33325 32ZM55.9999 32C55.9999 45.2548 45.2548 56 31.9999 56C18.7451 56 7.99992 45.2548 7.99992 32C7.99992 18.7451 18.7451 7.99998 31.9999 7.99998C45.2548 7.99998 55.9999 18.7451 55.9999 32ZM21.3333 23.5146C21.3333 22.6314 21.5769 21.7653 22.0375 21.0116C23.4198 18.7496 26.3742 18.0365 28.6362 19.4188L43.2661 28.3593C43.8437 28.7123 44.329 29.1976 44.6819 29.7751C45.9107 31.7858 45.2768 34.4119 43.2661 35.6406L28.6362 44.5811C27.8826 45.0417 27.0165 45.2854 26.1333 45.2854C23.4823 45.2854 21.3333 43.1363 21.3333 40.4854V23.5146ZM23.9999 40.4854V23.5146C23.9999 23.122 24.1082 22.7371 24.3129 22.4021C24.9273 21.3968 26.2403 21.0799 27.2457 21.6942L41.8756 30.6347C42.0922 30.7671 42.2741 30.9491 42.4065 31.1657C42.8673 31.9197 42.6296 32.9044 41.8756 33.3652L27.2457 42.3057C26.9107 42.5104 26.5258 42.6187 26.1333 42.6187C24.955 42.6187 23.9999 41.6636 23.9999 40.4854Z" fill="white"></path>
                    </svg>
                </div>
                <p class="text-lg text-white">Watch Demo</p>
            </a>
        </div>
    </div>
</section>