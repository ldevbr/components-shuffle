<section class="z-50 fixed inset-0 h-full w-full bg-gray-800 bg-opacity-80 overflow-hidden">
  <div class="absolute z-50 right-0 top-0 bg-white w-full sm:w-1/2 lg:w-1/4 h-full">
    <div class="p-6 border-b border-coolGray-200">
      <h2 class="text-rhino-800 text-lg font-semibold">Cart totals</h2>
    </div>
    <div class="p-6 border-b border-coolGray-200">
      <div class="flex flex-wrap gap-5 mb-6">
        <div class="bg-gray-100 rounded-lg w-24 h-24 flex items-center justify-center">
          <img src="coleos-assets/shopping-cart/product1.png" alt="">
        </div>
        <div class="flex-1">
          <div class="flex flex-col justify-between gap-2">
            <div>
              <h2 class="text-rhino-800">Main Name for Product</h2>
              <p class="text-rhino-300">Lorem ipsum dolor sit amet</p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div class="py-1 px-4 rounded-sm border border-coolGray-200 gap-4 flex items-center bg-white" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <path d="M12.6667 7.49988H3.33341C3.1566 7.49988 2.98703 7.57012 2.86201 7.69514C2.73699 7.82016 2.66675 7.98973 2.66675 8.16654C2.66675 8.34336 2.73699 8.51292 2.86201 8.63795C2.98703 8.76297 3.1566 8.83321 3.33341 8.83321H12.6667C12.8436 8.83321 13.0131 8.76297 13.1382 8.63795C13.2632 8.51292 13.3334 8.34336 13.3334 8.16654C13.3334 7.98973 13.2632 7.82016 13.1382 7.69514C13.0131 7.57012 12.8436 7.49988 12.6667 7.49988Z" fill="currentColor"></path>
                  </svg>
                </button>
                <span x-text="quantity" class="text-coolGray-700 text-sm">1</span>
                <button x-on:click="quantity++" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <path d="M12.6667 7.4998H8.66675V3.4998C8.66675 3.32299 8.59651 3.15342 8.47149 3.02839C8.34646 2.90337 8.17689 2.83313 8.00008 2.83313C7.82327 2.83313 7.6537 2.90337 7.52868 3.02839C7.40365 3.15342 7.33341 3.32299 7.33341 3.4998V7.4998H3.33341C3.1566 7.4998 2.98703 7.57003 2.86201 7.69506C2.73699 7.82008 2.66675 7.98965 2.66675 8.16646C2.66675 8.34327 2.73699 8.51284 2.86201 8.63787C2.98703 8.76289 3.1566 8.83313 3.33341 8.83313H7.33341V12.8331C7.33341 13.0099 7.40365 13.1795 7.52868 13.3045C7.6537 13.4296 7.82327 13.4998 8.00008 13.4998C8.17689 13.4998 8.34646 13.4296 8.47149 13.3045C8.59651 13.1795 8.66675 13.0099 8.66675 12.8331V8.83313H12.6667C12.8436 8.83313 13.0131 8.76289 13.1382 8.63787C13.2632 8.51284 13.3334 8.34327 13.3334 8.16646C13.3334 7.98965 13.2632 7.82008 13.1382 7.69506C13.0131 7.57003 12.8436 7.4998 12.6667 7.4998Z" fill="currentColor"></path>
                  </svg>
                </button>
              </div>
              <p class="text-rhino-800">$258.00</p>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap gap-5">
        <div class="bg-gray-100 rounded-lg w-24 h-24 flex items-center justify-center">
          <img src="coleos-assets/shopping-cart/product2.png" alt="">
        </div>
        <div class="flex-1">
          <div class="flex flex-col justify-between gap-2">
            <div>
              <h2 class="text-rhino-800">Main Name for Product</h2>
              <p class="text-rhino-300">Lorem ipsum dolor sit amet</p>
            </div>
            <div class="flex flex-wrap items-center justify-between gap-4">
              <div class="py-1 px-4 rounded-sm border border-coolGray-200 gap-4 flex items-center bg-white" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <path d="M12.6667 7.49988H3.33341C3.1566 7.49988 2.98703 7.57012 2.86201 7.69514C2.73699 7.82016 2.66675 7.98973 2.66675 8.16654C2.66675 8.34336 2.73699 8.51292 2.86201 8.63795C2.98703 8.76297 3.1566 8.83321 3.33341 8.83321H12.6667C12.8436 8.83321 13.0131 8.76297 13.1382 8.63795C13.2632 8.51292 13.3334 8.34336 13.3334 8.16654C13.3334 7.98973 13.2632 7.82016 13.1382 7.69514C13.0131 7.57012 12.8436 7.49988 12.6667 7.49988Z" fill="currentColor"></path>
                  </svg>
                </button>
                <span x-text="quantity" class="text-coolGray-700 text-sm">1</span>
                <button x-on:click="quantity++" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                    <path d="M12.6667 7.4998H8.66675V3.4998C8.66675 3.32299 8.59651 3.15342 8.47149 3.02839C8.34646 2.90337 8.17689 2.83313 8.00008 2.83313C7.82327 2.83313 7.6537 2.90337 7.52868 3.02839C7.40365 3.15342 7.33341 3.32299 7.33341 3.4998V7.4998H3.33341C3.1566 7.4998 2.98703 7.57003 2.86201 7.69506C2.73699 7.82008 2.66675 7.98965 2.66675 8.16646C2.66675 8.34327 2.73699 8.51284 2.86201 8.63787C2.98703 8.76289 3.1566 8.83313 3.33341 8.83313H7.33341V12.8331C7.33341 13.0099 7.40365 13.1795 7.52868 13.3045C7.6537 13.4296 7.82327 13.4998 8.00008 13.4998C8.17689 13.4998 8.34646 13.4296 8.47149 13.3045C8.59651 13.1795 8.66675 13.0099 8.66675 12.8331V8.83313H12.6667C12.8436 8.83313 13.0131 8.76289 13.1382 8.63787C13.2632 8.51284 13.3334 8.34327 13.3334 8.16646C13.3334 7.98965 13.2632 7.82008 13.1382 7.69506C13.0131 7.57003 12.8436 7.4998 12.6667 7.4998Z" fill="currentColor"></path>
                  </svg>
                </button>
              </div>
              <p class="text-rhino-800">$258.00</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="p-6">
      <h2 class="text-rhino-800 text-lg font-semibold mb-4">Cart Totals</h2>
      <div class="pb-4 border-b border-coolGray-200">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <p class="text-rhino-300">Subtotal</p>
          <p class="text-rhino-800">$ 357.00</p>
        </div>
      </div>
      <div class="py-4 border-b border-coolGray-200">
        <p class="text-rhino-800 mb-4">Shipping</p>
        <div class="flex flex-wrap items-center justify-between gap-4">
          <p class="text-rhino-300">Flat Rate</p>
          <p class="text-rhino-800">$ 20.00</p>
        </div>
        <p class="text-rhino-300 mb-4">Shipping to United States</p>
        <a class="text-purple-500 hover:text-purple-600 transition duration-200" href="#">Change Shipping Address</a>
      </div>
      <div class="py-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
          <h2 class="text-rhino-800 font-semibold text-lg">Order Total</h2>
          <h2 class="text-rhino-800 font-semibold text-lg">$ 377.00</h2>
        </div>
      </div>
      <a class="bg-purple-500 py-3 px-4 rounded-sm text-white text-center hover:bg-purple-600 transition duration-200 w-full inline-block" href="#">Go to Checkout</a>
    </div>
  </div>
</section>