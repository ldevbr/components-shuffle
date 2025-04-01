<section x-data="{ mobileNavOpen: false }">
  <nav class="bg-gray-900">
    <div class="container mx-auto px-4">
      <div class="relative flex h-24 items-center">
        <a class="inline-block mr-auto" href="#">
          <img class="h-10" src="aurora-assets/logos/aurora-logo-white.svg" alt="">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="lg:hidden flex items-center justify-center h-10 w-10 ml-auto border border-teal-900 bg-teal-200 bg-opacity-30 hover:bg-teal-700 rounded-lg">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 5H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 12H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 19H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="hidden lg:flex items-center mr-12">
          <a class="inline-block text-white hover:text-teal-400 mr-10" href="#">
            <div class="flex items-center">
              <span class="mr-3">Product</span>
              <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
          </a>
          <a class="inline-block text-white hover:text-teal-400 mr-10" href="#">Features</a><a class="inline-block text-white hover:text-teal-400 mr-10" href="#">Pricing</a><a class="inline-block text-white hover:text-teal-400" href="#">Resources</a>
        </div>
        <div class="hidden lg:block">
          <a class="inline-flex items-center justify-center h-10 mr-4 px-4 text-center text-sm text-white font-semibold border border-gray-800 hover:bg-gray-800 rounded-lg" href="#">Login</a>
          <a class="group inline-block justify-center p-1 text-center text-sm text-white font-semibold rounded-lg" href="#">
            <div class="inline-flex items-stretch h-10 p-0.5 rounded-lg bg-gradient-to-b from-gray-500 via-gray-700 to-gray-700 hover:to-gray-800">
              <div class="flex items-center px-4 bg-gray-700 group-hover:bg-opacity-40 rounded-md transition duration-300">
                <span class="-mb-px">Get Started</span>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </nav>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-md z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-teal-800 opacity-70"></div>
    <nav class="relative flex flex-col py-6 px-10 w-full h-full bg-white overflow-y-auto">
      <div class="flex mb-auto items-center">
        <a class="inline-block mr-auto" href="#">
          <img class="h-10" src="aurora-assets/logos/aurora-logo.svg" alt="">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="py-12 mb-auto">
        <ul class="flex-col">
          <li class="mb-6"><a class="inline-block text-black" href="#">Product</a></li>
          <li class="mb-6"><a class="inline-block text-black" href="#">Features</a></li>
          <li class="mb-6"><a class="inline-block text-black" href="#">Pricing</a></li>
          <li><a class="inline-block text-black" href="#">Resources</a></li>
        </ul>
      </div>
      <div><a class="flex items-center justify-center h-12 mb-4 px-4 text-center text-base text-gray-700 font-semibold border border-gray-200 hover:bg-gray-100 shadow-lg rounded-lg transition duration-200" href="#">Login</a><a class="flex items-center justify-center h-12 px-4 text-center text-base text-white font-semibold bg-gradient-to-b from-cyanGreen-800 to-cyan-800 rounded-lg transition duration-200" href="#">Get Started</a></div>
    </nav>
  </div>
</section>