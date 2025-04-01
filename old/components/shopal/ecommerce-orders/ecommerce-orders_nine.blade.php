<section class="relative">
  <div class="fixed overflow-y-auto z-50 top-0 left-0 w-full h-full bg-gray-900 bg-opacity-80">
    <div class="relative ml-auto h-full w-full max-w-lg bg-white">
      <div class="p-6 border-b-2 border-black">
        <h3 class="text-2xl font-bold">Cart</h3>
      </div>
      <div class="p-6 mb-6 border-b-2 border-black">
        <div class="flex mb-6 justify-between items-center">
          <div class="flex-grow flex flex-wrap -mx-2">
            <div class="w-full xs:w-auto px-2 mb-2 xs:mb-0">
              <img class="w-24 h-full max-h-24 border-2 border-black rounded-md shadow" src="shopal-assets/products/product-square1.png" alt="">
            </div>
            <div class="w-full xs:w-auto px-2">
              <h4 class="text-base font-bold">Product title</h4>
              <span class="block text-xs font-bold mb-2">Small description</span>
              <div class="flex h-12 w-24 px-2 items-center justify-between bg-white border-2 border-black rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="flex w-3.5 h-3.5 px-px items-center justify-center bg-black hover:bg-indigo-500 rounded transition duration-100">
                  <div class="h-px mx-px w-full bg-white"></div>
                </button>
                <input x-model="quantity" class="w-10 text-center text-sm font-bold placeholder-black text-black outline-none" type="number">
                <button x-on:click="quantity++" class="relative flex w-3.5 h-3.5 px-px py-px items-center justify-center bg-black hover:bg-indigo-500 rounded transition duration-100">
                  <div class="relative h-full w-full py-px">
                    <div class="absolute top-1/2 left-0 h-px w-full bg-white"></div>
                    <div class="inline-block max-w-max mx-auto h-full bg-white">
                      <div class="inline-block px-px"></div>
                    </div>
                  </div>
                </button>
              </div>
            </div>
          </div>
          <div class="w-auto">
            <span class="text-xl font-bold">$66.00</span>
          </div>
        </div>
        <div class="flex justify-between items-center">
          <div class="flex-grow flex flex-wrap -mx-2">
            <div class="w-full xs:w-auto px-2 mb-2 xs:mb-0">
              <img class="w-24 h-full max-h-24 border-2 border-black rounded-md shadow" src="shopal-assets/products/product-square1.png" alt="">
            </div>
            <div class="w-full xs:w-auto px-2">
              <h4 class="text-base font-bold">Product title</h4>
              <span class="block text-xs font-bold mb-2">Small description</span>
              <div class="flex h-12 w-24 px-2 items-center justify-between bg-white border-2 border-black rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="flex w-3.5 h-3.5 px-px items-center justify-center bg-black hover:bg-indigo-500 rounded transition duration-100">
                  <div class="h-px mx-px w-full bg-white"></div>
                </button>
                <input x-model="quantity" class="w-10 text-center text-sm font-bold placeholder-black text-black outline-none" type="number">
                <button x-on:click="quantity++" class="relative flex w-3.5 h-3.5 px-px py-px items-center justify-center bg-black hover:bg-indigo-500 rounded transition duration-100">
                  <div class="relative h-full w-full py-px">
                    <div class="absolute top-1/2 left-0 h-px w-full bg-white"></div>
                    <div class="inline-block max-w-max mx-auto h-full bg-white">
                      <div class="inline-block px-px"></div>
                    </div>
                  </div>
                </button>
              </div>
            </div>
          </div>
          <div class="w-auto">
            <span class="text-xl font-bold">$66.00</span>
          </div>
        </div>
      </div>
      <div class="px-6 mb-6">
        <div class="pb-6 mb-6 border-b-2 border-black">
          <h3 class="text-xl font-bold mb-6">Cart totals</h3>
          <div class="flex mb-6 pb-6 items-center justify-between border-b-2 border-black">
            <span class="text-sm font-bold">Subtotal</span>
            <span class="text-sm font-black">$ 132.00</span>
          </div>
          <div class="mb-3">
            <span class="text-sm font-bold">Shipping</span>
          </div>
          <div class="flex mb-3 items-center justify-between">
            <span class="text-sm font-bold">Flat Rate</span>
            <span class="text-sm font-black">$ 132.00</span>
          </div>
          <div class="mb-3">
            <span class="text-sm font-bold">Shipping to United States</span>
          </div>
          <div>
            <span class="text-sm font-bold">Change Shipping Address</span>
          </div>
        </div>
        <div class="flex mb-6 items-center justify-between">
          <span class="text-lg font-bold">Order Total</span>
          <span class="text-lg font-black text-green-600">$ 152.00</span>
        </div>
        <a class="group relative inline-block h-12 w-full bg-blueGray-900 rounded-md" href="#">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center bg-green-600 border-2 border-black rounded-md transition duration-300">
              <span class="text-base font-black text-black">Go to Checkout</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>