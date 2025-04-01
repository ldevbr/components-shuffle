<section x-data="{ mobileNavOpen: false }" class="pb-24 bg-no-repeat bg-cover" style="background-image: url('mirga-assets/images/hero/background6.png')">
  <nav class="relative px-10 md:px-12 py-7 lg:py-4">
    <div class="flex items-center justify-between">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center order-1 lg:order-none gap-10">
        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="14" viewBox="0 0 34 14" fill="none"><g clip-path="url(#clip0_231_4713)"><rect width="34" height="3" rx="1.5" fill="#19191B"></rect><rect y="11" width="34" height="3" rx="1.5" fill="#19191B"></rect></g><defs><clipPath id="clip0_231_4713"><rect width="34" height="14" fill="white"></rect></clipPath></defs></svg>
        <span class="hidden lg:block text-lg font-semibold">Menu</span>
      </button>
      <a class="lg:absolute lg:top-1/2 lg:left-1/2 lg:transform lg:-translate-y-1/2 lg:-translate-x-1/2 pr-4 lg:pr-0" href="#">
        <img class="h-10" src="mirga-assets/images/logos/mirga-dark-dark.svg" alt="">
      </a>
      <div class="hidden lg:flex items-center gap-5"><a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg focus:text-neutral-900 bg-transparent hover:bg-transparent focus:bg-transparent border border-transparent rounded-lg focus:ring-4 focus:ring-transparent transition duration-200" href="#">Login</a><a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Sign up free</a></div>
    </div>
  </nav>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
    <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
      <div class="flex flex-col justify-between h-full">
        <div class="flex items-center justify-between mb-16">
          <a class="pr-4" href="#">
            <img class="h-10" src="mirga-assets/images/logos/mirga-dark-dark.svg" alt="">
          </a>
          <button x-on:click="mobileNavOpen = !mobileNavOpen">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 18L18 6M6 6L18 18" stroke="#252E4A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="flex flex-col items-center gap-2"><a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-lg focus:text-neutral-900 bg-transparent hover:bg-transparent focus:bg-transparent border border-transparent rounded-lg focus:ring-4 focus:ring-transparent transition duration-200" href="#">Login</a><a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Sign up free</a></div>
      </div>
    </nav>
  </div>
  <div class="container mx-auto px-4">
    <div class="relative mt-32 mb-20 lg:mt-64 lg:mb-40">
      <h1 class="font-heading tracking-tight text-7xl sm:text-8xl md:text-10xl xl:text-12xl 2xl:text-15xl text-center font-semibold">Digital Frontier</h1>
      <div class="hidden sm:block absolute -top-6 lg:-top-8 xl:-top-12 -left-2 sm:left-12 md:left-16 lg:left-32 xl:left-40 2xl:left-16 3xl:left-40">
        <h6 class="font-heading md:text-xl lg:text-2xl font-semibold w-40 md:w-48 lg:w-56 tracking-tight">Empowering Brands in the</h6>
      </div>
      <div class="hidden sm:block absolute -bottom-12 lg:-bottom-16 xl:-bottom-18 right-2 md:right-8 lg:right-20 2xl:right-24 3xl:right-48">
        <h6 class="font-heading md:text-xl lg:text-2xl font-semibold w-32 md:w-48 text-right tracking-tight">Don’t wait again — start now</h6>
      </div>
      <div class="absolute left-1/2 transform -translate-x-1/2 sm:transform-none sm:left-auto -top-16 sm:-top-4 sm:right-12 md:right-16 lg:right-48 xl:right-48 2xl:top-2 2xl:right-16 3xl:right-48">
        <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 48 48" fill="none">
          <path d="M48 24C48 19.2532 46.5924 14.6131 43.9553 10.6663C41.3181 6.71953 37.5698 3.64339 33.1844 1.82689C28.799 0.010388 23.9734 -0.464892 19.3178 0.461153C14.6623 1.3872 10.3859 3.67298 7.02944 7.02944C3.67298 10.3859 1.3872 14.6623 0.461153 19.3178C-0.464892 23.9734 0.0103881 28.799 1.82689 33.1844C3.64339 37.5698 6.71953 41.3181 10.6663 43.9553C14.6131 46.5924 19.2532 48 24 48V24H48Z" fill="#FF8C68"></path>
          <circle cx="24" cy="24" r="19" fill="#19191B"></circle><line x1="30.4727" y1="13.1763" x2="18.9422" y2="24.7068" stroke="white" stroke-width="2"></line><line x1="30" y1="25" x2="18" y2="25" stroke="white" stroke-width="2"></line><line x1="30.4727" y1="24.7071" x2="18.9422" y2="36.2376" stroke="white" stroke-width="2"></line>
        </svg>
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      <div class="w-full sm:w-1/2 lg:w-3/12 p-4">
        <div class="relative h-48 sm:h-full">
          <img class="absolute inset-0 w-full h-full object-cover rounded-3xl" src="mirga-assets/images/hero/background4.jpg" alt="">
          <div class="absolute left-3 right-3 bottom-5">
            <div class="flex items-center justify-between flex-wrap gap-4">
              <h6 class="font-heading text-white font-semibold w-40 tracking-tight">Empowering Brands in the DF.</h6>
              <img class="object-cover w-20 h-20 rounded-full" src="mirga-assets/images/hero/logo-dark.svg" alt="">
            </div>
          </div>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/2 xl:w-5/12 2xl:w-4/12 p-4">
        <div class="bg-neutral-900 rounded-3xl py-8 px-12 max-w-md lg:max-w-none mx-auto flex flex-col items-center h-full">
          <h2 class="font-heding text-center text-white text-xl font-semibold mb-7 tracking-tight">Subscription level</h2>
          <div class="flex lg:items-center justify-between flex-wrap -m-2">
            <div class="w-full sm:w-1/2 p-2">
              <div class="pt-6 pb-5 px-4 bg-neutral-800 rounded-3xl">
                <img class="mb-3 w-14 h-14 object-cover rounded-full" src="mirga-assets/images/hero/avatar1.png" alt="">
                <h2 class="text-white font-semibold mb-2 tracking-tight">Julia Hamsdale</h2>
                <a href="#">
                  <div class="w-6 h-6 rounded-full bg-white border border-neutral-50 group-hover:border-neutral-200 transition duration-200 inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                      <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="#19191B"></path>
                    </svg>
                  </div>
                </a>
              </div>
            </div>
            <div class="w-full sm:w-1/2 p-2">
              <div class="flex flex-wrap sm:justify-end -m-2">
                <div class="w-auto p-2">
                  <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/battery.png" alt="">
                </div>
                <div class="w-auto p-2">
                  <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/foto.png" alt="">
                </div>
                <div class="w-auto p-2">
                  <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/play.png" alt="">
                </div>
                <div class="w-auto p-2">
                  <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/social.png" alt="">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-3/12 p-4">
        <div class="rounded-3xl relative overflow-hidden h-full py-14 px-10">
          <img class="absolute top-0 left-0 object-cover w-full h-full" src="mirga-assets/images/hero/background5.jpg" alt="">
          <div class="relative z-10">
            <div class="flex justify-center mb-2">
              <img class="w-14 h-14 object-cover rounded-full" src="mirga-assets/images/hero/bell-image.png" alt="">
            </div>
            <h5 class="font-heading text-center text-5xl sm:text-7xl font-semibold mb-2 tracking-tight">Pro plan</h5>
            <div class="flex justify-center"><a class="inline-flex text-neutral-600 hover:text-neutral-800 transition duration-200 font-semibold tracking-tight" href="#">Start now</a></div>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:flex-1 p-4">
        <div class="h-full bg-white rounded-3xl pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            <div class="w-full lg:w-full xl:w-1/2 p-4">
              <h6 class="font-heading text-4xl font-semibold tracking-tight">Shape tommorow.</h6>
            </div>
            <div class="w-full lg:w-full xl:w-1/2 p-4">
              <img class="mx-auto w-28 h-28 xl:mr-0 object-cover rounded-full" src="mirga-assets/images/hero/circle3.svg" alt="">
            </div>
          </div>
          <a class="inline-flex items-center gap-3 group mr-auto" href="#">
            <span class="text-neutral-600 font-semibold group-hover:text-neutral-800 transition duration-200 tracking-tight">Learn more now</span>
            <div>
              <div class="w-6 h-6 rounded-full border border-neutral-50 group-hover:border-neutral-200 transition duration-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="#19191B"></path>
                </svg>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-1/3 xl:max-w-sm p-4">
        <div class="h-full lg:h-auto flex flex-col justify-center bg-white rounded-3xl py-12 px-9">
          <img class="mx-auto w-16 h-16 object-cover mb-5 rounded-2xl" src="mirga-assets/images/hero/checked.svg" alt="">
          <h6 class="font-heading text-center text-4xl font-semibold tracking-tight">Connecting notes</h6>
        </div>
      </div>
      <div class="w-full lg:w-1/3 xl:flex-1 p-4">
        <div class="h-full bg-white rounded-3xl pt-10 pb-8 px-12">
          <div class="flex flex-wrap -m-4 mb-5">
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              <h6 class="font-heading text-4xl font-semibold tracking-tight">Font starter pack</h6>
            </div>
            <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
              <img class="mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0" src="mirga-assets/images/hero/draw1.svg" alt="">
            </div>
          </div>
          <a class="inline-flex items-center gap-3 group mr-auto" href="#">
            <span class="text-neutral-600 font-semibold group-hover:text-neutral-800 transition duration-200 tracking-tight">Learn more now</span>
            <div>
              <div class="w-6 h-6 rounded-full border border-neutral-50 group-hover:border-neutral-200 transition duration-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="#19191B"></path>
                </svg>
              </div>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>