<section class="py-14 bg-white" x-data="{ showContent: false }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center justify-between -mx-4 mb-16">
      <div class="w-full sm:w-auto px-4 mb-8 sm:mb-0">
        <h1 class="font-heading text-4xl font-black text-black">Our products</h1>
      </div>
      <div class="w-full sm:w-auto px-4">
        <a x-on:click.prevent="showContent=true" :class="{ 'hidden': showContent }" class="group relative inline-block h-12 w-full sm:w-34 bg-blueGray-900 rounded-md" href="#">
          <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
            <div class="flex h-full w-full items-center justify-center text-black group-hover:text-white bg-white group-hover:bg-black border-2 border-black rounded-md transition-colors duration-500">
              <span class="text-base font-black">Show more</span>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4 mb-8">
      <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
        <a class="group block h-112 md:h-142 relative bg-blueGray-900 rounded-md" href="#">
          <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
            <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
            <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/headphones-vertical-photo.png" alt="">
            <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
              <h3 class="text-2xl text-white font-black mb-1">Product title</h3>
              <span class="text-green-600 font-black">$45.99</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-2/3 px-4 mb-8">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <a class="group block h-67 relative bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
                <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
                <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/product-gradient-shadow4.png" alt="">
                <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
                  <h3 class="text-xl text-white font-black mb-1">Product title</h3>
                  <span class="text-green-600 font-black">$45.99</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <a class="group block h-67 relative bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
                <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
                <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/product-gradient-shadow3.png" alt="">
                <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
                  <h3 class="text-xl text-white font-black mb-1">Product title</h3>
                  <span class="text-green-600 font-black">$45.99</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full px-4">
            <div class="relative lg:h-67 rounded-md">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative h-full py-4 bg-indigo-500 transform -translate-x-1 -translate-y-1 rounded-md border-2 border-black overflow-hidden">
                <img class="absolute bottom-0 lg:top-0 right-0 h-88 lg:h-full w-full lg:w-4/5 lg:pl-20 img-fluid object-cover" src="shopal-assets/background/line-background.svg" alt="">
                <div class="relative flex h-full flex-wrap -mx-4 items-center justify-between">
                  <div class="w-full md:w-1/2 px-4">
                    <div class="px-6 sm:px-10 md:pr-0 md:pl-16 pt-4 pb-16 md:py-0">
                      <img class="img-fluid block md:-ml-9 md:-mb-2" src="shopal-assets/background/blue-dots.svg" alt="">
                      <h3 class="text-4xl xl:text-5xl text-white font-bold mb-2">New Products</h3>
                      <p class="text-base lg:text-xl text-white font-black mb-6">Check our new stuff</p>
                      <a class="group relative inline-block h-12 w-full sm:w-34 bg-blueGray-900 rounded-md" href="#">
                        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                          <div class="flex h-full w-full items-center justify-center text-black group-hover:text-green-500 bg-green-600 group-hover:bg-black border-2 border-black rounded-md transition-colors duration-500">
                            <span class="text-base font-black">Check this!</span>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4 relative">
                    <img class="absolute top-1/2 right-0 mr-4 transform -translate-y-1/2 h-auto" src="shopal-assets/background/orange-wave.svg" alt="">
                    <img class="ml-auto px-4 pr-10 img-fluid h-full w-full max-w-sm" src="shopal-assets/images/desk-laptop-office.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0" :class="{ 'hidden': !showContent }">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <a class="group block h-67 relative bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
                <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
                <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/product-gradient-shadow4.png" alt="">
                <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
                  <h3 class="text-xl text-white font-black mb-1">Product title</h3>
                  <span class="text-green-600 font-black">$45.99</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full sm:w-1/2 px-4 mb-8">
            <a class="group block h-67 relative bg-blueGray-900 rounded-md" href="#">
              <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
                <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
                <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/product-gradient-shadow3.png" alt="">
                <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
                  <h3 class="text-xl text-white font-black mb-1">Product title</h3>
                  <span class="text-green-600 font-black">$45.99</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full px-4">
            <div class="relative lg:h-67 rounded-md">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative h-full py-4 bg-indigo-500 transform -translate-x-1 -translate-y-1 rounded-md border-2 border-black overflow-hidden">
                <img class="absolute bottom-0 lg:top-0 right-0 h-88 lg:h-full w-full lg:w-4/5 lg:pl-20 img-fluid object-cover" src="shopal-assets/background/line-background.svg" alt="">
                <div class="relative flex h-full flex-wrap -mx-4 items-center justify-between">
                  <div class="w-full md:w-1/2 px-4">
                    <div class="px-6 sm:px-10 md:pr-0 md:pl-16 pt-4 pb-16 md:py-0">
                      <img class="img-fluid block md:-ml-9 md:-mb-2" src="shopal-assets/background/blue-dots.svg" alt="">
                      <h3 class="text-4xl xl:text-5xl text-white font-bold mb-2">New Products</h3>
                      <p class="text-base lg:text-xl text-white font-black mb-6">Check our new stuff</p>
                      <a class="group relative inline-block h-12 w-full sm:w-34 bg-blueGray-900 rounded-md" href="#">
                        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                          <div class="flex h-full w-full items-center justify-center text-black group-hover:text-green-500 bg-green-600 group-hover:bg-black border-2 border-black rounded-md transition-colors duration-500">
                            <span class="text-base font-black">Check this!</span>
                          </div>
                        </div>
                      </a>
                    </div>
                  </div>
                  <div class="w-full md:w-1/2 px-4 relative">
                    <img class="absolute top-1/2 right-0 mr-4 transform -translate-y-1/2 h-auto" src="shopal-assets/background/orange-wave.svg" alt="">
                    <img class="ml-auto px-4 pr-10 img-fluid h-full w-full max-w-sm" src="shopal-assets/images/desk-laptop-office.png" alt="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 hidden" :class="{ 'hidden': !showContent }">
        <a class="group block h-112 md:h-142 relative bg-blueGray-900 rounded-md" href="#">
          <div class="absolute top-0 h-full left-0 w-full border-2 border-black rounded-md transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 overflow-hidden transition duration-300">
            <span class="absolute top-0 left-0 m-5 inline-flex h-8 px-1 items-center justify-center text-sm font-black uppercase bg-orange-500 border border-black rounded-md shadow-sm">Label</span>
            <img class="img-fluid w-full h-full object-cover" src="shopal-assets/products/headphones-vertical-photo.png" alt="">
            <div class="absolute bottom-0 left-0 mb-8 w-full text-center">
              <h3 class="text-2xl text-white font-black mb-1">Product title</h3>
              <span class="text-green-600 font-black">$45.99</span>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>