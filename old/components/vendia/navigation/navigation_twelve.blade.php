<section x-data="{ dropdown: false, mobileNavOpen: false }">
  <nav class="relative px-6 lg:px-16 py-9 bg-gray-800">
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
        <li class="relative" x-on:mouseover="dropdown = true" x-on:mouseleave="dropdown = false">
          <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">
            <span class="mr-3">Product</span>
            <span :class="{'rotate-180': !dropdown, 'rotate-0': dropdown }" class="block transform rotate-180">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.6667 6L6.00001 1.33333L1.33334 6" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
          </a>
          <div :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-full left-0 pt-8 min-w-max z-50">
            <div class="pl-6 pt-6 pb-8 pr-10 bg-gray-900">
              <a class="group flex mb-8" href="#">
                <div class="mr-4">
                  <div class="flex w-12 h-12 items-center justify-center bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 rounded-full">
                    <svg width="20" height="18" viewBox="0 0 20 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M5 5H15M5 9H9M10 17L6 13H3C1.89543 13 1 12.1046 1 11V3C1 1.89543 1.89543 1 3 1H17C18.1046 1 19 1.89543 19 3V11C19 12.1046 18.1046 13 17 13H14L10 17Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <span class="block font-bold text-white">Category Text</span>
                  <span class="text-gray-400">A simple short description goes in here</span>
                </div>
              </a>
              <a class="group flex mb-8" href="#">
                <div class="mr-4">
                  <div class="flex w-12 h-12 items-center justify-center bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 rounded-full">
                    <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10 8V1L1 12H8L8 19L17 8L10 8Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <span class="block font-bold text-white">Delivery Tracking</span>
                  <span class="text-gray-400">A simple short description goes in here</span>
                </div>
              </a>
              <a class="group flex" href="#">
                <div class="mr-4">
                  <div class="flex w-12 h-12 items-center justify-center bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 rounded-full">
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M5 5H5.01M5 1H10C10.5119 0.999985 11.0237 1.19525 11.4142 1.58579L18.4143 8.58579C19.1953 9.36684 19.1953 10.6332 18.4143 11.4142L11.4142 18.4142C10.6332 19.1953 9.36683 19.1953 8.58579 18.4142L1.58579 11.4142C1.19526 11.0237 1 10.5118 1 10V5C1 2.79086 2.79086 1 5 1Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </div>
                </div>
                <div>
                  <span class="block font-bold text-white">Coupons</span>
                  <span class="text-gray-400">A simple short description goes in here</span>
                </div>
              </a>
            </div>
          </div>
        </li>
        <li><a class="inline-block text-gray-50 hover:text-yellow-500 font-medium" href="#">Overview</a></li>
        <li><a class="inline-block text-gray-50 hover:text-yellow-500 font-medium" href="#">Contact</a></li>
      </ul>
      <div class="hidden lg:inline-flex items-center ml-auto">
        <a class="inline-block mr-8 text-white hover:text-yellow-500" href="#">
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.5 16.5L11.5 11.5M13.1667 7.33333C13.1667 10.555 10.555 13.1667 7.33333 13.1667C4.11167 13.1667 1.5 10.555 1.5 7.33333C1.5 4.11167 4.11167 1.5 7.33333 1.5C10.555 1.5 13.1667 4.11167 13.1667 7.33333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
        <a class="mr-8 group inline-flex items-center" href="#">
          <span class="text-white group-hover:text-yellow-500">
            <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11.3334 8.16667V4.83333C11.3334 2.99238 9.84099 1.5 8.00004 1.5C6.15909 1.5 4.66671 2.99238 4.66671 4.83333V8.16667M2.16671 6.5H13.8334L14.6667 16.5H1.33337L2.16671 6.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="-ml-2 flex items-center justify-center h-6 w-6 border-2 border-blueGray-800 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 rounded-full">
            <span class="text-xs font-bold text-black">3</span>
          </span>
        </a>
        <a class="inline-flex items-center font-medium text-white hover:text-yellow-500" href="#">
          <svg width="14" height="15" viewBox="0 0 14 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 6C8.65685 6 10 4.65685 10 3C10 1.34315 8.65685 0 7 0C5.34315 0 4 1.34315 4 3C4 4.65685 5.34315 6 7 6Z" fill="currentColor"></path>
            <path d="M0 15C0 11.134 3.13401 8 7 8C10.866 8 14 11.134 14 15H0Z" fill="currentColor"></path>
          </svg>
          <span class="mx-3">My Account</span>
          <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10.6667 1L6.00004 5.66667L1.33337 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
      </div>
    </div>
  </nav>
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