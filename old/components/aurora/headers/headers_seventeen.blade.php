<section class="relative pb-12 md:pb-64 overflow-hidden" x-data="{ mobileNavOpen: false }">
  <img class="absolute top-0 right-0" src="aurora-assets/headers/header-3-light-top-right.png" alt="">
  <nav class="relative mb-16 bg-white">
    <div class="container mx-auto px-4">
      <div class="relative flex h-24 items-center">
        <a class="inline-block mr-12" href="#">
          <img class="h-10" src="aurora-assets/logos/aurora-logo.svg" alt="">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="lg:hidden flex items-center justify-center h-10 w-10 ml-auto bg-gradient-to-b from-cyanGreen-800 to-cyan-800 rounded-lg">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 5H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 12H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 19H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="hidden lg:flex items-center">
          <a class="inline-block hover:text-yellowGreen-700 mr-10" href="#">
            <div class="flex items-center">
              <span class="mr-3">Product</span>
              <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1 1L5 5L9 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </div>
          </a>
          <a class="inline-block hover:text-yellowGreen-700 mr-10" href="#">Features</a><a class="inline-block hover:text-yellowGreen-700 mr-10" href="#">Pricing</a><a class="inline-block hover:text-yellowGreen-700" href="#">Resources</a>
        </div>
        <div class="hidden lg:block ml-auto"><a class="inline-flex items-center justify-center h-10 mr-4 px-4 text-center text-sm text-gray-700 hover:text-yellowGreen-700 font-semibold transition duration-200" href="#">Login</a><a class="inline-flex items-center justify-center h-10 px-4 text-center text-sm text-gray-700 hover:text-yellowGreen-700 font-semibold bg-white border border-gray-200 hover:border-yellowGreen-600 shadow-sm hover:shadow-none rounded-lg transition duration-200" href="#">Get Started</a></div>
      </div>
    </div>
  </nav>
  <div class="relative container px-4 mx-auto">
    <div class="max-w-sm sm:max-w-lg lg:max-w-2xl lg:pt-10 lg:pr-10 mx-auto lg:mx-0">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-semibold mb-6">
        <span>Your marketing assets,</span>
        <span class="text-teal-500">at your fingertips.</span>
      </h1>
      <p class="text-lg text-gray-500 mb-10">Easily store, organize, and access valuable assets from anywhere.</p>
      <div class="xs:flex items-center max-w-md mb-6">
        <input class="w-full h-12 mb-3 xs:mb-0 xs:mr-3 p-3 text-gray-500 placeholder-gray-500 rounded-lg border border-gray-200 focus:border-green-200 outline-none ring ring-transparent focus:ring-green-300" type="email" placeholder="Your email">
        <button class="xs:flex-shrink-0 group relative flex xs:inline-flex w-full xs:w-auto items-center justify-center px-5 h-12 font-bold text-white bg-gradient-to-br from-cyanGreen-800 to-cyan-800 rounded-lg transition-all duration-300 focus:outline-none" type="submit">
          <div class="absolute top-0 left-0 w-full h-full rounded-lg ring-4 ring-green-300 animate-pulse group-hover:ring-0 transition duration-300"></div>
          <span>Request Access</span>
        </button>
      </div>
      <div class="flex flex-col xs:flex-row items-center">
        <span class="block text-sm text-gray-500">30-days free trial</span>
        <span class="inline-block my-4 xs:my-0 xs:mx-4">
          <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
            <g clip-path="url(#clip0_3008_28964)">
              <mask id="mask0_3008_28964" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="12" height="12">
                <path d="M12 0H0V12H12V0Z" fill="white"></path>
              </mask>
              <g mask="url(#mask0_3008_28964)">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M0 6L4.57763e-07 0H6H12V6C8.6868 6 6.00078 3.3145 6 0.00143555C5.99922 3.3145 3.31322 6 0 6ZM6 12C6 8.68626 8.68632 6 12 6V12H6ZM6 12C6 8.68626 3.31371 6 0 6V12H6Z" fill="#D2DAD5"></path>
              </g>
            </g>
          </svg>
        </span>
        <span class="block text-sm text-gray-500">No credit card required</span>
      </div>
    </div>
    <img class="hidden lg:block absolute top-0 right-0 mr-3 xl:mr-0 max-w-sm xl:max-w-xl w-full" src="aurora-assets/headers/header-right-template.png" alt="">
    <img class="lg:hidden block mt-20 w-full max-w-lg mx-auto" src="aurora-assets/headers/header-right-template.png" alt="">
  </div>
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