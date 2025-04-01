<section x-data="{ cart: true }" :class="{ 'hidden': !cart }" class="relative z-50">
  <div class="fixed top-0 right-0 max-w-lg w-full h-full">
    <div class="py-7 px-6 h-full bg-blueGray-900 overflow-auto">
      <div class="flex flex-col h-full">
        <div class="flex w-full mb-5 items-center justify-between">
          <h6 class="font-bold text-xl text-white mb-0">Your Cart</h6>
          <button x-on:click="cart = false" class="inline-block text-gray-400 hover:text-gray-200">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M1 11L11 1M1 1L11 11" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="mb-auto pb-10">
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex -mx-2 pt-4 pb-5 border-t border-blueGray-800">
            <div class="w-1/5 px-2">
              <img class="block h-18 w-full" src="vendia-assets/images/cart-popup/image-product-cart2.png" alt="">
            </div>
            <div class="w-4/5 px-2">
              <div class="flex mb-2 items-center justify-between">
                <h6 class="font-bold text-sm text-white">Body Scrub</h6>
                <span class="block text-sm font-bold text-white">$24.99</span>
              </div>
              <div class="flex items-end justify-between">
                <div class="inline-flex mt-4 px-2 font-bold text-gray-400 border border-blueGray-800" x-data="{ quantity: 1 }">
                  <button class="inline-block p-1" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="inline-block p-1" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <a x-on:click.prevent="item = false" class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-400 hover:from-yellow-300 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex -mx-2 pt-4 pb-5 border-t border-blueGray-800">
            <div class="w-1/5 px-2">
              <img class="block h-18 w-full" src="vendia-assets/images/cart-popup/image-product-cart1.png" alt="">
            </div>
            <div class="w-4/5 px-2">
              <div class="flex mb-2 items-center justify-between">
                <h6 class="font-bold text-sm text-white">BHA Liquid Exfoliant</h6>
                <span class="block text-sm font-bold text-white">$50.00</span>
              </div>
              <div class="flex items-end justify-between">
                <div class="inline-flex mt-4 px-2 font-bold text-gray-400 border border-blueGray-800" x-data="{ quantity: 1 }">
                  <button class="inline-block p-1" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="inline-block p-1" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <a x-on:click.prevent="item = false" class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-400 hover:from-yellow-300 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex -mx-2 pt-4 pb-5 border-t border-blueGray-800">
            <div class="w-1/5 px-2">
              <img class="block h-18 w-full" src="vendia-assets/images/cart-popup/image-product-cart3.png" alt="">
            </div>
            <div class="w-4/5 px-2">
              <div class="flex mb-2 items-center justify-between">
                <h6 class="font-bold text-sm text-white">Long Scrub Brush</h6>
                <span class="block text-sm font-bold text-white">$29.99</span>
              </div>
              <div class="flex items-end justify-between">
                <div class="inline-flex mt-4 px-2 font-bold text-gray-400 border border-blueGray-800" x-data="{ quantity: 1 }">
                  <button class="inline-block p-1" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="inline-block p-1" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <a x-on:click.prevent="item = false" class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-400 hover:from-yellow-300 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden': !item }" class="flex -mx-2 pt-4 pb-5 border-t border-blueGray-800">
            <div class="w-1/5 px-2">
              <img class="block h-18 w-full" src="vendia-assets/images/cart-popup/image-product-cart3.png" alt="">
            </div>
            <div class="w-4/5 px-2">
              <div class="flex mb-2 items-center justify-between">
                <h6 class="font-bold text-sm text-white">Retinol Anti Aging Serum</h6>
                <span class="block text-sm font-bold text-white">$50.00</span>
              </div>
              <div class="flex items-end justify-between">
                <div class="inline-flex mt-4 px-2 font-bold text-gray-400 border border-blueGray-800" x-data="{ quantity: 1 }">
                  <button class="inline-block p-1" x-on:click="quantity > 1 ? quantity-- : quantity">
                    <svg width="8" height="2" viewBox="0 0 8 2" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M7 1H1" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <input class="w-12 text-sm font-bold text-center bg-transparent outline-none" type="number" placeholder="1" x-model="quantity">
                  <button class="inline-block p-1" x-on:click="quantity++">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 1V4M4 4V7M4 4H7M4 4L1 4" stroke="white" stroke-width="0.8" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                </div>
                <a x-on:click.prevent="item = false" class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 to-gray-400 hover:from-yellow-300 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
              </div>
            </div>
          </div>
        </div>
        <div class="pt-4 border-t border-blueGray-800">
          <div class="flex mb-5 content-center justify-between">
            <span class="text-sm font-medium text-gray-400">Subtotal</span>
            <span class="text-sm font-medium text-white">$154.98</span>
          </div>
          <div class="sm:flex items-center">
            <a class="inline-block w-full mb-3 sm:mb-0 sm:mr-4 px-6 py-3 text-xs text-center font-bold text-white border border-gray-800 hover:bg-gray-800 transition duration-200" href="#">Continue Shopping</a>
            <a class="relative group inline-flex items-center justify-center h-10 w-full px-4 py-3 text-xs text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
              <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
              <span class="relative">Checkout</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>