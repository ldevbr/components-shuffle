<section class="relative overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3, mobileNavOpen: false }">
  <nav class="relative flex items-center justify-between h-20 py-4 px-6 bg-white">
    <a class="inline-block" href="#">
      <img src="coleos-assets/logos/logo-coleos-2.svg" alt="">
    </a>
    <div class="hidden lg:block absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2"><a class="inline-block mr-10 font-base font-medium text-rhino-700 hover:text-rhino-400" href="#">Categories</a><a class="inline-block mr-10 font-base font-medium text-rhino-700 hover:text-rhino-400" href="#">Products</a><a class="inline-block mr-10 font-base font-medium text-rhino-700 hover:text-rhino-400" href="#">Sales</a><a class="inline-block mr-10 font-base font-medium text-rhino-700 hover:text-rhino-400" href="#">About us</a><a class="inline-block font-base font-medium text-rhino-700 hover:text-rhino-400" href="#">Contact</a></div>
    <div class="flex pl-6 items-center">
      <a class="inline-block mr-6 text-coolGray-400 hover:text-coolGray-600" href="#">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M21.2913 4.61183C20.7805 4.10083 20.1741 3.69547 19.5066 3.41891C18.8392 3.14235 18.1238 3 17.4013 3C16.6788 3 15.9634 3.14235 15.2959 3.41891C14.6285 3.69547 14.022 4.10083 13.5113 4.61183L12.4513 5.67183L11.3913 4.61183C10.3596 3.58013 8.96032 3.00053 7.50129 3.00053C6.04226 3.00053 4.64298 3.58013 3.61129 4.61183C2.5796 5.64352 2 7.04279 2 8.50183C2 9.96086 2.5796 11.3601 3.61129 12.3918L4.67129 13.4518L12.4513 21.2318L20.2313 13.4518L21.2913 12.3918C21.8023 11.8811 22.2076 11.2746 22.4842 10.6072C22.7608 9.93972 22.9031 9.22431 22.9031 8.50183C22.9031 7.77934 22.7608 7.06393 22.4842 6.39647C22.2076 5.72901 21.8023 5.12258 21.2913 4.61183V4.61183Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
      <a class="group relative inline-block mr-6" href="#">
        <div class="absolute top-0 right-0 -mt-2 -mr-2 inline-flex h-5 w-5 items-center justify-center rounded-full bg-orange-500 text-white text-xs font-bold">2</div>
        <div class="text-coolGray-400 group-hover:text-coolGray-600">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 23C9.55228 23 10 22.5523 10 22C10 21.4477 9.55228 21 9 21C8.44772 21 8 21.4477 8 22C8 22.5523 8.44772 23 9 23Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M20 23C20.5523 23 21 22.5523 21 22C21 21.4477 20.5523 21 20 21C19.4477 21 19 21.4477 19 22C19 22.5523 19.4477 23 20 23Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M1 2H5L7.68 15.39C7.77144 15.8504 8.02191 16.264 8.38755 16.5583C8.75318 16.8526 9.2107 17.009 9.68 17H19.4C19.8693 17.009 20.3268 16.8526 20.6925 16.5583C21.0581 16.264 21.3086 15.8504 21.4 15.39L23 7H6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </div>
      </a>
      <a class="inline-block mr-6 text-coolGray-400 hover:text-coolGray-600" href="#">
        <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 17C13.4183 17 17 13.4183 17 9C17 4.58172 13.4183 1 9 1C4.58172 1 1 4.58172 1 9C1 13.4183 4.58172 17 9 17Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M19 19L14.65 14.65" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
      <a class="inline-block mr-10 text-coolGray-400 hover:text-coolGray-600" href="#">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M20 20V18C20 16.9391 19.5786 15.9217 18.8284 15.1716C18.0783 14.4214 17.0609 14 16 14H8C6.93913 14 5.92172 14.4214 5.17157 15.1716C4.42143 15.9217 4 16.9391 4 18V20" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M12 10C14.2091 10 16 8.20914 16 6C16 3.79086 14.2091 2 12 2C9.79086 2 8 3.79086 8 6C8 8.20914 9.79086 10 12 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="text-coolGray-400 hover:text-coolGray-600">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3 12H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M3 6H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path d="M3 18H21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
    </div>
  </nav>
  <div :class="{ 'block': mobileNavOpen, 'hidden': !mobileNavOpen }" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-md z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-purple-800 opacity-70"></div>
    <nav class="relative flex flex-col pt-12 pb-6 px-8 w-full h-full bg-white overflow-y-auto">
      <div class="flex mb-12 items-center">
        <a class="inline-block mr-auto" href="#">
          <img class="h-8" src="coleos-assets/logos/logo-coleos-2.svg" alt="">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6 18L18 6M6 6L18 18" stroke="#252E4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="flex w-full max-w-xs items-center px-6 border border-coolGray-200 rounded-full">
        <input class="h-12 w-full bg-transparent border-0 text-sm text-coolGray-500 placeholder-coolGray-500 outline-none" type="search" placeholder="Search...">
        <button class="inline-block ml-auto text-coolGray-400 hover:text-rhino-500" type="submit">
          <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.33333 11.6667C9.27885 11.6667 11.6667 9.27885 11.6667 6.33333C11.6667 3.38782 9.27885 1 6.33333 1C3.38782 1 1 3.38782 1 6.33333C1 9.27885 3.38782 11.6667 6.33333 11.6667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M13.0001 13L10.1001 10.1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="py-12 mb-auto">
        <ul class="flex-col">
          <li class="mb-3">
            <a class="group mr-6 inline-flex items-center text-base" href="#">
              <span class="mr-2 text-purple-400">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M13.3334 13.3333V12C13.3334 11.2928 13.0525 10.6145 12.5524 10.1144C12.0523 9.61429 11.374 9.33334 10.6667 9.33334H5.33341C4.62617 9.33334 3.94789 9.61429 3.4478 10.1144C2.9477 10.6145 2.66675 11.2928 2.66675 12V13.3333" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M7.99992 6.66667C9.47268 6.66667 10.6666 5.47276 10.6666 4C10.6666 2.52724 9.47268 1.33334 7.99992 1.33334C6.52716 1.33334 5.33325 2.52724 5.33325 4C5.33325 5.47276 6.52716 6.66667 7.99992 6.66667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="font-semibold text-rhino-700">Login</span>
            </a>
          </li>
          <li class="mb-3">
            <a class="group mr-6 inline-flex items-center text-base" href="#">
              <span class="mr-2 text-purple-400">
                <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <g clip-path="url(#clip0_1208_8162)">
                    <path d="M14.1941 3.07455C13.8536 2.73389 13.4493 2.46365 13.0043 2.27927C12.5594 2.0949 12.0824 2 11.6008 2C11.1191 2 10.6422 2.0949 10.1972 2.27927C9.75224 2.46365 9.34795 2.73389 9.00745 3.07455L8.30078 3.78122L7.59411 3.07455C6.90632 2.38676 5.97347 2.00036 5.00078 2.00036C4.02809 2.00036 3.09524 2.38676 2.40745 3.07455C1.71965 3.76235 1.33325 4.69519 1.33325 5.66788C1.33325 6.64057 1.71965 7.57342 2.40745 8.26122L3.11411 8.96788L8.30078 14.1545L13.4874 8.96788L14.1941 8.26122C14.5348 7.92071 14.805 7.51643 14.9894 7.07145C15.1738 6.62648 15.2687 6.14954 15.2687 5.66788C15.2687 5.18623 15.1738 4.70929 14.9894 4.26431C14.805 3.81934 14.5348 3.41505 14.1941 3.07455V3.07455Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </g>
                </svg>
              </span>
              <span class="font-semibold text-rhino-700">Favorite</span>
            </a>
          </li>
          <li class="mb-12">
            <a class="inline-flex items-center text-base text-purple-400 hover:text-purple-200" href="#">
              <span class="mr-2 text-purple-400">
                <svg width="18" height="17" viewBox="0 0 18 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M6.99992 15.3333C7.36811 15.3333 7.66658 15.0349 7.66658 14.6667C7.66658 14.2985 7.36811 14 6.99992 14C6.63173 14 6.33325 14.2985 6.33325 14.6667C6.33325 15.0349 6.63173 15.3333 6.99992 15.3333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M14.3334 15.3333C14.7016 15.3333 15.0001 15.0349 15.0001 14.6667C15.0001 14.2985 14.7016 14 14.3334 14C13.9652 14 13.6667 14.2985 13.6667 14.6667C13.6667 15.0349 13.9652 15.3333 14.3334 15.3333Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M1.66675 1.33334H4.33341L6.12008 10.26C6.18104 10.5669 6.34802 10.8426 6.59178 11.0389C6.83554 11.2351 7.14055 11.3393 7.45341 11.3333H13.9334C14.2463 11.3393 14.5513 11.2351 14.7951 11.0389C15.0388 10.8426 15.2058 10.5669 15.2667 10.26L16.3334 4.66667H5.00008" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="font-semibold text-rhino-700">Cart</span>
            </a>
          </li>
          <li class="mb-4">
            <a class="flex items-center text-base font-bold text-rhino-700" href="#">
              <span class="mr-2">Home</span>
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.47315 10.36L12.2398 6.58667C12.3023 6.52469 12.3519 6.45096 12.3857 6.36972C12.4196 6.28848 12.437 6.20134 12.437 6.11333C12.437 6.02533 12.4196 5.93819 12.3857 5.85695C12.3519 5.77571 12.3023 5.70198 12.2398 5.64C12.1149 5.51583 11.9459 5.44614 11.7698 5.44614C11.5937 5.44614 11.4247 5.51583 11.2998 5.64L7.96648 8.94L4.66648 5.64C4.54157 5.51583 4.3726 5.44614 4.19648 5.44614C4.02036 5.44614 3.85139 5.51583 3.72648 5.64C3.66349 5.70174 3.61337 5.77537 3.57904 5.85662C3.54471 5.93787 3.52685 6.02513 3.52648 6.11333C3.52685 6.20154 3.54471 6.28879 3.57904 6.37004C3.61337 6.45129 3.66349 6.52492 3.72648 6.58667L7.49315 10.36C7.55557 10.4277 7.63134 10.4817 7.71568 10.5186C7.80001 10.5556 7.89108 10.5746 7.98315 10.5746C8.07521 10.5746 8.16628 10.5556 8.25062 10.5186C8.33495 10.4817 8.41072 10.4277 8.47315 10.36Z" fill="currentColor"></path>
              </svg>
            </a>
          </li>
          <li class="mb-4">
            <a class="flex items-center text-base font-bold text-rhino-700" href="#">
              <span class="mr-2">Pages</span>
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M8.47315 10.36L12.2398 6.58667C12.3023 6.52469 12.3519 6.45096 12.3857 6.36972C12.4196 6.28848 12.437 6.20134 12.437 6.11333C12.437 6.02533 12.4196 5.93819 12.3857 5.85695C12.3519 5.77571 12.3023 5.70198 12.2398 5.64C12.1149 5.51583 11.9459 5.44614 11.7698 5.44614C11.5937 5.44614 11.4247 5.51583 11.2998 5.64L7.96648 8.94L4.66648 5.64C4.54157 5.51583 4.3726 5.44614 4.19648 5.44614C4.02036 5.44614 3.85139 5.51583 3.72648 5.64C3.66349 5.70174 3.61337 5.77537 3.57904 5.85662C3.54471 5.93787 3.52685 6.02513 3.52648 6.11333C3.52685 6.20154 3.54471 6.28879 3.57904 6.37004C3.61337 6.45129 3.66349 6.52492 3.72648 6.58667L7.49315 10.36C7.55557 10.4277 7.63134 10.4817 7.71568 10.5186C7.80001 10.5556 7.89108 10.5746 7.98315 10.5746C8.07521 10.5746 8.16628 10.5556 8.25062 10.5186C8.33495 10.4817 8.41072 10.4277 8.47315 10.36Z" fill="currentColor"></path>
              </svg>
            </a>
          </li>
          <li class="mb-4"><a class="flex items-center text-base font-bold text-rhino-700" href="#">Products</a></li>
          <li class="mb-4"><a class="flex items-center text-base font-bold text-rhino-700" href="#">Blog</a></li>
          <li class="mb-4"><a class="flex items-center text-base font-bold text-rhino-700" href="#">Shop</a></li>
          <li><a class="flex items-center text-base font-bold text-rhino-700 hover:text-rhino-400" href="#">Contact</a></li>
        </ul>
      </div>
      <div>
        <p class="text-center text-sm text-coolGray-400">Coleos Shuffle 2023</p>
      </div>
    </nav>
  </div>
  <div class="relative overflow-hidden bg-gray-100">
    <div class="relative container mx-auto px-4">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden md:inline-block absolute top-1/2 left-0 transform -translate-y-1/2 text-rhino-500 hover:text-rhino-900 transition duration-200 z-50">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
          <path opacity="0.2" d="M17.0004 25.6L28.4004 36.8C29.2004 37.6 30.4004 37.6 31.2004 36.8C32.0004 36 32.0004 34.8 31.2004 34L21.4004 24L31.2004 14C32.0004 13.2 32.0004 12 31.2004 11.2C30.8004 10.8 30.4004 10.6 29.8004 10.6C29.2004 10.6 28.8004 10.8 28.4004 11.2L17.0004 22.4C16.2004 23.4 16.2004 24.6 17.0004 25.6C17.0004 25.4 17.0004 25.4 17.0004 25.6Z" fill="currentColor"></path>
        </svg>
      </button>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden md:inline-block absolute top-1/2 right-0 transform -translate-y-1/2 text-rhino-500 hover:text-rhino-900 transition duration-200 z-50">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
          <path opacity="0.2" d="M31.0795 22.58L19.7595 11.28C19.5735 11.0925 19.3523 10.9437 19.1086 10.8422C18.8649 10.7406 18.6035 10.6884 18.3395 10.6884C18.0755 10.6884 17.814 10.7406 17.5703 10.8422C17.3266 10.9437 17.1054 11.0925 16.9195 11.28C16.547 11.6547 16.3379 12.1616 16.3379 12.69C16.3379 13.2183 16.547 13.7252 16.9195 14.1L26.8195 24.1L16.9195 34C16.547 34.3747 16.3379 34.8816 16.3379 35.41C16.3379 35.9383 16.547 36.4452 16.9195 36.82C17.1047 37.0089 17.3256 37.1593 17.5693 37.2623C17.8131 37.3653 18.0749 37.4188 18.3395 37.4199C18.6041 37.4188 18.8659 37.3653 19.1096 37.2623C19.3534 37.1593 19.5742 37.0089 19.7595 36.82L31.0795 25.52C31.2825 25.3327 31.4445 25.1054 31.5553 24.8524C31.6661 24.5994 31.7233 24.3262 31.7233 24.05C31.7233 23.7737 31.6661 23.5005 31.5553 23.2475C31.4445 22.9945 31.2825 22.7672 31.0795 22.58Z" fill="currentColor"></path>
        </svg>
      </button>
      <div class="relative md:px-20">
        <img class="absolute bottom-0 -mb-10 md:-mb-0 right-0 -mr-20 lg:-mr-0 max-w-xs md:max-w-md xl:max-w-none" src="coleos-assets/headers/bg-image4.png" alt="">
        <div class="max-w-sm md:max-w-md lg:max-w-6xl mx-auto pt-20 pb-32 md:pb-48 relative z-20">
          <div class="max-w-xl">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl font-heading text-rhino-500 font-semibold mb-1">Take care of your performance every day.</h1>
                        <p class="text-rhino-400 mb-6">Choose from thousands of products.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl font-heading text-rhino-500 font-semibold mb-1">Nourish Your Mind Daily.</h1>
                        <p class="text-rhino-400 mb-6">Explore Limitless Resources for Mental Wellness.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl font-heading text-rhino-500 font-semibold mb-1">Fuel Your Creativity Regularly.</h1>
                        <p class="text-rhino-400 mb-6">Discover an Array of Tools for Inspired Expression.</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center flex-wrap gap-8">
              <a class="inline-flex h-12 py-1 px-6 items-center text-center text-sm font-medium text-white rounded-sm bg-purple-500 hover:bg-purple-600 transition duration-200" href="#">Start Buying</a>
              <a class="flex items-center gap-2 group" href="#">
                <span class="text-sm text-rhino-500 font-medium group-hover:text-rhino-600 transition duration-200">Learn more</span>
                <div class="text-rhino-500 group-hover:text-rhino-600 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M7 12H17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12 7L17 12L12 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </div>
              </a>
            </div>
          </div>
          <div class="relative md:hidden mt-10">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block text-rhino-500 hover:text-rhino-900 transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path opacity="0.2" d="M17.0004 25.6L28.4004 36.8C29.2004 37.6 30.4004 37.6 31.2004 36.8C32.0004 36 32.0004 34.8 31.2004 34L21.4004 24L31.2004 14C32.0004 13.2 32.0004 12 31.2004 11.2C30.8004 10.8 30.4004 10.6 29.8004 10.6C29.2004 10.6 28.8004 10.8 28.4004 11.2L17.0004 22.4C16.2004 23.4 16.2004 24.6 17.0004 25.6C17.0004 25.4 17.0004 25.4 17.0004 25.6Z" fill="currentColor"></path>
              </svg>
            </button>
            <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block text-rhino-500 hover:text-rhino-900 transition duration-200">
              <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
                <path opacity="0.2" d="M31.0795 22.58L19.7595 11.28C19.5735 11.0925 19.3523 10.9437 19.1086 10.8422C18.8649 10.7406 18.6035 10.6884 18.3395 10.6884C18.0755 10.6884 17.814 10.7406 17.5703 10.8422C17.3266 10.9437 17.1054 11.0925 16.9195 11.28C16.547 11.6547 16.3379 12.1616 16.3379 12.69C16.3379 13.2183 16.547 13.7252 16.9195 14.1L26.8195 24.1L16.9195 34C16.547 34.3747 16.3379 34.8816 16.3379 35.41C16.3379 35.9383 16.547 36.4452 16.9195 36.82C17.1047 37.0089 17.3256 37.1593 17.5693 37.2623C17.8131 37.3653 18.0749 37.4188 18.3395 37.4199C18.6041 37.4188 18.8659 37.3653 19.1096 37.2623C19.3534 37.1593 19.5742 37.0089 19.7595 36.82L31.0795 25.52C31.2825 25.3327 31.4445 25.1054 31.5553 24.8524C31.6661 24.5994 31.7233 24.3262 31.7233 24.05C31.7233 23.7737 31.6661 23.5005 31.5553 23.2475C31.4445 22.9945 31.2825 22.7672 31.0795 22.58Z" fill="currentColor"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="transform -translate-y-24">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap">
        <div class="w-full sm:w-1/2 p-4">
          <div class="relative bg-gray-200 rounded-xl" style="height:236px;">
            <img class="absolute bottom-0 right-0 w-full h-full object-cover rounded-xl" src="coleos-assets/headers/bg-image1.png" alt="">
            <div class="absolute left-0 bottom-0 w-full p-6 md:p-12">
              <div class="flex flex-col items-start">
                <div class="bg-orange-500 rounded-xl py-1 px-3 text-white text-xs font-bold tracking-widest uppercase mb-4">5 products</div>
                <h1 class="font-heading text-white text-2xl font-semibold">School Backpacs</h1>
              </div>
            </div>
          </div>
        </div>
        <div class="w-full sm:w-1/2 p-4">
          <div class="relative" style="height:236px;">
            <img class="absolute bottom-0 right-0 w-full h-full object-cover rounded-xl" src="coleos-assets/headers/bg-image2.png" alt="">
            <div class="absolute left-0 bottom-0 w-full p-6 md:p-12">
              <div class="flex flex-col items-start">
                <div class="bg-orange-500 rounded-xl py-1 px-3 text-white text-xs font-bold tracking-widest uppercase mb-4">23 products</div>
                <h1 class="font-heading text-white text-2xl font-semibold">Eco Bags 2021</h1>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>