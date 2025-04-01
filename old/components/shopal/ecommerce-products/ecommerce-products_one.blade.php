<section class="py-14 bg-white" x-data="{ showContent: false }">
  <div class="container px-4 mx-auto">
    <div class="max-w-md mx-auto md:max-w-none">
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
      <div class="flex flex-wrap -mx-4 -mb-8">
        <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8">
          <a class="relative group block" href="#">
            <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
            <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
              <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
              <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                <h3 class="text-white font-black mb-1">Product title</h3>
                <span class="text-sm text-green-500 font-black">$199.00</span>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8">
          <a class="relative group block" href="#">
            <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
            <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
              <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
              <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                <h3 class="text-white font-black mb-1">Product title</h3>
                <span class="text-sm text-green-500 font-black">$199.00</span>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8">
          <a class="relative group block" href="#">
            <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
            <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
              <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
              <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                <h3 class="text-white font-black mb-1">Product title</h3>
                <span class="text-sm text-green-500 font-black">$199.00</span>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8">
          <a class="relative group block" href="#">
            <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
            <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
              <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
              <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                <h3 class="text-white font-black mb-1">Product title</h3>
                <span class="text-sm text-green-500 font-black">$199.00</span>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 hidden" :class="{ 'hidden': !showContent }">
            <a class="relative group block" href="#">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
                <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
                <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                  <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                  <h3 class="text-white font-black mb-1">Product title</h3>
                  <span class="text-sm text-green-500 font-black">$199.00</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 hidden" :class="{ 'hidden': !showContent }">
            <a class="relative group block" href="#">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
                <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
                <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                  <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                  <h3 class="text-white font-black mb-1">Product title</h3>
                  <span class="text-sm text-green-500 font-black">$199.00</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 hidden" :class="{ 'hidden': !showContent }">
            <a class="relative group block" href="#">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
                <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
                <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                  <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                  <h3 class="text-white font-black mb-1">Product title</h3>
                  <span class="text-sm text-green-500 font-black">$199.00</span>
                </div>
              </div>
            </a>
          </div>
          <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-8 hidden" :class="{ 'hidden': !showContent }">
            <a class="relative group block" href="#">
              <div class="absolute top-0 left-0 w-full h-full bg-blueGray-900 rounded-md"></div>
              <div class="relative transform -translate-x-1 -translate-y-1 group-hover:-translate-x-0 group-hover:-translate-y-0 border-2 border-black rounded-md overflow-hidden transition duration-500">
                <img class="img-fluid w-full h-112 object-cover" src="shopal-assets/products/headphones-large.png" alt="">
                <div class="absolute bottom-0 left-0 pt-3 pb-4 w-full text-center bg-black group-hover:bg-indigo-500 transition duration-500 ease-out">
                  <span class="inline-flex h-8 px-1 mb-3 items-center justify-center text-sm font-black uppercase bg-orange-500 border-2 border-black rounded-md shadow-sm">Label</span>
                  <h3 class="text-white font-black mb-1">Product title</h3>
                  <span class="text-sm text-green-500 font-black">$199.00</span>
                </div>
              </div>
            </a>
          </div>
      </div>
    </div>
  </div>
</section>