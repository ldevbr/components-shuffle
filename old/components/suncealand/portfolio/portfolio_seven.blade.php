<section class="py-20 md:py-40 bg-gray-900 overflow-hidden" x-data="{ showContent: false }">
  <div class="group container px-4 mx-auto">
    <div class="max-w-4xl mx-auto mb-40 text-center">
      <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold text-white mb-12">What people say about suncealand</h1>
      <p class="max-w-xl mx-auto text-lg text-white">Record your audio and upload it now. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
    </div>
  </div>
  <div class="max-w-xl mx-auto lg:max-w-none px-4 md:px-10">
    <h4 class="text-3xl font-medium text-white mb-12">Excellent projects by and for our community</h4>
    <div class="flex flex-wrap -mx-3 mb-20">
      <div class="w-full lg:w-1/3 px-3 mb-12 lg:mb-0">
        <a class="group block pb-20 border-b border-gray-800 hover:border-gray-500" href="#">
          <img class="md:transform group-hover:translate-y-3 block w-full mb-12 h-88 object-cover rounded-lg transition duration-500" src="suncealand-assets/images/portfolio-catalog3.png" alt="">
          <div class="max-w-2xs">
            <h5 class="text-3xl text-white font-medium mb-4">Sessam HAR9</h5>
            <p class="text-xl text-gray-300 mb-12">A real nice tools and app. It comes with a few free</p>
            <span class="text-sm text-white font-medium">SUMMER 2020</span>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 lg:mb-0">
        <a class="group block pb-20 border-b border-gray-800 hover:border-gray-500" href="#">
          <img class="md:transform group-hover:translate-y-3 block w-full mb-12 h-88 object-cover rounded-lg transition duration-500" src="suncealand-assets/images/portfolio-catalog2.png" alt="">
          <div class="max-w-2xs">
            <h5 class="text-3xl text-white font-medium mb-4">Sessam HAR9</h5>
            <p class="text-xl text-gray-300 mb-12">A real nice tools and app. It comes with a few free</p>
            <span class="text-sm text-white font-medium">SUMMER 2020</span>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 lg:mb-0">
        <a class="group block pb-20 border-b border-gray-800 hover:border-gray-500" href="#">
          <img class="md:transform group-hover:translate-y-3 block w-full mb-12 h-88 object-cover rounded-lg transition duration-500" src="suncealand-assets/images/portfolio-catalog1.png" alt="">
          <div class="max-w-2xs">
            <h5 class="text-3xl text-white font-medium mb-4">Sessam HAR9</h5>
            <p class="text-xl text-gray-300 mb-12">A real nice tools and app. It comes with a few free</p>
            <span class="text-sm text-white font-medium">SUMMER 2020</span>
          </div>
        </a>
      </div>
      <div :class="{ 'hidden': !showContent }" class="hidden w-full lg:w-1/3 px-3 lg:mt-12">
        <a class="group block pb-20 border-b border-gray-800 hover:border-gray-500" href="#">
          <img class="md:transform group-hover:translate-y-3 block w-full mb-12 h-88 object-cover rounded-lg transition duration-500" src="suncealand-assets/images/portfolio-catalog2.png" alt="">
          <div class="max-w-2xs">
            <h5 class="text-3xl text-white font-medium mb-4">HAR9 Sessam</h5>
            <p class="text-xl text-gray-300 mb-12">It comes with a few free. A real nice tools and app.</p>
            <span class="text-sm text-white font-medium">SUMMER 2024</span>
          </div>
        </a>
      </div>
    </div>
    <div class="text-center">
      <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="group relative inline-block h-16 w-full sm:w-44 bg-white rounded" href="#">
        <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
          <div class="flex h-full w-full items-center justify-center bg-black border-2 border-white rounded">
            <span class="text-base font-semibold text-white uppercase">See More</span>
          </div>
        </div>
      </a>
    </div>
  </div>
</section>