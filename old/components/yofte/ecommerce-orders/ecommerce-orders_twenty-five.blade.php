<section class="relative" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="navbar-backdrop fixed inset-0 bg-gray-800 opacity-25"></div>
  <div class="z-50 fixed top-0 right-0 bottom-0 w-full max-w-2xl p-10 overflow-y-scroll bg-white">
    <div class="flex mb-10 justify-between">
      <h3 class="text-3xl font-bold font-heading">Your Cart</h3>
      <button x-on:click="open=false">
        <svg width="17" height="17" viewBox="0 0 17 17" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12.0234" y="3.53906" width="2" height="12" transform="rotate(45 12.0234 3.53906)" fill="#161616"></rect><rect x="13.4297" y="12.0254" width="2" height="12" transform="rotate(135 13.4297 12.0254)" fill="#161616"></rect></svg>
      </button>
    </div>
    <div class="mb-10">
      <div class="flex mb-6 flex-wrap -mx-4 items-center justify-between">
        <div class="w-full sm:w-4/5 px-4 mb-8 lg:mb-0">
          <div class="flex flex-wrap w-full">
            <div class="w-full lg:w-1/5 mb-4 lg:mb-0">
              <div class="flex items-center justify-center h-32 mb-4 lg:mb-0 bg-gray-100">
                <img class="h-full object-contain" src="yofte-assets/images/waterbottle.png" alt="">
              </div>
            </div>
            <div class="w-full lg:w-4/5 lg:pl-10">
              <h3 class="text-xl font-bold font-heading">BRILE water filter carafe</h3>
              <p class="mb-4 text-gray-500">Maecenas 0.7 commodo sit</p>
              <div class="inline-flex items-center px-4 font-semibold font-heading text-gray-500 border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="py-2 hover:text-gray-700">
                  <svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></g></svg>
                </button>
                <input class="w-12 m-0 px-2 py-4 text-center md:text-right border-0 focus:ring-transparent focus:outline-none rounded-md" type="number" x-model="quantity" placeholder="1">
                <button x-on:click="quantity++" class="py-2 hover:text-gray-700">
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></g></svg>
                </button>
            </div>
            </div>
          </div>
        </div>
        <div class="w-full sm:w-1/5 px-4">
          <p class="text-right text-lg font-bold font-heading text-blue-300">$29.89</p>
        </div>
      </div>
      <div class="flex mb-6 flex-wrap -mx-4 items-center justify-between">
        <div class="w-full sm:w-4/5 px-4 mb-8 lg:mb-0">
          <div class="flex flex-wrap w-full">
            <div class="w-full lg:w-1/5 mb-4 lg:mb-0">
              <div class="flex items-center justify-center h-32 mb-4 lg:mb-0 bg-gray-100">
                <img class="h-full object-contain" src="yofte-assets/images/basketball.png" alt="">
              </div>
            </div>
            <div class="w-full lg:w-4/5 lg:pl-10">
              <h3 class="text-xl font-bold font-heading">Nike basketball ball</h3>
              <p class="mb-4 text-gray-500">Lorem ipsum dolor L</p>
              <div class="inline-flex items-center px-4 font-semibold font-heading text-gray-500 border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="py-2 hover:text-gray-700">
                  <svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></g></svg>
                </button>
                <input class="w-12 m-0 px-2 py-4 text-center md:text-right border-0 focus:ring-transparent focus:outline-none rounded-md" type="number" x-model="quantity" placeholder="1">
                <button x-on:click="quantity++" class="py-2 hover:text-gray-700">
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></g></svg>
                </button>
            </div>
            </div>
          </div>
        </div>
        <div class="w-full sm:w-1/5 px-4">
          <p class="text-right text-lg font-bold font-heading text-blue-300">$59.78</p>
        </div>
      </div>
      <div class="flex mb-6 flex-wrap -mx-4 items-center justify-between">
        <div class="w-full sm:w-4/5 px-4 mb-8 lg:mb-0">
          <div class="flex flex-wrap w-full">
            <div class="w-full lg:w-1/5 mb-4 lg:mb-0">
              <div class="flex items-center justify-center h-32 mb-4 lg:mb-0 bg-gray-100">
                <img class="h-full object-contain" src="yofte-assets/images/waterbottle.png" alt="">
              </div>
            </div>
            <div class="w-full lg:w-4/5 lg:pl-10">
              <h3 class="text-xl font-bold font-heading">BRILE water filter carafe</h3>
              <p class="mb-4 text-gray-500">Maecenas 0.7 commodo sit</p>
              <div class="inline-flex items-center px-4 font-semibold font-heading text-gray-500 border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="py-2 hover:text-gray-700">
                  <svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></g></svg>
                </button>
                <input class="w-12 m-0 px-2 py-4 text-center md:text-right border-0 focus:ring-transparent focus:outline-none rounded-md" type="number" x-model="quantity" placeholder="1">
                <button x-on:click="quantity++" class="py-2 hover:text-gray-700">
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></g></svg>
                </button>
            </div>
            </div>
          </div>
        </div>
        <div class="w-full sm:w-1/5 px-4">
          <p class="text-right text-lg font-bold font-heading text-blue-300">$29.89</p>
        </div>
      </div>
    </div>
    <div class="mb-6 py-3 px-10 bg-gray-100 rounded-full">
      <div class="flex justify-between">
        <span class="text-base md:text-xl font-bold font-heading">Order Total</span>
        <span class="font-bold font-heading">$100.67</span>
      </div>
    </div>
    <a class="block py-4 bg-orange-300 hover:bg-orange-400 text-center text-white font-bold font-heading uppercase rounded-md transition duration-200" href="#">Go to Checkout</a>
  </div>
</section>