<section class="relative" x-data="{ dropdown: false, mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent">
  <nav class="relative px-6 lg:px-16 py-7 bg-gray-800">
    <div class="flex justify-between items-center">
      <a class="inline-block text-lg font-bold" href="#">
        <img class="h-6" src="vendia-assets/logos/vendia.svg" alt="" width="auto">
      </a>
      <div class="lg:hidden">
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center p-3 text-white hover:text-yellow-500">
          <svg class="block h-4 w-4" stroke="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <title>Mobile menu</title>
            <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
          </svg>
        </button>
      </div>
      <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
        <li><a class="inline-block text-gray-400 hover:text-gray-200 font-medium" href="#">Home</a></li>
        <li x-on:mouseover="dropdown = true"><a class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">Browse</a></li>
        <li><a class="inline-block text-gray-400 hover:text-gray-200 font-medium" href="#">Collection</a></li>
        <li><a class="inline-block text-gray-400 hover:text-gray-200 font-medium" href="#">Contact</a></li>
      </ul>
      <div class="hidden lg:inline-flex items-center">
        <a class="inline-block mr-6 text-white hover:text-yellow-500" href="#">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.5 17.5L12.5 12.5M14.1667 8.33333C14.1667 11.555 11.555 14.1667 8.33333 14.1667C5.11167 14.1667 2.5 11.555 2.5 8.33333C2.5 5.11167 5.11167 2.5 8.33333 2.5C11.555 2.5 14.1667 5.11167 14.1667 8.33333Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </a>
        <a class="relative group inline-flex items-center w-full h-14 px-5 py-3 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
          <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
          <div class="relative flex items-center justify-center">Create Free Account</div>
        </a>
      </div>
    </div>
  </nav>
  <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-0 left-0 right-0 mt-24 pt-12 pb-14 px-6 lg:px-16 bg-gray-800 z-50">
    <div class="flex flex-wrap -mx-4">
      <div class="w-1/4 px-4">
        <div>
          <ul class="list-unstyled mb-0">
            <li class="mb-5"><a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav1.textContent == nav, 'text-gray-400 hover:text-gray-200': $refs.nav1.textContent != nav}" class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">Winter Collection</a></li>
            <li class="mb-5"><a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav2.textContent == nav, 'text-gray-400 hover:text-gray-200': $refs.nav2.textContent != nav}" class="inline-block font-bold text-gray-400" href="#">Summer Collection</a></li>
            <li class="mb-5"><a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav3.textContent == nav, 'text-gray-400 hover:text-gray-200': $refs.nav3.textContent != nav}" class="inline-block font-bold text-gray-400" href="#">Kids Collection</a></li>
            <li><a x-ref="nav4" x-on:click.prevent="nav = $refs.nav4.textContent" :class="{'text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav4.textContent == nav, 'text-gray-400 hover:text-gray-200': $refs.nav4.textContent != nav}" class="inline-block font-bold text-gray-400 " href="#">Women Collection</a></li>
          </ul>
        </div>
      </div>
      <div class="w-3/4 px-4">
        <div class="flex flex-wrap -mb-6 -mx-4">
          <div :class="{ 'hidden': $refs.nav1.textContent != nav }" class="w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small2.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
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
          <div :class="{ 'hidden': $refs.nav1.textContent != nav }" class="w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small1.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
                <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                  <span class="mr-2">See more</span>
                  <span class="animate-moveRight text-blue-500">
                    <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="#F2FF5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div :class="{ 'hidden': $refs.nav1.textContent != nav }" class="w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small3.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
                <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                  <span class="mr-2">See more</span>
                  <span class="animate-moveRight text-blue-500">
                    <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="#F2FF5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div :class="{ 'hidden': $refs.nav2.textContent != nav }" class="hidden w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small3.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
                <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                  <span class="mr-2">See more</span>
                  <span class="animate-moveRight text-blue-500">
                    <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="#F2FF5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div :class="{ 'hidden': $refs.nav3.textContent != nav }" class="hidden w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small2.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
                <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                  <span class="mr-2">See more</span>
                  <span class="animate-moveRight text-blue-500">
                    <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="#F2FF5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div :class="{ 'hidden': $refs.nav4.textContent != nav }" class="hidden w-full xl:w-1/3 px-4 mb-6">
            <div class="flex items-start max-w-xs mx-auto xl:mx-0">
              <img class="block" src="vendia-assets/images/navigation/item-small1.png" alt="">
              <div class="pl-8">
                <p class="font-medium text-white mb-3">Lorem ipsum dolors sit amet consecter</p>
                <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300" href="#">
                  <span class="mr-2">See more</span>
                  <span class="animate-moveRight text-blue-500">
                    <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M8.33333 1.33333L13 6M13 6L8.33333 10.6667M13 6L1 5.99999" stroke="#F2FF5A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Home</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Browse</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Collection</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Contact</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>