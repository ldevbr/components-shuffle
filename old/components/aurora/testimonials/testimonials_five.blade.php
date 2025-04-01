<section x-data="{ activeSlide: 1 }" class="py-12 md:py-24 bg-radial-dark-green">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto text-center">
        <span class="inline-flex items-center h-6 mb-16 px-2 text-xs uppercase font-medium text-teal-50 bg-teal-800 rounded-full">TESTIMONIALS</span>
        <div x-show="activeSlide == 1">
            <h1 class="font-heading tracking-tight text-3xl xs:text-4xl sm:text-5xl font-semibold text-white mb-16">
              <span>We use Aurora daily and we’re</span>
              <span class="inline-block ml-2 pb-px px-2 bg-yellowGreen-500 text-teal-900 rounded-lg">very happy</span>
              <span>that they are created this amazing bookmarking platform.</span>
            </h1>
            <div class="mb-16">
              <span class="block text-xl font-semibold text-white">Ethan Rauf</span>
              <span class="text-base text-gray-200">Founder of AIME Inc.</span>
            </div>
        </div>
        <div x-show="activeSlide == 2" class="visibility-item">
            <h1 class="font-heading tracking-tight text-3xl xs:text-4xl sm:text-5xl font-semibold text-white mb-16">
              <span>Lorem ipsum dolor sit amet,</span>
              <span class="inline-block ml-2 pb-px px-2 bg-yellowGreen-500 text-teal-900 rounded-lg">consectetur adipiscing</span>
              <span>elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</span>
            </h1>
            <div class="mb-16">
              <span class="block text-xl font-semibold text-white">Darrell Steward</span>
              <span class="text-base text-gray-200">Marketing Coordinator</span>
            </div>
        </div>
        <div x-show="activeSlide == 3" class="visibility-item">
            <h1 class="font-heading tracking-tight text-3xl xs:text-4xl sm:text-5xl font-semibold text-white mb-16">
              <span>Ut enim ad minim veniam,</span>
              <span class="inline-block ml-2 pb-px px-2 bg-yellowGreen-500 text-teal-900 rounded-lg">quis nostrud</span>
              <span>exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</span>
            </h1>
            <div class="mb-16">
              <span class="block text-xl font-semibold text-white">Jenny Wilson</span>
              <span class="text-base text-gray-200">Web Designer</span>
            </div>
        </div>
      <div class="flex justify-center items-center">
        <button x-on:click="activeSlide=1" class="inline-block pt-1.5 w-4 transform hover:scale-x-150 mr-2 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 1 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
        <button x-on:click="activeSlide=2" class="inline-block pt-1.5 w-4 mr-2 transform hover:scale-x-150 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 2 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
        <button x-on:click="activeSlide=3" class="inline-block pt-1.5 w-4 transform hover:scale-x-150 hover:bg-white transition duration-200 rounded-full" :class="activeSlide == 3 ? 'bg-white scale-x-150' : 'bg-gray-400'"></button>
      </div>
    </div>
  </div>
</section>