<section class="relative pb-8 overflow-y-hidden" x-data="{ mobileNavOpen: false }">
  <img class="hidden lg:block absolute top-0 left-0 w-2/5 h-screen object-cover" src="mockup-assets/images/gray-500-vertical.png" alt="">
  <div class="relative container px-4 mx-auto">
    <nav class="flex justify-between items-center py-8">
      <a class="hidden lg:inline-block text-gray-600 text-2xl leading-none" href="#">
        <img class="h-8" src="mockup-assets/logos/shuffle-ux-light.svg" alt="" width="auto">
      </a>
      <a class="lg:hidden text-gray-600 text-2xl leading-none" href="#">
        <img class="h-8" src="mockup-assets/logos/shuffle-ux.svg" alt="" width="auto">
      </a>
      <div class="lg:hidden ml-auto">
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="block text-gray-500 hover:text-gray-600 focus:outline-none">
          <svg class="h-4 w-4" fill="currentColor " viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <title>Mobile menu</title>
            <path d="M0 3h20v2H0V3zm0 6h20v2H0V9zm0 6h20v2H0v-2z"></path>
          </svg>
        </button>
      </div>
      <div class="hidden lg:flex w-auto lg:w-3/5 lg:pl-16 ml-auto">
        <ul class="flex items-center space-x-12">
          <li><a class="text-sm text-gray-500 hover:text-gray-700" href="#">About</a></li>
          <li><a class="text-sm text-gray-500 hover:text-gray-700" href="#">Company</a></li>
          <li><a class="text-sm text-gray-500 hover:text-gray-700" href="#">Services</a></li>
          <li><a class="text-sm text-gray-500 hover:text-gray-700" href="#">Testimonials</a></li>
        </ul>
        <button class="inline-block ml-auto text-gray-500 hover:text-gray-700">
          <svg class="w-6 h-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"></path>
          </svg>
        </button>
      </div>
    </nav>
    <div class="w-full lg:w-3/5 lg:pl-16 ml-auto">
      <div class="mb-20">
        <div class="mt-10 lg:mt-20 lg:max-w-md">
          <h2 class="mb-8 text-4xl lg:text-5xl font-bold font-heading">Take care of your performance every day.</h2>
          <p class="mb-6 text-lg text-gray-500 leading-loose">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
        </div>
        <div class="flex flex-wrap"><a class="inline-block px-6 py-2 mr-4 text-sm text-white font-bold leading-loose bg-gray-500 hover:bg-gray-600 rounded transition duration-200" href="#">Track your performance</a><a class="inline-block px-6 py-2 text-sm text-gray-500 hover:text-gray-600 font-bold leading-loose border border-gray-100 hover:border-gray-200 rounded" href="#">Learn More</a></div>
      </div>
      <div class="flex flex-wrap items-center justify-center -mx-2">
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          <img class="inline-block h-5" src="mockup-assets/logos/slack.png" alt="">
        </div>
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          <img class="inline-block h-5" src="mockup-assets/logos/dropbox.png" alt="">
        </div>
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          <img class="inline-block h-5" src="mockup-assets/logos/spotify.png" alt="">
        </div>
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          <img class="inline-block h-5" src="mockup-assets/logos/stripe.png" alt="">
        </div>
        <div class="w-1/2 md:w-1/3 lg:w-1/5 px-2 mb-12 text-center lg:text-left">
          <img class="inline-block h-5" src="mockup-assets/logos/netflix.png" alt="">
        </div>
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-25"></div>
    <nav class="relative flex flex-col py-6 px-6 w-full h-full bg-white border-r overflow-y-auto">
      <div class="flex items-center mb-8">
        <a class="mr-auto text-2xl font-semibold leading-none" href="#">
          <img class="h-8" src="mockup-assets/logos/shuffle-ux.svg" alt="" width="auto">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg class="h-6 w-6 text-gray-400 cursor-pointer hover:text-gray-500" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>
      <div>
        <ul>
          <li class="mb-1"><a class="block p-4 text-sm font-semibold text-gray-900 hover:bg-gray-50 rounded" href="#">About</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-semibold text-gray-900 hover:bg-gray-50 rounded" href="#">Company</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-semibold text-gray-900 hover:bg-gray-50 rounded" href="#">Services</a></li>
          <li class="mb-1"><a class="block p-4 text-sm font-semibold text-gray-900 hover:bg-gray-50 rounded" href="#">Testimonials</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <p class="mt-6 mb-4 text-sm text-center text-gray-400">
          <span>© 2021 All rights reserved.</span>
        </p>
      </div>
    </nav>
  </div>
</section>