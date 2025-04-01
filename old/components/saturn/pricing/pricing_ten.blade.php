<section x-data="{ toggle: true }" class="relative py-20 overflow-hidden bg-gray-50">
  <img class="absolute top-0 left-0 -ml-32 md:-ml-0" src="saturn-assets/images/pricing/circle-left-star.png" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto mb-20 text-center">
      <span class="inline-block py-1 px-3 mb-4 text-xs font-semibold bg-orange-50 text-orange-900 rounded-full uppercase">Pricing</span>
      <h1 class="font-heading text-5xl sm:text-6xl font-bold text-gray-900 mb-6">
        <span>Choose a</span>
        <span class="font-serif italic">plan</span>
      </h1>
      <div class="flex items-center justify-center">
        <span class="text-sm sm:text-xl text-gray-900">Billed Monthly</span>
        <div x-on:click="toggle = !toggle" class="relative inline-flex mx-3 p-1 w-12 h-7 items-center justify-end bg-gray-100 rounded-full">
          <span :class="{'left-1/2': toggle}" class="absolute left-1 w-5 h-5 bg-orange-900 rounded-full transition-all duration-500"></span>
        </div>
        <span class="text-sm sm:text-xl text-gray-900">Billed Yearly</span>
      </div>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="max-w-md md:max-w-none mx-auto p-12 mb-6 bg-white rounded-3xl shadow-lg">
        <div class="md:flex items-center justify-between">
          <div class="max-w-xs mx-auto md:mx-0 mb-10 md:mb-0">
            <h5 class="text-2xl font-semibold mb-4">For Education</h5>
            <p class="text-gray-500">Simply dummy text of the printing and typesetting industry.</p>
          </div>
          <div class="text-center">
            <a class="relative group inline-block py-4 px-6 text-center text-orange-50 bg-green-900 font-semibold rounded-full overflow-hidden" href="#">
              <div class="absolute top-0 right-full w-full h-full bg-gray-900 transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
              <span class="relative">Get it for free</span>
            </a>
          </div>
        </div>
      </div>
      <div class="max-w-md md:max-w-none mx-auto px-12 py-8 mb-6 bg-white rounded-3xl shadow-lg">
        <div class="md:flex items-center justify-between">
          <div class="max-w-xs mx-auto md:mx-0 mb-10 md:mb-0">
            <h5 class="text-2xl font-semibold mb-4">Professional</h5>
            <p class="text-gray-500">Simply dummy text of the printing and typesetting industry.</p>
          </div>
          <div class="text-center">
            <span x-show="!toggle" class="block text-5xl font-bold text-gray-900 mb-4">$50</span>
            <span x-show="toggle" class="visibility-item block text-5xl font-bold text-gray-900 mb-4">$100</span>
            <a class="inline-block py-4 px-6 text-center text-orange-900 border border-gray-200 hover:border-orange-900 font-semibold rounded-full transition duration-200" href="#">Start 7-days Trial</a>
          </div>
        </div>
      </div>
      <div class="max-w-md md:max-w-none mx-auto px-12 py-8 bg-white rounded-3xl shadow-lg">
        <div class="md:flex items-center justify-between">
          <div class="max-w-xs mx-auto md:mx-0 mb-10 md:mb-0">
            <h5 class="text-2xl font-semibold mb-4">Bussiness</h5>
            <p class="text-gray-500">Simply dummy text of the printing and typesetting industry.</p>
          </div>
          <div class="text-center">
            <span x-show="!toggle" class="block text-5xl font-bold text-gray-900 mb-4">$150</span>
            <span x-show="toggle" class="visibility-item block text-5xl font-bold text-gray-900 mb-4">$300</span>
            <a class="inline-block py-4 px-6 text-center text-orange-900 border border-gray-200 hover:border-orange-900 font-semibold rounded-full transition duration-200" href="#">Start 7-days Trial</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>