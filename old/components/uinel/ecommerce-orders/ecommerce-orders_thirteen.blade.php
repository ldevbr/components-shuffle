<section class="relative" x-data="{ open: true }" x-show="open">
  <div class="navbar-backdrop fixed inset-0 bg-blueGray-800 opacity-25"></div>
  <div class="fixed top-0 right-0 bottom-0 w-full md:max-w-xl pt-10 mt-6 mx-6 mb-6 bg-white bg-opacity-95 rounded-3xl z-40">
    <div class="absolute top-0 right-0 mt-8 mr-8">
      <button x-on:click="open = false">
        <svg width="14" height="13" viewBox="0 0 14 13" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="13.495" y1="0.494975" x2="1.49498" y2="12.495" stroke="#326BFF" stroke-width="1.4"></line><line x1="12.505" y1="12.495" x2="0.505026" y2="0.494976" stroke="#326BFF" stroke-width="1.4"></line></svg>
      </button>
    </div>
    <div class="h-full w-full px-8 md:px-24 pb-24 overflow-y-auto">
      <span class="inline-block mb-16 text-darkBlueGray-300 font-medium">3 products</span>
      <div class="relative flex flex-wrap items-center -mx-4 mb-8 pb-8 border-b border-gray-200 border-opacity-40">
        <button class="absolute top-0 right-0 text-gray-200 hover:text-gray-300">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect><line x1="20.495" y1="8.49497" x2="8.49498" y2="20.495" stroke="currentColor" stroke-width="1.4"></line><line x1="19.505" y1="20.495" x2="7.50503" y2="8.49498" stroke="currentColor" stroke-width="1.4"></line></svg>
        </button>
        <div class="relative w-full md:w-auto px-4 mb-6 md:mb-10 lg:mb-0">
          <a href="#">
            <img class="w-24" src="uinel-assets/images/ecommerce-product-info/phone01.png" alt="">
          </a>
        </div>
        <div class="w-full md:w-auto px-4 mb-6 lg:mb-0">
          <a class="block mb-4 text-xl font-heading font-medium hover:underline" href="#">Apple iPhone 12 Pro (128GB)</a>
          <div class="flex flex-wrap mb-6">
            <p class="mr-4 text-sm font-medium">
              <span class="font-heading">Color:</span>
              <span class="ml-2 text-gray-400">Silver</span>
            </p>
            <p class="text-sm font-medium">
              <span>Memory storage:</span>
              <span class="ml-2 text-gray-400">1</span>
            </p>
          </div>
          <span class="flex items-center text-xl font-heading font-medium text-blue-500">
            <span class="mr-2 text-sm">$</span>
            <span>544.90</span>
          </span>
        </div>
      </div>
      <div class="relative flex flex-wrap items-center -mx-4 mb-8 pb-8 border-b border-gray-200 border-opacity-40">
        <div class="relative w-full md:w-auto px-4 md:pr-10 mb-6 md:mb-10 lg:mb-0">
          <a href="#">
            <img class="w-24" src="uinel-assets/images/ecommerce-product-info/headphones.png" alt="">
          </a>
          <button class="md:hidden absolute top-0 right-0 text-gray-300 hover:text-gray-400">
            <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect><line x1="20.495" y1="8.49497" x2="8.49498" y2="20.495" stroke="currentColor" stroke-width="1.4"></line><line x1="19.505" y1="20.495" x2="7.50503" y2="8.49498" stroke="currentColor" stroke-width="1.4"></line></svg>
          </button>
        </div>
        <div class="w-full md:w-auto px-4 mb-6 md:pr-10 lg:mb-0">
          <a class="block mb-4 text-xl font-heading font-medium hover:underline" href="#">Headphones SONY 1l X-O</a>
          <div class="flex flex-wrap mb-6">
            <p class="mr-4 text-sm font-medium">
              <span class="font-heading">Color:</span>
              <span class="ml-2 text-gray-400">Grey</span>
            </p>
          </div>
          <span class="flex items-center text-xl font-heading font-medium text-blue-500">
            <span class="mr-2 text-sm">$</span>
            <span>44.90</span>
          </span>
        </div>
        <button class="absolute top-0 right-0 text-gray-200 hover:text-gray-300">
          <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="0.5" y="0.5" width="27" height="27" rx="13.5" stroke="currentColor"></rect><line x1="20.495" y1="8.49497" x2="8.49498" y2="20.495" stroke="currentColor" stroke-width="1.4"></line><line x1="19.505" y1="20.495" x2="7.50503" y2="8.49498" stroke="currentColor" stroke-width="1.4"></line></svg>
        </button>
      </div>
      <div class="text-right"><a class="inline-block py-4 px-10 text-lg text-white font-heading font-medium tracking-tighter text-center bg-blue-500 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 hover:bg-blue-600 rounded-xl" href="#">Checkout</a></div>
    </div>
  </div>
</section>