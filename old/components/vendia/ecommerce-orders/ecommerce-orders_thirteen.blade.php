<section x-data="{ dropdown: false, mobileNavOpen: false }">
  <nav class="relative px-6 lg:px-16 py-9 bg-black">
    <div class="container px-4 mx-auto">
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
        <ul class="hidden lg:flex lg:w-auto lg:space-x-12 ml-16 mr-auto">
          <li><a class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Women</a></li>
          <li><a class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Men</a></li>
          <li><a class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Kids</a></li>
          <li class="group relative">
            <a class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">
              <span class="mr-3">Browse</span>
              <span class="text-white group-hover:text-blue-500">
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.6666 1L5.99998 5.66667L1.33331 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
            </a>
            <div class="hidden group-hover:block absolute top-full left-0 w-40 pt-3 pb-6 px-4 bg-black z-10"><a class="block text-sm mb-2 text-white hover:text-yellow-500" href="#">Link 1</a><a class="block text-sm mb-2 text-white hover:text-yellow-500" href="#">Link 2</a><a class="block text-sm text-white hover:text-yellow-500" href="#">Link 3</a></div>
          </li>
        </ul>
        <div class="hidden lg:block">
          <a class="group inline-flex items-center" href="#" x-on:mouseover="dropdown = true">
            <span class="text-white group-hover:text-yellow-500">
              <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16 10.75V5.75C16 2.98858 13.7614 0.75 11 0.75C8.23858 0.75 6 2.98858 6 5.75V10.75M2.25 8.25H19.75L21 23.25H1L2.25 8.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <span class="-ml-2 px-2 border-2 border-black bg-yellow bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 rounded-full">
              <span class="text-sm font-bold">3 in Cart</span>
            </span>
          </a>
        </div>
      </div>
    </div>
  </nav>
  <div class="relative container mx-auto px-4">
    <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute z-50 top-full right-0 min-w-max p-8 bg-blueGray-900">
      <div class="flex -mx-2 pb-8 border-b border-blueGray-800 items-center">
        <div class="w-1/4 px-2">
          <img class="block h-16 w-full" src="vendia-assets/images/cart-popup/image-product-cart1.png" alt="">
        </div>
        <div class="w-3/4 px-2">
          <div class="pr-14">
            <h6 class="font-bold text-white mb-1">Throwback Hip Bag</h6>
            <span class="text-sm text-gray-400">1 x $49.00</span>
          </div>
        </div>
      </div>
      <div class="flex py-8 border-b border-blueGray-800 items-center">
        <div class="w-1/4 px-2">
          <img class="block h-16 w-full" src="vendia-assets/images/cart-popup/image-product-cart3.png" alt="">
        </div>
        <div class="w-3/4 px-2">
          <div class="pr-14">
            <h6 class="font-bold text-white mb-1">Medium Stuff Satchel</h6>
            <span class="text-sm text-gray-400">1 x $49.00</span>
          </div>
        </div>
      </div>
      <div class="flex pt-8 items-center">
        <div class="w-1/4 px-2">
          <img class="block h-16 w-full" src="vendia-assets/images/cart-popup/image-product-cart2.png" alt="">
        </div>
        <div class="w-3/4 px-2">
          <div class="pr-14">
            <h6 class="font-bold text-white mb-1">Zip Tote Basket</h6>
            <span class="text-sm text-gray-400">1 x $49.00</span>
          </div>
        </div>
      </div>
      <div class="mt-8 text-center">
        <a class="relative group inline-flex items-center justify-center h-11 w-full mb-5 px-4 py-3 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
          <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
          <span class="relative">Checkout</span>
        </a>
        <a class="inline-block text-sm font-bold text-gray-400 hover:text-gray-200" href="#">Continue Shopping</a>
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Women</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Men</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Kids</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Browse</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>