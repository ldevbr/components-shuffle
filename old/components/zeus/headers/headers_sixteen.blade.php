<section class="relative pb-8 h-screen overflow-hidden" x-data="{ mobileNavOpen: false }">
  <nav class="flex justify-between items-center py-8 px-4 xl:px-10">
    <a class="text-lg font-semibold" href="#">
      <img class="h-7" src="zeus-assets/logo/logo-zeus-red.svg" alt="" width="auto">
    </a>
    <div class="lg:hidden">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center p-3 hover:bg-gray-50 rounded">
        <svg class="block h-4 w-4" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
          <title>Mobile menu</title>
          <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
        </svg>
      </button>
    </div>
    <ul class="hidden lg:flex lg:ml-auto lg:mr-12 lg:items-center lg:w-auto lg:space-x-12">
      <li><a class="text-sm font-medium" href="#">About</a></li>
      <li><a class="text-sm font-medium" href="#">Company</a></li>
      <li><a class="text-sm font-medium" href="#">Services</a></li>
      <li><a class="text-sm font-medium" href="#">Testimonials</a></li>
    </ul>
    <div class="hidden lg:block"><a class="inline-block py-4 px-8 text-sm leading-normal font-medium bg-red-50 hover:bg-red-100 text-red-500 rounded transition duration-200" href="#">Contact Us</a></div>
  </nav>
  <div class="flex flex-wrap -mx-4">
    <div class="w-full lg:w-1/2 pt-12 pb-6 px-4 flex justify-center">
      <div class="px-4">
        <div class="ml-auto max-w-xl mb-12 lg:mb-14">
          <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
          <h2 class="mt-8 mb-6 lg:mb-12 text-4xl lg:text-5xl font-semibold font-heading">Take care of your performance every day.</h2>
          <p class="text-lg text-gray-500">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
        </div>
        <div class="relative flex flex-wrap">
          <input class="relative mb-2 md:mb-0 w-full md:w-2/3 py-4 pl-4 text-sm border rounded" type="text" placeholder="e.g hello@shuffle.dev">
          <span class="absolute top-0 left-0 ml-4 -mt-2 px-1 inline-block bg-white text-gray-500 text-xs">Email Address</span>
          <button class="w-full md:w-auto py-3 px-6 md:ml-2 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded">Start&nbsp;for&nbsp;free</button>
        </div>
      </div>
    </div>
    <div class="relative w-full lg:w-1/2 px-4">
      <img class="hidden lg:block lg:absolute top-0 left-0 mt-52 ml-10" src="zeus-assets/icons/dots/yellow-dot-right.svg" alt="">
      <img class="hidden lg:block lg:absolute top-0 right-0 w-3/4 rounded-tl-3xl object-cover" src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
    </div>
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