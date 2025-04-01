<section class="pb-24 bg-radial-dark-green" x-data="{ mobileNavOpen: false }">
  <div class="hidden md:block relative h-16 px-8 bg-teal-900">
    <img class="absolute bottom-0 left-1/2 transform -translate-x-1/2" src="aurora-assets/headers/shadow-bottom-green.png" alt="">
    <div class="relative flex h-full items-center justify-center">
      <span class="text-sm lg:text-base text-white">This announcement bar can be used to inform visitors of something important</span>
      <div class="h-6 w-px mx-4 bg-white opacity-20"></div>
      <a class="inline-flex items-center font-semibold text-yellowGreen-500 hover:text-yellowGreen-800" href="#">
        <span class="mr-2">Read more</span>
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </div>
  <nav class="relative mb-12 md:mb-24">
    <div class="container mx-auto px-4">
      <div class="relative flex h-24 items-center">
        <a class="inline-block" href="#">
          <img class="h-10" src="aurora-assets/logos/aurora-logo-white.svg" alt="">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="lg:hidden flex items-center justify-center h-10 w-10 ml-auto border border-teal-900 bg-teal-200 bg-opacity-30 hover:bg-teal-700 rounded-lg">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 5H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 12H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 19H21" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden lg:flex items-center">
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
        <div class="hidden lg:block ml-auto">
          <a class="inline-flex items-center justify-center h-10 mr-4 px-4 text-center text-sm text-white hover:text-teal-400 font-semibold transition duration-200" href="#">Login</a>
          <a class="group inline-block justify-center p-1 text-center text-sm text-white font-semibold rounded-lg" href="#">
            <div class="inline-flex items-stretch h-10 p-0.5 rounded-lg bg-gradient-to-b from-gray-500 via-gray-700 to-gray-700 hover:to-gray-800">
              <div class="flex items-center px-4 bg-gray-700 group-hover:bg-opacity-40 rounded-md transition duration-300">
                <span>Get Started</span>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </nav>
  <div class="relative">
    <img class="hidden lg:block absolute top-0 right-0 w-full max-w-lg xl:max-w-xl" src="aurora-assets/headers/header-dark-right-half-side.png" alt="">
    <div class="container px-4 mx-auto">
      <div class="max-w-sm sm:max-w-lg xl:max-w-2xl mx-auto lg:mx-0 lg:pt-10 lg:pr-10 pb-12 lg:pb-28">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-6">Your marketing assets at your fingertips</h1>
        <p class="max-w-sm xl:max-w-none text-lg text-white mb-10">Easily store, organize, and access valuable assets from anywhere.</p>
        <div class="flex flex-col xs:flex-row items-center mb-10">
          <a class="group relative flex xs:inline-flex w-full xs:w-auto mb-4 xs:mb-0 xs:mr-8 items-center justify-center h-12 px-5 text-center text-base text-teal-800 font-bold bg-white rounded-lg transition duration-300 focus:outline-none" href="#">
            <div class="absolute top-0 left-0 w-full h-full rounded-lg ring ring-teal-600 animate-pulse group-hover:ring-0 transition duration-300"></div>
            <span>Try Aurora for Free</span>
          </a>
          <a class="group inline-flex items-center font-bold text-white hover:text-teal-400 transition duration-300" href="#">
            <span class="mr-2">Request a Demo</span>
            <span>
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 5L12.5 10L7.5 15" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </a>
        </div>
        <div class="flex flex-col xs:flex-row items-center">
          <span class="block text-sm text-gray-200">30-days free trial</span>
          <span class="inline-block my-4 xs:my-0 mx-auto xs:mx-4">
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
              <g clip-path="url(#clip0_3008_49832)">
                <mask id="mask0_3008_49832" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="12" height="12">
                  <path d="M12 0H0V12H12V0Z" fill="white"></path>
                </mask>
                <g mask="url(#mask0_3008_49832)">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M0 6L4.57763e-07 0H6H12V6C8.6868 6 6.00078 3.3145 6 0.00143555C5.99922 3.3145 3.31322 6 0 6ZM6 12C6 8.68626 8.68632 6 12 6V12H6ZM6 12C6 8.68626 3.31371 6 0 6V12H6Z" fill="#9CABA2"></path>
                </g>
              </g>
            </svg>
          </span>
          <span class="block text-sm text-gray-200">No credit card required</span>
        </div>
      </div>
    </div>
    <img class="lg:hidden block w-full pl-8 ml-auto max-w-3xl" src="aurora-assets/headers/header-dark-right-half-side.png" alt="">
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