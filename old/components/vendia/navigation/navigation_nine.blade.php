<section x-data="{ dropdown: false, mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent">
  <div class="relative px-6 lg:px-16 bg-gray-900">
    <nav class="relative py-8 bg-gray-900 z-10">
      <div class="flex items-center">
        <a class="inline-block text-lg font-bold" href="#">
          <img class="h-6" src="vendia-assets/logos/vendia.svg" alt="" width="auto">
        </a>
        <div class="lg:hidden ml-auto">
          <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center p-3 text-white hover:text-yellow-500">
            <svg class="block h-4 w-4" stroke="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <title>Mobile menu</title>
              <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
            </svg>
          </button>
        </div>
        <ul class="hidden lg:flex ml-16 lg:w-auto lg:space-x-12">
          <li x-on:mouseover="dropdown = true">
            <a class="relative inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">
              <span>Women</span>
              <div class="absolute bottom-0 left-0 -mb-11 py-px w-full bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Men</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Company</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Stores</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <a class="inline-block mr-6 text-white hover:text-yellow-500" href="#">
            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
          <a class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
            <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
            <div class="relative flex items-center justify-center">Sign Up</div>
          </a>
        </div>
      </div>
    </nav>
    <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-0 left-0 right-0 mt-20 pt-10 pb-10 px-6 lg:px-16 bg-gray-900 z-50">
      <div class="pt-10 border-t border-gray-800">
        <div class="flex flex-wrap -mx-4 justify-between">
          <div class="w-2/5 px-4">
            <div class="flex flex-wrap -mx-4">
              <div class="w-1/3 px-4">
                <div>
                  <span class="block font-medium text-gray-400 mb-8">New Arrivals</span>
                  <ul>
                    <li class="mb-4"><a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav1.textContent == nav, 'text-white hover:text-yellow-500': $refs.nav1.textContent != nav}" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">Limited</a></li>
                    <li class="mb-4"><a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav2.textContent == nav, 'text-white hover:text-yellow-500': $refs.nav2.textContent != nav}" class="inline-block font-bold text-white" href="#">Sale Cloths</a></li>
                    <li><a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav3.textContent == nav, 'text-white hover:text-yellow-500': $refs.nav3.textContent != nav}" class="inline-block font-bold text-white" href="#">Gift Cards</a></li>
                  </ul>
                </div>
              </div>
              <div class="w-1/3 px-4">
                <div>
                  <span class="block font-medium text-gray-400 mb-8">Clothing</span>
                  <ul>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Pants</a></li>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Hoodie</a></li>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Knitwear &amp; Scarve</a></li>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Jacket &amp; Hoodie</a></li>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">T-Shirts</a></li>
                    <li><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Outwear &amp; Sweater</a></li>
                  </ul>
                </div>
              </div>
              <div class="w-1/3 px-4">
                <div>
                  <span class="block font-medium text-gray-400 mb-8">Accesories</span>
                  <ul>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Bags</a></li>
                    <li class="mb-4"><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Scarves</a></li>
                    <li><a class="inline-block font-bold text-white hover:text-yellow-500" href="#">Jewellery</a></li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
          <div class="w-3/5 xl:w-auto px-4">
            <div class="flex flex-wrap -mx-4">
              <div :class="{ 'hidden': $refs.nav1.textContent != nav }" class="w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Lorem ipsum dolor sit amet cectetur adipiscing a consecteur.</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
              <div :class="{ 'hidden': $refs.nav1.textContent != nav }" class="w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Morbi ac ipsum vel lorem egestas consectetur. Pellentesque at turpis a magna rhoncus tristique.</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
              <div :class="{ 'hidden': $refs.nav2.textContent != nav }" class="hidden w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Lorem ipsum dolor sit amet cectetur adipiscing a consecteur.</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
              <div :class="{ 'hidden': $refs.nav2.textContent != nav }" class="hidden w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Sed ut mi eu tortor ultrices volutpat. Donec consectetur auctor neque, ut congue sapien accumsan a.</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
              <div :class="{ 'hidden': $refs.nav3.textContent != nav }" class="hidden w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Duis dignissim quam neque, a vulputate nunc varius quis. Cras ac justo tempus, bibendum</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
              <div :class="{ 'hidden': $refs.nav3.textContent != nav }" class="hidden w-1/2 px-4">
                <div class="block max-w-xs">
                  <img class="img-fluid block w-full mb-6" src="vendia-assets/images/navigation/product-sales1.png" alt="">
                  <p class="text-gray-400 mb-3">Etiam dignissim lorem placerat erat aliquam ultricies.</p>
                  <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                    <span class="mr-2">See more</span>
                    <span class="animate-moveRight text-blue-500">
                      <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-25"></div>
    <nav class="relative flex flex-col py-6 px-6 w-full h-full bg-white border-r overflow-y-auto">
      <div class="flex items-center mb-8">
        <a class="mr-auto text-2xl font-medium leading-none" href="#">
          <img class="h-6" src="vendia-assets/logos/vendia-dark.svg" alt="" width="auto">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg class="h-6 w-6 text-gray-500 cursor-pointer hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <div>
        <ul>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Why Vendia?</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Browse</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Resources</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Brands</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>