<section class="relative bg-gray-800 overflow-hidden" x-data="{ mobileNavOpen: false }">
  <div class="absolute inset-0">
    <img class="mx-auto h-full lg:w-1/2 object-cover" src="https://images.pexels.com/photos/6144348/pexels-photo-6144348.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=450&amp;w=940" alt="">
  </div>
  <nav class="relative border-b border-gray-500">
    <div class="flex items-center px-4 lg:px-8">
      <div class="h-full py-8 pr-4 lg:pr-8 border-r border-gray-500">
        <button class="p-2" x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg class="w-10 h-3" width="39" height="13" viewBox="0 0 39 13" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="39" height="2" rx="1" fill="#C4C4C4"></rect><rect x="19" y="11" width="20" height="2" rx="1" fill="#C4C4C4"></rect></svg>
        </button>
      </div>
      <div class="ml-8">
        <a class="text-2xl text-white font-bold" href="#">
          <img class="h-7" src="zospace-assets/logos/zospace-logo.svg" alt="" width="auto">
        </a>
      </div>
      <div class="hidden lg:block ml-auto"><a class="inline-block mr-10 text-white font-bold" href="#">Log In</a><a class="inline-block px-12 py-4 text-white font-bold border border-gray-200 hover:border-white rounded-full" href="#">Sign Up</a></div>
    </div>
  </nav>
  <div class="relative container px-4 pt-24 md:pt-40 pb-32 mx-auto">
    <div class="absolute bottom-0 right-0 mb-12 2xl:mb-32 text-center w-full lg:w-auto"><a class="text-lg text-white font-bold pb-2 border-b border-gray-500" href="#">Campaing summer collection.</a></div>
    <div class="flex flex-wrap items-center -mx-4 mb-12 md:mb-24">
      <div class="w-full lg:w-1/3 px-4 mb-20 lg:mb-0">
        <span class="text-lg lg:text-2xl font-bold text-white">Creating a workspace now</span>
        <h2 class="mt-8 mb-12 lg:mb-16 text-6xl md:text-9xl text-white font-bold font-heading">World changers</h2>
        <a class="inline-block px-12 py-5 text-lg text-white font-bold bg-blue-500 hover:bg-blue-600 rounded-full transition duration-200" href="#">Get started</a>
      </div>
      <div class="hidden lg:block lg:w-2/3 px-4">
        <div class="flex justify-end">
          <button class="inline-flex items-center justify-center w-28 h-28 text-white rounded-full border border-gray-100 hover:border-white">
            <svg class="h-6 w-6" width="19" height="34" viewBox="0 0 19 34" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.35111 33.2228L0.834172 24.7059L1.89879 23.6413L9.13287 30.8753L9.12754 0.751973L10.6287 0.751974L10.634 30.8753L17.3357 24.1736L18.4004 25.2382L10.4157 33.2228C10.1217 33.5168 9.64512 33.5168 9.35111 33.2228Z" fill="currentColor"></path>
            </svg>
          </button>
          <p class="hidden lg:block text-gray-200 transform rotate-90">Scroll for more</p>
        </div>
      </div>
      <div class="hidden lg:block w-full px-4 mt-16">
        <div class="relative max-w-sm mx-auto h-1 bg-black">
          <div class="absolute left-0 top-0 h-full w-1/2 bg-white"></div>
        </div>
      </div>
    </div>
    <div class="max-w-4xl mx-auto -mb-12 flex flex-wrap items-center justify-center">
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        <img class="h-8 mx-auto" src="zospace-assets/logos/amazon-gray.svg" alt="">
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        <img class="h-8 mx-auto" src="zospace-assets/logos/stripe-gray.svg" alt="">
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        <img class="h-8 mx-auto" src="zospace-assets/logos/netflix-gray.svg" alt="">
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        <img class="h-8 mx-auto" src="zospace-assets/logos/slack-gray.svg" alt="">
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12">
        <img class="h-8 mx-auto" src="zospace-assets/logos/dropbox-gray.svg" alt="">
      </div>
    </div>
  </div>
  <div :class="{ 'hidden': !mobileNavOpen, 'block': mobileNavOpen }" class="fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50 hidden">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-80"></div>
    <nav class="relative flex flex-col py-8 h-full w-full bg-white overflow-y-auto">
      <div class="flex items-center mb-16 pr-6">
        <a class="ml-10 mr-auto text-2xl text-gray-800 font-bold" href="#">
          <img class="h-7" src="zospace-assets/logos/zospace-dark-logo.svg" alt="" width="auto">
        </a>
      </div>
      <div>
        <ul>
          <li class="mb-1 px-10"><a class="block pl-8 py-4 text-xl text-gray-800 hover:bg-blueGray-50 rounded-xl" href="#">Product</a></li>
          <li class="mb-1 px-10"><a class="block pl-8 py-4 text-xl text-gray-800 hover:bg-blueGray-50 rounded-xl" href="#">Story</a></li>
          <li class="mb-1 px-10"><a class="block pl-8 py-4 text-xl text-gray-800 hover:bg-blueGray-50 rounded-xl" href="#">Features</a></li>
          <li class="mb-1 px-10"><a class="block pl-8 py-4 text-xl text-gray-800 hover:bg-blueGray-50 rounded-xl" href="#">Contact</a></li>
        </ul>
      </div>
      <div class="mt-auto px-10">
        <div class="pt-6"><a class="block mb-4 py-4 px-12 text-gray-800 text-center font-bold border border-gray-50 hover:border-gray-100 rounded-full" href="#">Sign in</a><a class="block py-4 px-12 text-white text-center font-bold bg-blue-500 hover:bg-blue-600 rounded-full transition duration-200" href="#">Sign up</a></div>
        <p class="mt-6 mb-4 text-lg text-center">
          <span>2021 © Zospace. All rights reserved.</span>
        </p>
      </div>
    </nav>
  </div>
</section>