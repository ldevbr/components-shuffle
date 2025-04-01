<section class="py-12 md:py-16 lg:py-32 bg-black">
  <div class="container mx-auto px-4">
    <div class="mb-4 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full min-w-max">
          <thead>
            <tr class="text-left">
              <th class="py-5 pl-32 pr-4">
                <span class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500">Product</span>
              </th>
              <th class="py-5 px-16">
                <span class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500">Price</span>
              </th>
              <th class="py-5 px-16">
                <span class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500">Quantity</span>
              </th>
              <th class="py-5 pl-16 pr-24">
                <span class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500">Subtotal</span>
              </th>
            </tr>
          </thead>
          <tbody class="bg-blueGray-900">
            <tr x-data="{ quantity: 1, item: true }" :class="{ 'hidden': !item }"> 
              <td class="border-b border-black">
                <div class="flex h-30 pl-14 pr-4 items-center">
                  <button x-on:click="item = false" class="inline-block mr-14">
                    <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.75 9.25L9.25 1.75M1.75 1.75L9.25 9.25" stroke="#A1A4A8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <div class="flex h-30 items-center">
                    <img class="block w-16 h-16 rounded" src="vendia-assets/images/cart/item-medium-table1.png" alt="">
                    <span class="inline-block ml-6 font-bold text-white">Body Scrub</span>
                  </div>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <span class="inline-block text-sm font-medium text-gray-400">$24.99</span>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <div class="inline-flex px-2 font-bold text-gray-400 border border-blueGray-800">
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
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 pl-16 pr-24 items-center justify-end">
                  <span x-text="'$' + (24.99*quantity).toFixed(2)" class="text-sm font-medium text-white">$24.99</span>
                </div>
              </td>
            </tr>
            <tr x-data="{ quantity: 1, item: true }" :class="{ 'hidden': !item }">
              <td class="border-b border-black">
                <div class="flex h-30 pl-14 pr-4 items-center">
                  <button x-on:click="item = false" class="inline-block mr-14">
                    <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.75 9.25L9.25 1.75M1.75 1.75L9.25 9.25" stroke="#A1A4A8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <div class="flex h-30 items-center">
                    <img class="block w-16 h-16 rounded" src="vendia-assets/images/cart/item-medium-table3.png" alt="">
                    <span class="inline-block ml-6 font-bold text-white">BHA Liquid Exfoliant</span>
                  </div>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <span class="inline-block text-sm font-medium text-gray-400">$24.99</span>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <div class="inline-flex px-2 font-bold text-gray-400 border border-blueGray-800">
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
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 pl-16 pr-24 items-center justify-end">
                  <span x-text="'$' + (24.99*quantity).toFixed(2)" class="text-sm font-medium text-white">$24.99</span>
                </div>
              </td>
            </tr>
            <tr x-data="{ quantity: 1, item: true }" :class="{ 'hidden': !item }">
              <td class="border-b border-black">
                <div class="flex h-30 pl-14 pr-4 items-center">
                  <button x-on:click="item = false" class="inline-block mr-14">
                    <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M1.75 9.25L9.25 1.75M1.75 1.75L9.25 9.25" stroke="#A1A4A8" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                  </button>
                  <div class="flex h-30 items-center">
                    <img class="block w-16 h-16 rounded" src="vendia-assets/images/cart/item-medium-table2.png" alt="">
                    <span class="inline-block ml-6 font-bold text-white">Long Scrub Brush</span>
                  </div>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <span class="inline-block text-sm font-medium text-gray-400">$24.99</span>
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 px-16 items-center">
                  <div class="inline-flex px-2 font-bold text-gray-400 border border-blueGray-800">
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
                </div>
              </td>
              <td class="border-b border-black">
                <div class="flex h-30 pl-16 pr-24 items-center justify-end">
                  <span x-text="'$' + (24.99*quantity).toFixed(2)" class="text-sm font-medium text-white">$24.99</span>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 px-4">
        <div class="flex max-w-sm h-12 items-center border border-blueGray-800">
          <input class="h-12 pl-4 py-4 text-sm font-medium bg-transparent text-gray-400 outline-none" type="text" placeholder="Coupon Code">
          <div class="ml-auto flex-shrink-0">
            <button class="relative group inline-block h-12 w-full px-4 py-3 text-sm text-center font-bold text-black transition duration-200 overflow-hidden">
              <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
              <span class="relative">Apply Coupon</span>
            </button>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 px-4 text-right order-first md:order-last mb-5 md:mb-0"><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Update Cart</a></div>
    </div>
  </div>
</section>