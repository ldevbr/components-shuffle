<section x-data="{ mobileNavOpen: false, nav: '' }" x-init="nav = $refs.nav1.textContent" class="pb-12 md:pb-24 lg:pb-32 bg-black">
  <nav class="relative px-6 lg:px-16 py-9">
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
      <ul class="hidden lg:flex lg:w-auto lg:space-x-12 ml-16 mr-auto">
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Women</a></li>
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Men</a></li>
        <li><a class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">Kids</a></li>
        <li class="group relative">
          <a class="inline-flex items-center text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">
            <span class="mr-3">Browse</span>
            <span class="text-white group-hover:text-blue-500">
              <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10.6666 1L5.99998 5.66667L1.33331 1" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
          </a>
          <div class="hidden group-hover:block absolute top-full left-0 w-40 pt-3 pb-6 px-4 bg-black z-10"><a class="block text-sm mb-2 text-white hover:text-yellow-500" href="#">Link 1</a><a class="block text-sm mb-2 text-white hover:text-yellow-500" href="#">Link 2</a><a class="block text-sm text-white hover:text-yellow-500" href="#">Link 3</a></div>
        </li>
      </ul>
      <div class="hidden lg:block">
        <a class="group inline-flex items-center" href="#">
          <span class="text-white group-hover:text-yellow-500">
            <svg width="22" height="24" viewBox="0 0 22 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16 10.75V5.75C16 2.98858 13.7614 0.75 11 0.75C8.23858 0.75 6 2.98858 6 5.75V10.75M2.25 8.25H19.75L21 23.25H1L2.25 8.25Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </span>
          <span class="-ml-2 px-2 border-2 border-black bg-yellow bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 rounded-full">
            <span class="text-sm font-bold">3 in Cart</span>
          </span>
        </a>
      </div>
    </div>
  </nav>
  <div class="container mx-auto px-4 relative">
    <div class="flex flex-wrap -mx-4 pt-20 justify-center items-center relative">
      <div class="xl:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="relative xl:-ml-40 max-w-md md:max-w-lg lg:max-w-xl mx-auto lg:py-12">
          <h1 class="block font-heading text-6xl sm:text-8xl md:text-10xl font-bold text-white">VIBE OF</h1>
          <h1 class="sm:pl-6 lg:pl-16 font-heading text-6xl sm:text-8xl md:text-10xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 mb-6">SUMMER</h1>
          <div class="sm:ml-12 xl:ml-40">
            <p :class="{ 'hidden': $refs.nav1.textContent != nav }" class="text-2xl font-light text-white mb-6">Lorem ipsum dolor sit amet, consectetur adipiscing a elit. Nullam to dictum aliquet accumsan porta lectus ridiculus in these mattis.</p>
            <p :class="{ 'hidden': $refs.nav2.textContent != nav }" class="hidden text-2xl font-light text-white mb-6">Cras lobortis faucibus ante in dapibus. Morbi et nunc vel leo viverra bibendum vestibulum in arcu. Nullam sem justo, eleifend ut nulla ut.</p>
            <p :class="{ 'hidden': $refs.nav3.textContent != nav }" class="hidden text-2xl font-light text-white mb-6">Vivamus gravida sapien id ante sodales vulputate. Sed cursus, ante in gravida laoreet, risus odio molestie neque, at facilisis dui sem a nunc.</p>
            <a class="group inline-flex items-center text-xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-white via-white to-white hover:from-yellow-500 hover:via-green-300 hover:to-blue-500" href="#">
              <span class="mr-3">Explore Collections</span>
              <span class="animate-bounce">
                <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.95669 0.757299L9.55635 0.757299M9.55635 0.757299L9.55635 7.35696M9.55635 0.757299L1.07107 9.24258" stroke="url(#paint0_linear_2717_1011)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <defs><linearGradient id="paint0_linear_2717_1011" x1="-2.22876" y1="5.94275" x2="12.1078" y2="1.59138" gradientUnits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></linearGradient></defs>
                </svg>
              </span>
            </a>
          </div>
        </div>
      </div>
      <div class="xl:w-1/2 px-4 xl:order-first">
        <div class="block md:flex max-w-2xl lg:max-w-none mx-auto">
          <div class="flex flex-col justify-center mb-6 md:mb-0 md:mr-8 xl:mr-20">
            <button x-ref="nav1" x-on:click="nav = $refs.nav1.textContent" :class="{'from-yellow-500 via-yellow-500 to-yellow-500': $refs.nav1.textContent == nav, 'from-gray-400 via-gray-400 to-gray-400 hover:from-green-500 hover:via-blue-300 hover:to-blue-500': $refs.nav1.textContent != nav }" class="inline-block mb-6 text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-yellow-500 to-yellow-500">01</button>
            <button x-ref="nav2" x-on:click="nav = $refs.nav2.textContent" :class="{'from-yellow-500 via-yellow-500 to-yellow-500': $refs.nav2.textContent == nav, 'from-gray-400 via-gray-400 to-gray-400 hover:from-green-500 hover:via-blue-300 hover:to-blue-500': $refs.nav2.textContent != nav }" class="inline-block mb-6 text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-green-500 hover:via-blue-300 hover:to-blue-500">02</button>
            <button x-ref="nav3" x-on:click="nav = $refs.nav3.textContent" :class="{'from-yellow-500 via-yellow-500 to-yellow-500': $refs.nav3.textContent == nav, 'from-gray-400 via-gray-400 to-gray-400 hover:from-green-500 hover:via-blue-300 hover:to-blue-500': $refs.nav3.textContent != nav }" class="inline-block text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-green-500 hover:via-blue-300 hover:to-blue-500">03</button>
          </div>
          <div>
            <img class="block mx-auto" src="vendia-assets/images/header/woman-side-header.png" alt="">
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
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Women</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Men</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Kids</a></li>
          <li class="mb-1"><a class="block p-4 font-medium text-black hover:bg-gray-50" href="#">Browse</a></li>
        </ul>
      </div>
      <div class="mt-auto">
        <div class="pt-6"><a class="block mb-2 py-3 text-sm text-center border border-gray-200 hover:border-gray-400 font-bold" href="#">Login</a><a class="block py-3 text-sm text-center text-black bg-yellow-500 hover:bg-yellow-600 font-bold transition duration-200" href="#">Sign In</a></div>
      </div>
    </nav>
  </div>
</section>