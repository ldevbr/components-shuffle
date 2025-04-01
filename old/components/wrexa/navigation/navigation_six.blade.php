<section x-data="{ mobileNavOpen: false }">
  <div class="bg-gray-900">
    <nav class="mr-12 py-8 px-8 bg-gray-200 overflow-hidden">
      <div class="flex w-full items-center">
        <a class="inline-block 3xl:mr-52 self-center" href="#">
          <img src="wrexa-assets/logos/logo-wrexa.svg" alt="" width="auto">
        </a>
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="3xl:hidden flex ml-auto items-center justify-center w-14 h-14 rounded-full bg-white hover:bg-gray-100">
          <svg width="20" height="9" viewBox="0 0 20 9" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.75" y1="1.25" x2="19.25" y2="1.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line><line x1="0.75" y1="8.25" x2="13.25" y2="8.25" stroke="black" stroke-width="1.5" stroke-linecap="round"></line></svg>
        </button>
        <ul class="hidden 3xl:flex mr-auto items-center">
          <li class="mr-14">
            <a class="inline-flex items-center text-sm text-gray-900 hover:text-gray-700" href="#">
              <span class="mr-4">Collection</span>
              <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </a>
          </li>
          <li class="mr-14"><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">Projects</a></li>
          <li><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">About</a></li>
        </ul>
        <div class="hidden 3xl:block relative pl-16 mr-32">
          <div class="absolute top-0 left-0 h-32 -mt-20 w-px bg-gray-400"></div>
          <ul class="flex items-center">
            <li class="mr-14">
              <a class="inline-flex items-center text-sm text-gray-900 hover:text-gray-700" href="#">
                <span class="mr-4">How to Start</span>
                <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10 2L6 6L2 2" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
                </svg>
              </a>
            </li>
            <li><a class="inline-block text-sm text-gray-900 hover:text-gray-700" href="#">Your Design</a></li>
          </ul>
        </div>
        <a class="hidden 3xl:flex items-center py-3 px-8 bg-white shadow rounded-2xl" href="#">
          <div class="relative mr-4">
            <img class="w-12 h-12 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
            <div class="absolute bottom-0 left-0 -ml-2 flex items-center justify-center w-6 h-6 bg-green-800 rounded-full text-white text-xs">1</div>
          </div>
          <div class="pr-5 mr-auto">
            <h4 class="text-xs text-gray-400">Account</h4>
            <span>matloay</span>
          </div>
          <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
          </svg>
        </a>
      </div>
    </nav>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 sm:max-w-xs z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-gray-800 opacity-80"></div>
    <nav class="relative flex flex-col pt-12 pb-40 h-full w-full bg-gray-200 overflow-y-auto">
      <div class="px-12">
        <div>
          <a class="inline-block mb-52" href="#">
            <img src="wrexa-assets/logos/logo-wrexa.svg" alt="" width="auto">
          </a>
          <button type="button" aria-label="Close"></button>
        </div>
        <ul>
          <li class="mb-6">
            <a class="flex items-center justify-between" href="#">
              <span>Collection</span>
              <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
              </svg>
            </a>
          </li>
          <li class="mb-6"><a class="inline-block" href="#">Projects</a></li>
          <li class="mb-16"><a class="inline-block" href="#">About</a></li>
          <li class="mb-6"><a class="inline-block" href="#">How to Start</a></li>
          <li><a class="inline-block" href="#">Design</a></li>
        </ul>
      </div>
    </nav>
    <div class="absolute bottom-0 left-0 w-full">
      <a class="flex items-center pt-4 pb-5 pl-6 pr-4 bg-white" href="#">
        <div class="relative mr-4">
          <img class="w-12 h-12 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
          <div class="absolute bottom-0 left-0 -ml-2 flex items-center justify-center w-6 h-6 bg-green-800 rounded-full text-white text-xs">1</div>
        </div>
        <div class="pr-5 mr-auto">
          <h4 class="text-xs text-gray-400">Account</h4>
          <span>matloay</span>
        </div>
        <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M10 2L6 6L2 2" stroke="black" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </div>
</section>