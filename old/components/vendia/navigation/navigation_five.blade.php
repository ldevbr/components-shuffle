<section x-data="{ dropdown: false, mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent">
  <div class="relative px-6 lg:px-16 bg-blueGray-900">
    <nav class="relative py-7 bg-blueGray-900">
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
          <li x-on:mouseover="dropdown = true">
            <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">
              <span class="mr-3">Products</span>
              <span :class="{'rotate-180': !dropdown, 'rotate-0': dropdown }" class="block transform rotate-180">
                  <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M0.760632 5.43635C1.11188 5.78782 1.68138 5.78782 2.03263 5.43635L4.99438 2.47274L7.95614 5.43635C8.30739 5.78782 8.87688 5.78782 9.22813 5.43635C9.57938 5.08488 9.57938 4.51503 9.22813 4.16355L5.63038 0.563555C5.27913 0.212083 4.70964 0.212083 4.35838 0.563555L0.760632 4.16355C0.409379 4.51503 0.409379 5.08488 0.760632 5.43635Z" fill="#F2FF5A"></path>
                  </svg>
              </span>
            </a>
          </li>
          <li><a class="inline-block text-gray-50 hover:text-yellow-500 font-medium" href="#">Blog</a></li>
          <li><a class="inline-block text-gray-50 hover:text-yellow-500 font-medium" href="#">Pricing</a></li>
          <li><a class="inline-block text-gray-50 hover:text-yellow-500 font-medium" href="#">Download</a></li>
        </ul>
        <div class="hidden lg:block"><a class="inline-block px-5 py-3 text-center font-bold text-white border-2 border-gray-800 hover:bg-gray-800 transition duration-200" href="#">Sign up-it’s free</a></div>
      </div>
    </nav>
    <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-0 left-0 right-0 mt-24 pb-14 px-6 lg:px-16 bg-blueGray-900 z-50">
      <div class="flex flex-wrap -mx-4 pt-10 border-t border-gray-800">
        <div class="w-2/6 px-4">
          <div>
            <span class="block font-medium text-gray-400 mb-8">New Arrivals</span>
            <ul>
              <li class="mb-4"><a x-ref="nav1" x-on:click.prevent="nav = $refs.nav1.textContent" :class="{'font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav1.textContent == nav, 'text-white': $refs.nav1.textContent != nav}" class="inline-block hover:text-yellow-500 font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">Limited</a></li>
              <li class="mb-4"><a x-ref="nav2" x-on:click.prevent="nav = $refs.nav2.textContent" :class="{'font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav2.textContent == nav, 'text-white': $refs.nav2.textContent != nav}" class="inline-block font-medium text-white hover:text-yellow-500" href="#">Sale Cloths</a></li>
              <li class="mb-4"><a x-ref="nav3" x-on:click.prevent="nav = $refs.nav3.textContent" :class="{'font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav3.textContent == nav, 'text-white': $refs.nav3.textContent != nav}" class="inline-block font-medium text-white hover:text-yellow-500" href="#">Gift Cards</a></li>
              <li><a x-ref="nav4" x-on:click.prevent="nav = $refs.nav4.textContent" :class="{'font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500': $refs.nav4.textContent == nav, 'text-white': $refs.nav4.textContent != nav}" class="inline-block font-medium text-white hover:text-yellow-500" href="#">Winter</a></li>
            </ul>
          </div>
        </div>
        <div class="w-4/6 px-4">
          <div class="flex flex-wrap -mb-6 -mx-4">
            <div x-show="$refs.nav1.textContent == nav || $refs.nav2.textContent == nav" class="lg:w-1/2 2xl:w-1/4 px-4 mb-6">
              <a class="block" href="#">
                <img class="block w-full mb-5" src="vendia-assets/images/navigation/navigation-category1.png" alt="">
                <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300">Lights</span>
              </a>
            </div>
            <div x-show="$refs.nav1.textContent == nav || $refs.nav2.textContent == nav" class="lg:w-1/2 2xl:w-1/4 px-4 mb-6">
              <a class="block" href="#">
                <img class="block w-full mb-5" src="vendia-assets/images/navigation/navigation-category2.png" alt="">
                <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300">Chair &amp; Seatings</span>
              </a>
            </div>
            <div :class="{ 'hidden': $refs.nav2.textContent == nav }" class="hidden lg:w-1/2 2xl:w-1/4 px-4 mb-6">
              <a class="block" href="#">
                <img class="block w-full mb-5" src="vendia-assets/images/navigation/navigation-category3.png" alt="">
                <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300">Sofa</span>
              </a>
            </div>
            <div :class="{ 'hidden': $refs.nav2.textContent == nav }" class="hidden lg:w-1/2 2xl:w-1/4 px-4 mb-6">
              <a class="block" href="#">
                <img class="block w-full mb-5" src="vendia-assets/images/navigation/navigation-category4.png" alt="">
                <span class="font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-300">Wall Texture</span>
              </a>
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Products</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Blog</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Pricing</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Download</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>