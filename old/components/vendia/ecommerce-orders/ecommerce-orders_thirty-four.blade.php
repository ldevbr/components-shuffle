<section x-data="{ mobileNavOpen: false, cartOpen: false }">
  <div>
    <nav class="relative py-9 bg-black">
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
            <a class="group inline-flex items-center" href="#" x-on:click.prevent="cartOpen = !cartOpen">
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
    <div class="relative">
      <div :class="{'block': cartOpen, 'hidden': !cartOpen }" class="hidden absolute top-0 right-0 w-full max-w-md z-50">
        <div class="flex flex-col h-full w-full bg-blueGray-900">
          <div class="pt-5 pb-6 px-5 border-b border-blueGray-800">
            <div class="flex items-center justify-between">
              <h6 class="font-bold text-white mb-0">Shopping Cart</h6>
              <button x-on:click="cartOpen = false" class="inline-block text-sm font-medium text-gray-400 hover:text-gray-200">Close</button>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex items-start pt-4 pb-5 px-5 border-b border-blueGray-800">
            <img class="block w-12" src="vendia-assets/images/cart-popup/image-product-cart3.png" alt="">
            <div class="w-full pl-5">
              <div class="flex mb-8 items-start justify-between">
                <span class="block mr-10 font-medium text-white">Self Design Shoulder Bag</span>
                <button x-on:click="item = false" class="inline-block text-gray-400 hover:text-gray-200">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 12L12 4M4 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </button>
              </div>
              <div class="flex align-items-end justify-between" x-data="{ quantity: 1 }">
                <div class="inline-flex font-bold text-gray-400 border border-blueGray-800">
                  <button class="flex h-full items-center py-2 px-2 border-r border-blueGray-800" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="flex h-full items-center py-2 px-2 border-l border-blueGray-800" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <div>
                  <span x-text="quantity + 'x'" class="pr-1 font-medium text-gray-400">1x</span>
                  <span class="font-bold text-white">$78.00</span>
                </div>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex items-start pt-4 pb-5 px-5 border-b border-blueGray-800">
            <img class="block w-12" src="vendia-assets/images/cart-popup/image-product-cart3.png" alt="">
            <div class="w-full pl-5">
              <div class="flex mb-8 items-start justify-between">
                <span class="block mr-10 font-medium text-white">Self Design Shoulder Bag</span>
                <button x-on:click="item = false" class="inline-block text-gray-400 hover:text-gray-200">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 12L12 4M4 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </button>
              </div>
              <div class="flex align-items-end justify-between" x-data="{ quantity: 1 }">
                <div class="inline-flex font-bold text-gray-400 border border-blueGray-800">
                  <button class="flex h-full items-center py-2 px-2 border-r border-blueGray-800" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="flex h-full items-center py-2 px-2 border-l border-blueGray-800" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <div>
                  <span x-text="quantity + 'x'" class="pr-1 font-medium text-gray-400">1x</span>
                  <span class="font-bold text-white">$69.00</span>
                </div>
              </div>
            </div>
          </div>
          <div class="px-5 pt-64 mt-auto mb-4 text-center">
            <div class="bg-gray-700 mb-3">
              <div class="py-1 w-1/2 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-400"></div>
            </div>
            <p class="text-gray-400 font-medium">
              <span>Spend</span>
              <span></span>
              <span class="text-white">$107.00</span>
              <span></span>
              <span>to get</span>
              <span></span>
              <span class="text-white">free shipping</span>
            </p>
          </div>
          <div class="pt-5 pb-6 px-5 border-t border-blueGray-800">
            <div class="mb-5 flex items-center justify-between">
              <span class="text-white font-bold">Subtotal:</span>
              <span class="text-white font-bold">$93.00</span>
            </div>
            <a class="relative group inline-block h-12 w-full mb-1 px-4 py-3 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
              <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
              <span class="relative">Checkout</span>
            </a>
            <a class="block px-6 py-3 text-center font-bold text-white bg-gray-800 hover:bg-gray-700 transition duration-200" href="#">Continue Shopping</a>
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