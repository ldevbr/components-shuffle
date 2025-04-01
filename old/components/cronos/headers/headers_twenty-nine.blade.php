<section x-data="{ mobileNavOpen: false }" class="bg-green-500 lg:mb-32 pb-20 lg:pb-10">
    <div class="container mx-auto px-4">
        <div class="flex items-center justify-between py-5 -px-4">
          <div class="w-auto">
            <div class="flex flex-wrap items-center">
              <div class="w-auto mr-14">
                <a href="#">
                  <img src="cronos-assets/logos/cronos-logo-white.svg" alt="">
                </a>
              </div>
              <ul class="hidden lg:flex items-center">
                <li class="mr-6"><a class="text-sm text-white hover:text-opacity-80" href="#">About</a></li>
                <li class="mr-6"><a class="text-sm text-white hover:text-opacity-80" href="#">Company</a></li>
                <li class="mr-6"><a class="text-sm text-white hover:text-opacity-80" href="#">Services</a></li>
                <li><a class="text-sm text-white hover:text-opacity-80" href="#">Testimonials</a></li>
              </ul>
            </div>
          </div>
          <div class="w-auto">
                <div class="hidden lg:block">
                    <div class="inline-block">
                        <a class="px-6 py-3 text-sm font-bold text-white hover:underline mr-2" href="#">Sign In</a>
                        <a class="px-6 py-3 bg-green-600 text-sm text-green-50 font-bold hover:bg-green-700 focus:ring focus:ring-green-300 transition duration-200" href="#">Sign Up</a>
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
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="max-w-sm">
                    <h1 class="text-white text-4xl lg:text-5xl font-bold mb-6">Take care of your performance every day.</h1>
                    <p class="text-white text-lg mb-6">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
                    <form>
                        <div class="flex">
                            <input class="px-6 py-3 placholder-gray-400 flex-1" type="text" placeholder="mail@example.com">
                            <button class="px-6 py-3 bg-yellow-500 hover:bg-yellow-400 focus:ring focus:ring-yellow-200 text-black text-sm font-bold transition duration-200" type="submit">Start for free</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4 relative">
                <img class="hidden lg:block absolute top-0 left-0 object-cover w-full" style="height: 580px;" src="https://images.unsplash.com/photo-1593062096033-9a26b09da705?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                <img class="lg:hidden w-full object-cover" src="https://images.unsplash.com/photo-1593062096033-9a26b09da705?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
            </div>
        </div>
    </div>
</section>