<section class="bg-blueGray-800" x-data="{ mobileNavOpen: false }">
  <nav class="relative px-6 py-6 bg-black">
    <div class="flex items-center">
      <ul class="hidden lg:flex lg:w-auto lg:space-x-12">
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">House</a></li>
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Office</a></li>
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Brand</a></li>
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Stores</a></li>
      </ul>
      <a class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 inline-block text-lg font-bold" href="#">
        <img class="h-5" src="vendia-assets/logos/vendia.svg" alt="" width="auto">
      </a>
      <div class="lg:hidden">
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center p-3 text-white hover:text-yellow-500">
          <svg class="block h-4 w-4" stroke="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <title>Mobile menu</title>
            <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
          </svg>
        </button>
      </div>
      <div class="hidden lg:flex items-center ml-auto">
        <a class="inline-block mr-8 font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Help</a>
        <a class="group inline-flex items-center text-sm font-bold" href="#">
          <span class="text-gray-400 group-hover:text-blue-500">
            <svg width="16" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11.3333 8.16667V4.83333C11.3333 2.99238 9.84087 1.5 7.99992 1.5C6.15897 1.5 4.66659 2.99238 4.66659 4.83333V8.16667M2.16659 6.5H13.8333L14.6666 16.5H1.33325L2.16659 6.5Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="ml-2 text-white">3</span>
        </a>
      </div>
    </div>
  </nav>
  <div class="relative">
    <img class="hidden lg:block absolute top-0 left-0 h-full w-full max-w-md 2xl:max-w-3xl object-cover" src="vendia-assets/images/header/furniture-header.png" alt="">
    <img class="block lg:hidden mb-24 w-full object-cover" src="vendia-assets/images/header/furniture-header.png" alt="" style="max-height: 400px;">
    <div class="container mx-auto px-4 lg:pt-60 pb-32 relative">
      <div class="max-w-6xl ml-auto">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full md:w-1/3 mb-16 md:mb-0 -mt-64 lg:-mt-0 p-0">
            <img class="block w-full mx-auto max-w-xs" src="vendia-assets/images/header/table-item-header.png" alt="">
          </div>
          <div class="w-full md:w-2/3 px-4">
            <div class="max-w-md sm:max-w-lg xl:max-w-2xl mx-auto md:pl-10">
              <h1 class="font-heading text-5xl sm:text-6xl xl:text-8xl font-bold text-white mb-6">Decorate with minimal interiors</h1>
              <p class="max-w-lg text-2xl font-light text-white mb-16">Lorem ipsum dolor sit amet, consectetur adipiscing a elit. Nullam to dictum aliquet accumsan porta lectus ridiculus in these mattis.</p>
              <a class="relative group inline-block h-14 px-8 py-4 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
                <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
                <div class="relative flex items-center justify-center">
                  <span class="mr-3">Explore Collections</span>
                  <svg width="11" height="12" viewBox="0 0 11 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M2.95669 1.7573L9.55635 1.7573M9.55635 1.7573L9.55635 8.35696M9.55635 1.7573L1.07107 10.2426" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </a>
            </div>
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">House</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Office</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Brand</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Stores</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>