<section class="py-12 md:py-24 bg-coolGray-50 overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 items-center mb-20">
      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
        <h1 class="font-heading text-6xl md:text-10xl tracking-tighter">Blog</h1>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex items-center justify-end">
          <button class="inline-flex h-16 sm:h-18 w-16 sm:w-18 mr-8 items-center justify-center text-black hover:text-white hover:bg-black border border-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.7051 7.12817L4.15732 13.6759L10.7051 20.2237" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M22.4941 13.6759H4.33949" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button class="inline-flex h-16 sm:h-18 w-16 sm:w-18 items-center justify-center text-black hover:text-white hover:bg-black border border-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16.2949 7.12817L22.8427 13.6759L16.2949 20.2237" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M4.50586 13.6759H22.6605" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="transition-transform duration-500 ease-in-out">
        <div class="flex mb-20">
            <div class="flex-shrink-0 w-full md:max-w-lg mr-10">
                <a class="group block" href="#">
                  <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third1.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                  </div>
                  <div class="max-w-xs sm:max-w-md">
                    <div class="mb-3">
                      <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                      <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-3xl sm:text-4xl tracking-tight mb-6">How to decorating ourdoor sofa</h4>
                    <p class="max-w-sm">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                  </div>
                </a>
            </div>
            <div class="hidden md:block md:flex-shrink-0 w-full max-w-lg mr-10">
                <a class="group block" href="#">
                    <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third2.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                    </div>
                    <div class="max-w-md">
                    <div class="mb-3">
                        <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                        <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-4xl tracking-tight mb-6">How to decorating ourdoor sofa</h4>
                    <p class="max-w-sm">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                    </div>
                </a>
            </div>
            <div class="hidden md:block md:flex-shrink-0 w-full max-w-lg mr-10">
                <a class="group block" href="#">
                    <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third3.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                    </div>
                    <div class="max-w-md">
                    <div class="mb-3">
                        <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                        <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-4xl tracking-tight mb-6">How to decorating ourdoor sofa</h4>
                    <p class="max-w-sm">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
                    </div>
                </a>
            </div>
            <div class="flex-shrink-0 w-full md:max-w-lg mr-10">
                <a class="group block" href="#">
                  <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third1.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                  </div>
                  <div class="max-w-xs sm:max-w-md">
                    <div class="mb-3">
                      <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                      <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-3xl sm:text-4xl tracking-tight mb-6">Outdoor Sofa Décor</h4>
                    <p class="max-w-sm">Enhance Your Patio Setup. Readers often get distracted by the layout of a page.</p>
                  </div>
                </a>
            </div>
            <div class="hidden md:block md:flex-shrink-0 w-full max-w-lg mr-10">
                <a class="group block" href="#">
                    <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third2.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                    </div>
                    <div class="max-w-md">
                    <div class="mb-3">
                        <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                        <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-4xl tracking-tight mb-6">Outdoor Sofa Décor</h4>
                    <p class="max-w-sm">Enhance Your Patio Setup. Readers often get distracted by the layout of a page.</p>
                    </div>
                </a>
            </div>
            <div class="hidden md:block md:flex-shrink-0 w-full max-w-lg mr-10">
                <a class="group block" href="#">
                    <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third3.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                    </div>
                    <div class="max-w-md">
                    <div class="mb-3">
                        <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                        <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-4xl tracking-tight mb-6">Outdoor Sofa Décor</h4>
                    <p class="max-w-sm">Enhance Your Patio Setup. Readers often get distracted by the layout of a page.</p>
                    </div>
                </a>
            </div>
            <div class="flex-shrink-0 w-full md:max-w-lg mr-10">
                <a class="group block" href="#">
                  <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third1.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                  </div>
                  <div class="max-w-xs sm:max-w-md">
                    <div class="mb-3">
                      <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                      <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-3xl sm:text-4xl tracking-tight mb-6">Decorating Your Outdoor Sofa</h4>
                    <p class="max-w-sm">Tips for Stylish Patio Seating. A well-designed page layout can easily divert a reader's attention.</p>
                  </div>
                </a>
            </div>
            <div class="hidden md:block md:flex-shrink-0 w-full max-w-lg mr-10">
                <a class="group block" href="#">
                    <div class="relative mb-6 rounded-4xl overflow-hidden">
                    <img class="block w-full h-72 object-cover" src="asitrastudio-assets/blog/blog-third2.png" alt="">
                    <div class="absolute left-0 top-0 h-full w-full group-hover:bg-opacity-10 group-hover:bg-black transition duration-200"></div>
                    </div>
                    <div class="max-w-md">
                    <div class="mb-3">
                        <span class="inline-block mr-6 py-2 px-3 text-sm text-black group-hover:text-white leading-none border-1.5 border-black group-hover:bg-black rounded-full transition duration-200">Interior</span>
                        <span class="inline-block text-sm text-coolGray-600 font-medium">9 min read</span>
                    </div>
                    <h4 class="text-4xl tracking-tight mb-6">Decorating Your Outdoor Sofa</h4>
                    <p class="max-w-sm">Tips for Stylish Patio Seating. A well-designed page layout can easily divert a reader's attention.</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
    <div class="text-center">
      <a class="group inline-flex items-center leading-none font-medium pb-2 border-b-2 border-black" href="#">
        <span class="mr-4">See our blog</span>
        <span class="group-hover:rotate-45 transform transition duration-100">
          <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.5 1.5L1.5 9.5" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M9.5 8.83571V1.5H2.16429" stroke="black" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
      </a>
    </div>
  </div>
</section>