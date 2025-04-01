<section x-data="{ dropdown: false, mobileNavOpen: false }">
  <div class="relative px-6 lg:px-16 bg-black">
    <nav class="relative py-8 bg-black">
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
        <ul class="hidden absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 lg:flex lg:w-auto lg:space-x-12">
          <li x-on:mouseover="dropdown = true">
            <a class="relative inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500" href="#">
              <span>Browse</span>
              <div class="absolute bottom-0 left-0 -mb-11 py-px w-full bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Toys</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Brands</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Stores</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-11 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
        </ul>
        <div class="hidden lg:inline-flex items-center ml-auto">
          <a class="inline-block mr-6 text-white hover:text-yellow-500" href="#">
            <svg width="19" height="19" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.375 17.375L12.125 12.125M13.875 7.75C13.875 11.1327 11.1327 13.875 7.75 13.875C4.36726 13.875 1.625 11.1327 1.625 7.75C1.625 4.36726 4.36726 1.625 7.75 1.625C11.1327 1.625 13.875 4.36726 13.875 7.75Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
          <a class="relative group inline-flex items-center w-full h-12 px-10 py-3 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
            <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
            <div class="relative flex items-center justify-center">Sign Up</div>
          </a>
        </div>
      </div>
    </nav>
    <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-0 left-0 right-0 mt-28 pt-10 pb-10 px-6 lg:px-16 bg-black border-t border-gray-800 z-50">
      <div class="flex flex-wrap -mx-4 -mb-8 justify-center">
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a class="group block" href="#">
            <img class="block w-full h-96 mb-4 object-cover object-top" src="vendia-assets/images/category/shop-pet-items5.png" alt="">
            <h6 class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300">New Arrivals</h6>
            <span class="block text-sm text-gray-400">43 Items</span>
          </a>
        </div>
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a class="group block" href="#">
            <img class="block w-full h-96 mb-4 object-cover object-top" src="vendia-assets/images/category/shop-pet-items3.png" alt="">
            <h6 class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300">Pet Furnitures</h6>
            <span class="block text-sm text-gray-400">11 Items</span>
          </a>
        </div>
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a class="group block" href="#">
            <img class="block w-full h-96 mb-4 object-cover object-top" src="vendia-assets/images/category/shop-pet-items2.png" alt="">
            <h6 class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300">Pet Foods</h6>
            <span class="block text-sm text-gray-400">26 Items</span>
          </a>
        </div>
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a class="group block" href="#">
            <img class="block w-full h-96 mb-4 object-cover object-top" src="vendia-assets/images/category/shop-pet-items1.png" alt="">
            <h6 class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300">Pet Toys</h6>
            <span class="block text-sm text-gray-400">43 Items</span>
          </a>
        </div>
        <div class="w-1/3 xl:w-1/5 px-4 mb-8">
          <a class="group block" href="#">
            <img class="block w-full h-96 mb-4 object-cover object-top" src="vendia-assets/images/category/shop-pet-items4.png" alt="">
            <h6 class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300">Pet Fashion</h6>
            <span class="block text-sm text-gray-400">43 Items</span>
          </a>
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Why Vendia?</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Browse</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Resources</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Brands</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>