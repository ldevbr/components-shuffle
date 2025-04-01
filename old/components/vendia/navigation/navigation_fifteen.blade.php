<section x-data="{ dropdown: false, mobileNavOpen: false }">
  <div class="relative px-6 lg:px-16 bg-gray-800">
    <nav class="relative py-6">
      <div class="flex items-center">
        <a class="inline-block mr-40 text-lg font-bold" href="#">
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
        <ul class="hidden lg:flex lg:w-auto lg:space-x-12">
          <li x-on:mouseover="dropdown = true">
            <a class="relative inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300" href="#">
              <span>Browse</span>
              <div class="absolute bottom-0 left-0 -mb-9 py-px w-full bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Toys</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-9 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Brands</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-9 py-px w-full bg-yellow-500"></div>
            </a>
          </li>
          <li>
            <a class="relative group inline-block text-white hover:text-yellow-500 font-medium" href="#">
              <span>Stores</span>
              <div class="hidden group-hover:block absolute bottom-0 left-0 -mb-9 py-px w-full bg-yellow-500"></div>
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
      <div x-on:mouseleave="dropdown = false" :class="{'block': dropdown, 'hidden': !dropdown }" class="hidden absolute top-0 left-0 mt-24 w-full z-50">
        <div class="pt-10 px-24 pb-12 bg-black">
          <div class="flex flex-wrap -mx-4">
            <div class="w-1/4 px-4">
              <div>
                <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 mb-8">Featured</span>
                <ul class="list-unstyled mb-0">
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Sleep</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Swimwear</a></li>
                  <li><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Underwear</a></li>
                </ul>
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 mb-8">Categories</span>
                <ul class="list-unstyled mb-0">
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Basic Tees</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Artwork Tees</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Bottoms</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Underwear</a></li>
                  <li><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Accessories</a></li>
                </ul>
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 mb-8">Collection</span>
                <ul class="list-unstyled mb-0">
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Everything</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Care</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">New Arrivals</a></li>
                  <li><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Sale</a></li>
                </ul>
              </div>
            </div>
            <div class="w-1/4 px-4">
              <div>
                <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-300 mb-8">Brands</span>
                <ul class="list-unstyled mb-0">
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Full Nelson</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">My Way</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Re-Arranged</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Jacket &amp; Hoodie</a></li>
                  <li class="mb-4"><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Counterfeit</a></li>
                  <li><a class="inline-block font-medium text-gray-400 hover:text-gray-200" href="#">Significant Other</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </nav>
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