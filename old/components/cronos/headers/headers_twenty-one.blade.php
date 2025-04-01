<section x-data="{ mobileNavOpen: false }" class="relative bg-no-repeat bg-cover" style="background-image: url('https://images.unsplash.com/photo-1529260830199-42c24126f198?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1055&amp;q=80');">
    <div class="absolute inset-0 opacity-80 bg-black"></div>
    <div class="relative z-10">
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
                        <li class="mr-9 text-sm text-white hover:text-opacity-80"><a href="#">About</a></li>
                        <li class="mr-9 text-sm text-white hover:text-opacity-80"><a href="#">Company</a></li>
                        <li class="mr-9 text-sm text-white hover:text-opacity-80"><a href="#">Services</a></li>
                        <li class="text-sm text-white hover:text-opacity-80"><a href="#">Testimonials</a></li>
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
        <div class="container mx-auto mt-12 pb-20">
            <p class="text-gray-100 text-opacity-60 text-sm text-center mb-2">Develop your skills</p>
            <h1 class="text-center text-white text-5xl lg:text-6xl font-bold max-w-sm lg:max-w-lg mx-auto mb-32">
                <span>Take care of your</span> 
                <span class="text-yellow-500">performance</span>
                <span>every day.</span>
            </h1>
            <div class="flex flex-wrap justify-center -m-4">
                <div class="w-full lg:w-1/3 p-4">
                    <div class="flex items-center">
                        <span class="mr-5">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="39.598" y="0.707107" width="55" height="55" transform="rotate(45 39.598 0.707107)" stroke="#FBDC8E"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M30.9313 42.2646H39.4108L36.9512 52.1029C36.7735 52.8139 37.7061 53.2494 38.1371 52.6567L48.8038 37.9901C49.1243 37.5494 48.8095 36.9313 48.2646 36.9313H39.7852L42.2447 27.093C42.4225 26.3821 41.4898 25.9465 41.0588 26.5392L30.3922 41.2058C30.0717 41.6465 30.3865 42.2646 30.9313 42.2646ZM32.2405 40.9313L40.119 30.0983L38.2846 37.4363C38.1794 37.857 38.4976 38.2646 38.9313 38.2646H46.9555L39.0769 49.0976L40.9114 41.7596C41.0166 41.3389 40.6984 40.9313 40.2646 40.9313H32.2405Z" fill="#FBDC8E"></path>
                            </svg>
                        </span>
                        <div>
                            <h5 class="text-white text-2xl font-bold mb-3">Quick review</h5>
                            <p class="text-gray-400">We make sure you get feedback the same day.</p>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/3 p-4">
                    <div class="flex items-center">
                        <span class="mr-5">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="39.598" y="0.707107" width="55" height="55" transform="rotate(45 39.598 0.707107)" stroke="#FBDC8E"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M30.6667 28.6667C30.6667 28.2985 30.3682 28 30 28C28.1591 28 26.6667 29.4924 26.6667 31.3333C26.6667 31.7015 26.9652 32 27.3334 32C27.7015 32 28 31.7015 28 31.3333C28 30.2288 28.8955 29.3333 30 29.3333C30.3682 29.3333 30.6667 29.0349 30.6667 28.6667ZM32.6667 40H43.0572L40.1953 42.8619C39.9349 43.1223 39.9349 43.5444 40.1953 43.8047C40.4556 44.0651 40.8777 44.0651 41.1381 43.8047L45.1381 39.8047C45.3984 39.5444 45.3984 39.1223 45.1381 38.8619L41.1381 34.8619C40.8777 34.6016 40.4556 34.6016 40.1953 34.8619C39.9349 35.1223 39.9349 35.5444 40.1953 35.8047L43.0572 38.6667H32.6667C32.2985 38.6667 32 38.9651 32 39.3333C32 39.7015 32.2985 40 32.6667 40ZM26.6667 35.3333C26.6667 34.9651 26.9652 34.6667 27.3334 34.6667C27.7015 34.6667 28 34.9651 28 35.3333V38C28 38.3682 27.7015 38.6667 27.3334 38.6667C26.9652 38.6667 26.6667 38.3682 26.6667 38V35.3333ZM27.3334 41.3333C26.9652 41.3333 26.6667 41.6318 26.6667 42V44.6667C26.6667 45.0349 26.9652 45.3333 27.3334 45.3333C27.7015 45.3333 28 45.0349 28 44.6667V42C28 41.6318 27.7015 41.3333 27.3334 41.3333ZM26.6667 48.6667C26.6667 48.2985 26.9652 48 27.3334 48C27.7015 48 28 48.2985 28 48.6667C28 49.7712 28.8955 50.6667 30 50.6667C30.3682 50.6667 30.6667 50.9651 30.6667 51.3333C30.6667 51.7015 30.3682 52 30 52C28.1591 52 26.6667 50.5076 26.6667 48.6667ZM36.6667 32C37.0349 32 37.3334 31.7015 37.3334 31.3333C37.3334 30.2288 38.2288 29.3333 39.3334 29.3333H50C51.1046 29.3333 52 30.2288 52 31.3333V48.6667C52 49.7712 51.1046 50.6667 50 50.6667H39.3334C38.2288 50.6667 37.3334 49.7712 37.3334 48.6667C37.3334 48.2985 37.0349 48 36.6667 48C36.2985 48 36 48.2985 36 48.6667C36 50.5076 37.4924 52 39.3334 52H50C51.841 52 53.3334 50.5076 53.3334 48.6667V31.3333C53.3334 29.4924 51.841 28 50 28H39.3334C37.4924 28 36 29.4924 36 31.3333C36 31.7015 36.2985 32 36.6667 32ZM35.3334 50.6667C35.7015 50.6667 36 50.9651 36 51.3333C36 51.7015 35.7015 52 35.3334 52H32.6667C32.2985 52 32 51.7015 32 51.3333C32 50.9651 32.2985 50.6667 32.6667 50.6667H35.3334ZM36 28.6667C36 28.2985 35.7015 28 35.3334 28H32.6667C32.2985 28 32 28.2985 32 28.6667C32 29.0349 32.2985 29.3333 32.6667 29.3333H35.3334C35.7015 29.3333 36 29.0349 36 28.6667Z" fill="#FBDC8E"></path>
                            </svg>
                        </span>
                        <div>
                            <h5 class="text-white text-2xl font-bold mb-3">Easy changes</h5>
                            <p class="text-gray-400">Options settings for customers convenience.</p>
                        </div>
                    </div>
                </div>
                <div class="w-full lg:w-1/3 p-4">
                    <div class="flex items-center">
                        <span class="mr-5">
                            <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="39.598" y="0.707107" width="55" height="55" transform="rotate(45 39.598 0.707107)" stroke="#FBDC8E"></rect>
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M31.3333 28C29.4924 28 28 29.4924 28 31.3333V48.6667C28 50.5076 29.4924 52 31.3333 52H48.6667C50.5076 52 52 50.5076 52 48.6667V32.6667C52 32.4899 51.9298 32.3203 51.8047 32.1953L47.8047 28.1953C47.6797 28.0702 47.5101 28 47.3333 28H31.3333ZM33.3333 50.6667V40.6667C33.3333 40.2985 33.6318 40 34 40H46C46.3682 40 46.6667 40.2985 46.6667 40.6667V50.6667H48.6667C49.7712 50.6667 50.6667 49.7712 50.6667 48.6667V32.9428L47.0572 29.3333H44V34C44 34.3682 43.7015 34.6667 43.3333 34.6667H32.6667C32.2985 34.6667 32 34.3682 32 34V29.3333H31.3333C30.2288 29.3333 29.3333 30.2288 29.3333 31.3333V48.6667C29.3333 49.7712 30.2288 50.6667 31.3333 50.6667H33.3333ZM34.6667 41.3333V50.6667H45.3333V41.3333H34.6667ZM33.3333 29.3333H40V33.3333H33.3333V29.3333ZM41.3333 33.3333H42.6667V29.3333H41.3333V33.3333Z" fill="#FBDC8E"></path>
                            </svg>
                        </span>
                        <div>
                            <h5 class="text-white text-2xl font-bold mb-3">Place storage</h5>
                            <p class="text-gray-400">Store projects in easily accessible catalogs.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>