<section x-data="{ mobileNavOpen: false }" class="overflow-hidden">
  <div class="bg-black py-2.5 px-4">
    <div class="flex items-center justify-center">
      <a class="flex items-center gap-4 group" href="#">
        <span class="text-neutral-50 text-sm font-medium group-hover:text-neutral-200 transition duration-200">Join us at Migra Conf+ on Oct 15, 2023</span>
        <div class="w-auto">
          <div class="w-6 h-6 rounded-full border border-neutral-600 flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="#D2D8EC"></path>
            </svg>
          </div>
        </div>
      </a>
    </div>
  </div>
  <nav class="px-10 py-7">
    <div class="relative flex items-center justify-between">
      <a class="relative z-10 pr-4 xl:pr-0" href="#">
        <img class="h-10" src="mirga-assets/images/logos/mirga-dark-logo3.svg" alt="">
      </a>
      <div class="hidden xl:flex xl:justify-center gap-16 xl:absolute xl:w-full xl:top-1/2 xl:left-1/2 xl:transform xl:-translate-y-1/2 xl:-translate-x-1/2"><a class="inline-block text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">What is Mirga</a><a class="inline-block text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Products</a><a class="inline-block text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Story</a><a class="inline-block text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Pricing</a><a class="inline-block text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Resources</a></div>
      <div class="relative hidden xl:flex items-center gap-2"><a class="inline-flex justify-center items-center text-center h-12 p-5 font-medium tracking-tight text-lg hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Account</a><a class="inline-flex justify-center items-center text-center h-12 p-5 font-medium tracking-tight text-lg hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Contact us</a></div>
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="xl:hidden">
        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="14" viewBox="0 0 34 14" fill="none"><g clip-path="url(#clip0_231_4713)"><rect width="34" height="3" rx="1.5" fill="#19191B"></rect><rect y="11" width="34" height="3" rx="1.5" fill="#19191B"></rect></g><defs><clipPath id="clip0_231_4713"><rect width="34" height="14" fill="white"></rect></clipPath></defs></svg>
      </button>
    </div>
  </nav>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
    <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
      <div class="flex flex-col justify-between h-full">
        <div class="flex items-center justify-between">
          <a class="pr-4" href="#">
            <img class="h-10" src="mirga-assets/images/logos/mirga-dark-logo3.svg" alt="">
          </a>
          <button x-on:click="mobileNavOpen = !mobileNavOpen">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 18L18 6M6 6L18 18" stroke="#252E4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="flex flex-col gap-8 py-16"><a class="inline-block max-w-max text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">What is Mirga</a><a class="inline-block max-w-max text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Products</a><a class="inline-block max-w-max text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Story</a><a class="inline-block max-w-max text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Pricing</a><a class="inline-block max-w-max text-lg tracking-tight font-medium hover:text-opacity-80 transition duration-200" href="#">Resources</a></div>
        <div class="flex flex-col items-center gap-2"><a class="inline-flex justify-center items-center text-center w-full h-12 p-5 font-medium tracking-tight text-lg hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Account</a><a class="inline-flex justify-center items-center text-center w-full h-12 p-5 font-medium tracking-tight text-lg hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Contact us</a></div>
      </div>
    </nav>
  </div>
</section>