<section x-data="{ mobileNavOpen: false }" class="pb-8 bg-neutral-900">
  <nav class="relative px-10 md:px-12 py-7 lg:py-4">
    <div class="flex items-center justify-between">
      <button x-on:click="mobileNavOpen = !mobileNavOpen" class="text-white flex items-center order-1 lg:order-none gap-10">
        <svg xmlns="http://www.w3.org/2000/svg" width="34" height="14" viewBox="0 0 34 14" fill="none"><g clip-path="url(#clip0_231_4713)"><rect width="34" height="3" rx="1.5" fill="currentColor"></rect><rect y="11" width="34" height="3" rx="1.5" fill="currentColor"></rect></g><defs><clipPath id="clip0_231_4713"><rect width="34" height="14" fill="white"></rect></clipPath></defs></svg>
        <span class="hidden lg:block text-lg font-semibold">Menu</span>
      </button>
      <a class="lg:absolute lg:top-1/2 lg:left-1/2 lg:transform lg:-translate-y-1/2 lg:-translate-x-1/2 pr-4 lg:pr-0" href="#">
        <img class="h-10" src="mirga-assets/images/logos/mirga-light-light.svg" alt="">
      </a>
      <div class="hidden lg:flex items-center gap-5"><a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-lg text-white hover:text-white focus:text-white bg-transparent hover:bg-transparent focus:bg-transparent border border-transparent rounded-lg focus:ring-4 focus:ring-transparent transition duration-200" href="#">Login</a><a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl text-white hover:text-neutral-900 focus:text-neutral-900 bg-transparent hover:bg-white focus:bg-white border border-white rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Sign up free</a></div>
    </div>
  </nav>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
    <nav class="relative p-8 w-full h-full bg-neutral-900 overflow-y-auto">
      <div class="flex flex-col justify-between h-full">
        <div class="flex items-center justify-between mb-16">
          <a class="pr-4" href="#">
            <img class="h-10" src="mirga-assets/images/logos/mirga-light-light.svg" alt="">
          </a>
          <button x-on:click="mobileNavOpen = !mobileNavOpen">
            <svg class="text-white" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="flex flex-col items-center gap-2"><a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-lg text-white hover:text-white focus:text-white bg-transparent hover:bg-transparent focus:bg-transparent border border-transparent rounded-lg focus:ring-4 focus:ring-transparent transition duration-200" href="#">Login</a><a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl text-white hover:text-neutral-900 focus:text-neutral-900 bg-transparent hover:bg-white focus:bg-white border border-white rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Sign up free</a></div>
      </div>
    </nav>
  </div>
  <div class="relative pt-20">
    <div class="container mx-auto px-4">
      <div class="pb-16 2xl:pb-80">
        <div class="flex flex-wrap -m-8">
          <div class="w-full md:w-1/2 p-8">
            <span class="inline-block 2xl:pt-20 mb-5 text-2xl text-white font-semibold tracking-tight">Empowering Brands in the</span>
            <h1 class="font-heading relative z-10 mb-11 tracking-tight text-7xl sm:text-8xl md:text-10xl xl:text-12xl 2xl:text-15xl text-white font-semibold">Digital Frontier</h1>
            <p class="relative z-10 mb-16 text-2xl text-neutral-400 font-semibold tracking-tight">Your journey to digital excellence starts here.</p>
            <div class="relative z-10 flex flex-wrap gap-10">
              <a class="inline-flex items-center tracking-tight justify-center w-full sm:w-auto py-5 px-8 bg-green-300 hover:bg-opacity-80 focus:ring-4 focus:ring-green-400 transition duration-200 rounded-md text-center h-20 text-2xl font-semibold" href="#">Join now</a>
              <a class="w-full sm:w-auto flex items-center justify-center gap-3 group" href="#">
                <span class="text-white font-semibold group-hover:text-opacity-80 transition duration-200 tracking-tight">More</span>
                <div class="w-6 h-6 rounded-full border border-neutral-600 flex items-center justify-center">
                  <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path>
                  </svg>
                </div>
              </a>
            </div>
          </div>
          <div class="relative w-full md:w-1/2 p-8 2xl:absolute 2xl:right-0 2xl:max-w-7xl 2xl:w-full">
            <div class="flex flex-wrap justify-end 3xl:justify-center -mx-4">
              <div class="w-full lg:w-2/3 2xl:max-w-md p-4">
                <div class="h-full bg-neutral-900 border border-neutral-600 rounded-3xl pt-10 pb-8 px-12">
                  <div class="flex flex-wrap -m-4 mb-5">
                    <div class="w-full lg:w-full xl:w-1/2 p-4">
                      <h6 class="font-heading text-4xl text-white font-semibold tracking-tight">Shape tommorow.</h6>
                    </div>
                    <div class="w-full lg:w-full xl:w-1/2 p-4">
                      <img class="mx-auto w-28 h-28 xl:mr-0 object-cover rounded-full" src="mirga-assets/images/hero/circle3.svg" alt="">
                    </div>
                  </div>
                  <a class="inline-flex items-center gap-3 group mr-auto" href="#">
                    <span class="text-white font-semibold group-hover:text-opacity-80 transition duration-200 tracking-tight">More</span>
                    <div>
                      <div class="w-6 h-6 rounded-full border border-neutral-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path>
                        </svg>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="flex flex-wrap justify-end -mx-4">
              <div class="w-full sm:w-1/2 md:w-full 3xl:w-96 lg:hidden 3xl:block p-4">
                <img class="mx-auto 3xl:ml-0 w-56 h-56 object-cover rounded-full" src="mirga-assets/images/hero/circle4.svg" alt="">
              </div>
              <div class="w-full sm:w-1/2 md:w-full lg:w-full xl:w-1/2 2xl:w-80 p-4">
                <div class="relative h-48 sm:h-full md:h-48 xl:h-full">
                  <img class="absolute inset-0 w-full h-full object-cover rounded-3xl" src="mirga-assets/images/hero/background4.jpg" alt="">
                  <div class="absolute left-3 right-3 bottom-5">
                    <div class="flex items-center justify-between flex-wrap gap-4">
                      <h6 class="font-heading text-white font-semibold w-40 tracking-tight">Empowering Brands in the DF.</h6>
                      <img class="object-cover w-20 h-20 rounded-full" src="mirga-assets/images/hero/logo-dark.svg" alt="">
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full lg:flex-1 xl:w-1/2 2xl:max-w-md p-4">
                <div class="h-full flex flex-col justify-between bg-neutral-900 border border-neutral-600 rounded-3xl pt-10 pb-8 px-12">
                  <div class="flex flex-wrap -m-4 mb-5">
                    <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
                      <h6 class="font-heading text-4xl text-white font-semibold tracking-tight">Font starter pack</h6>
                    </div>
                    <div class="w-full sm:w-1/2 lg:w-full xl:w-1/2 p-4">
                      <img class="mx-auto w-36 h-28 object-cover sm:mr-0 lg:mx-auto xl:mr-0" src="mirga-assets/images/hero/draw2.svg" alt="">
                    </div>
                  </div>
                  <a class="inline-flex items-center gap-3 group mr-auto" href="#">
                    <span class="text-white font-semibold group-hover:text-opacity-80 transition duration-200 tracking-tight">More</span>
                    <div>
                      <div class="w-6 h-6 rounded-full border border-neutral-600 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                          <path fill-rule="evenodd" clip-rule="evenodd" d="M6 1L5.2825 1.6965L9.086 5.5H1V6.5H9.086L5.293 10.293L6 11L11 6L6 1Z" fill="white"></path>
                        </svg>
                      </div>
                    </div>
                  </a>
                </div>
              </div>
            </div>
            <div class="flex flex-wrap 2xl:justify-end 3xl:justify-start -mx-4">
              <div class="w-full sm:w-1/2 md:w-full xl:w-1/2 2xl:max-w-md p-4">
                <div class="bg-neutral-900 border border-neutral-600 rounded-3xl py-8 px-12 flex flex-col items-center h-full">
                  <h2 class="font-heding text-center text-white text-xl font-semibold mb-4 tracking-tight">Subscription level</h2>
                  <div class="flex lg:items-center justify-between flex-wrap -m-3.5">
                    <div class="w-full md:w-1/2 xl:w-full 2xl:w-1/2 p-3.5">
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
                    <div class="w-full md:w-1/2 xl:w-full 2xl:w-1/2 p-3.5">
                      <div class="flex flex-wrap -m-2">
                        <div class="w-auto p-2">
                          <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/battery.png" alt="">
                        </div>
                        <div class="w-auto p-2">
                          <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/foto.png" alt="">
                        </div>
                        <div class="w-auto p-2">
                          <img class="w-16 h-16 object-cover rounded-2xl" src="mirga-assets/images/hero/play.png" alt="">
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full sm:w-1/2 md:w-full xl:w-1/2 2xl:w-80 p-4">
                <div class="rounded-3xl relative flex flex-col justify-center overflow-hidden h-full py-14 px-10">
                  <img class="absolute top-0 left-0 object-cover w-full h-full" src="mirga-assets/images/hero/background5.jpg" alt="">
                  <div class="relative z-10">
                    <div class="flex justify-center mb-2">
                      <img class="w-14 h-14 object-cover rounded-full" src="mirga-assets/images/hero/bell-image.png" alt="">
                    </div>
                    <h5 class="font-heading text-center text-5xl sm:text-7xl font-semibold mb-2 tracking-tight">Pro plan</h5>
                    <div class="flex justify-center"><a class="inline-flex text-neutral-800 hover:text-neutral-600 transition duration-200 font-semibold tracking-tight" href="#">Start now</a></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>