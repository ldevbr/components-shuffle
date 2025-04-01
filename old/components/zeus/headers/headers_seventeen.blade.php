<section class="relative bg-gray-900 pb-20" x-data="{ mobileNavOpen: false }">
  <img class="hidden lg:block absolute top-0 left-0 mt-40" src="zeus-assets/icons/dots/yellow-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute bottom-0 right-0 mb-52" src="zeus-assets/icons/dots/red-dot-right-shield.svg" alt="">
  <nav class="flex justify-between items-center py-8 px-4 xl:px-10">
    <a class="text-lg font-semibold" href="#">
      <img class="h-7" src="zeus-assets/logo/logo-zeus-white.svg" alt="" width="auto">
    </a>
    <div class="lg:hidden">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center p-3 hover:bg-blue-300 rounded">
        <svg class="text-white block h-4 w-4" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg" fill="currentColor">
          <title>Mobile menu</title>
          <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
        </svg>
      </button>
    </div>
    <ul class="hidden lg:ml-auto lg:mr-12 lg:flex lg:items-center lg:space-x-12">
      <li><a class="text-white hover:text-blue-100 text-sm font-semibold" href="#">About</a></li>
      <li><a class="text-white hover:text-blue-100 text-sm font-semibold" href="#">Company</a></li>
      <li><a class="text-white hover:text-blue-100 text-sm font-semibold" href="#">Services</a></li>
      <li><a class="text-white hover:text-blue-100 text-sm font-semibold" href="#">Testimonials</a></li>
    </ul>
    <div class="hidden lg:block"><a class="inline-block py-3 px-8 text-sm leading-normal font-medium bg-blue-800 hover:bg-blue-700 text-blue-500 text-blue-500 rounded transition duration-200" href="#">Contact Us</a></div>
  </nav>
  <div class="relative container pt-12 px-4 mb-20 mx-auto text-center">
    <span class="text-blue-400 font-semibold">What's new at Shuffle</span>
    <h2 class="mt-8 mb-8 lg:mb-12 text-white text-4xl lg:text-6xl font-semibold font-heading">Take care of your performance every day.</h2>
    <p class="max-w-3xl mx-auto mb-8 lg:mb-12 text-white text-xl opacity-50">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
    <a class="inline-block w-full md:w-auto mb-2 md:mb-0 px-8 py-4 mr-2 text-white text-sm font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200" href="#">Try for free</a><a class="inline-block w-full md:w-auto px-8 py-4 mr-4 text-white text-sm font-medium leading-normal bg-blue-400 hover:bg-blue-500 rounded transition duration-200" href="#">Watch demo</a>
  </div>
  <div :class="{ 'block': mobileNavOpen, 'hidden': !mobileNavOpen }" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-25"></div>
    <nav class="relative flex flex-col py-6 px-6 w-full h-full bg-white border-r overflow-y-auto">
      <div class="flex items-center mb-8">
        <a class="mr-auto text-lg font-semibold leading-none" href="#">
          <img class="h-7" src="zeus-assets/logo/logo-zeus-red.svg" alt="" width="auto">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg class="h-6 w-6 text-gray-500 cursor-pointer hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <div>
        <ul>
          <li class="mb-1"><a class="block p-4 text-sm font-medium text-gray-900 hover:bg-gray-50 rounded" href="#">About</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-medium text-gray-900 hover:bg-gray-50 rounded" href="#">Company</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-medium text-gray-900 hover:bg-gray-50 rounded" href="#">Services</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-medium text-gray-900 hover:bg-gray-50 rounded" href="#">Testimonials</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block py-3 text-center text-sm leading-normal rounded bg-red-50 hover:bg-red-200 text-red-500 font-semibold transition duration-200" href="#">Contact Us</a></div>
        <p class="mt-6 mb-4 text-sm text-center text-gray-500">
          <span>© 2021 All rights reserved.</span>
        </p>
      </div>
    </nav>
  </div>
</section>