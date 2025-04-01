<section x-data="{ toggle: true }" class="py-24 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-2xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading mb-8 text-7xl lg:text-8xl text-white tracking-7xl lg:tracking-8xl">Compare our plans</h2>
      <p class="mb-12 text-gray-300 max-w-sm mx-auto">Nightsable is a strategic branding agency focused on brand creation, rebrands, and brand</p>
      <div x-on:click="toggle = !toggle" class="relative p-1 max-w-max mx-auto bg-gradient-radial-dark-light rounded-full">
        <input class="opacity-0 absolute top-0 left-0 z-10 w-full h-full" type="checkbox">
        <div class="flex flex-wrap items-center">
          <div class="relative w-full sm:w-auto">
            <a :class="{'text-black bg-white': toggle, 'text-gray-300': !toggle}" class="block py-5 px-9 text-center text-black bg-white focus:ring-4 focus:ring-white focus:ring-opacity-40 font-medium rounded-full transition-all duration-200" href="#">Monthly billing</a>
          </div>
          <div class="relative flex-1">
            <a :class="{'bg-white': !toggle }" class="flex flex-wrap items-center justify-center py-3.5 px-9 text-center rounded-full transition-all duration-200" href="#">
              <p :class="{'text-black': !toggle, 'text-gray-300': toggle}" class="mr-2.5 text-gray-300 font-medium">Annual billing</p>
              <span class="px-3 py-1.5 text-sm font-medium text-center text-green-400 uppercase border border-green-400 rounded-full">Save 20%</span>
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="relative px-8 pt-12 pb-12 h-full bg-gradient-radial-dark border-2 border-gray-900 border-opacity-30 overflow-hidden rounded-5xl">
          <p class="mb-2 text-lg text-white font-light">Basic</p>
          <p class="mb-6 text-gray-300">During this phase the design is developed to meet the required technical standards to</p>
          <p class="mb-4 text-white font-medium text-5xl">
            <span :class="{ 'hidden': !toggle }">$10</span>
            <span :class="{ 'hidden': !toggle }" class="text-base font-medium text-gray-300">/ month</span>
            <span :class="{ 'hidden': toggle }" class="hidden">$20</span>
            <span :class="{ 'hidden': toggle }" class="hidden text-base font-medium text-gray-300">/ year</span>
          </p>
          <p class="mb-6 text-xs text-gray-300 font-light uppercase">What's includes</p>
          <ul class="mb-10">
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Core engagement survey</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Topic-based assessments</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Custom topic-based assessments</p>
            </li>
            <li class="flex items-center">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Filterable heatmap &amp; analytics</p>
            </li>
          </ul>
          <a class="relative z-10 block px-14 py-4 text-center font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Start now</a>
          <img class="absolute bottom-0 right-0" src="nightsable-assets/images/pricing/shadow.svg" alt="">
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 p-4">
        <div class="relative px-8 pt-12 pb-12 h-full bg-gradient-radial-dark border-2 border-gray-900 border-opacity-30 overflow-hidden rounded-5xl">
          <p class="mb-2 text-lg text-white font-light">Business plan</p>
          <p class="mb-6 text-gray-300">During this phase the design is developed to meet the required technical standards to</p>
          <p class="mb-4 text-white font-medium text-5xl">
            <span :class="{ 'hidden': !toggle }">$25</span>
            <span :class="{ 'hidden': !toggle }" class="text-base font-medium text-gray-300">/ month</span>
            <span :class="{ 'hidden': toggle }" class="hidden">$50</span>
            <span :class="{ 'hidden': toggle }" class="hidden text-base font-medium text-gray-300">/ year</span>
          </p>
          <p class="mb-6 text-xs text-gray-300 font-light uppercase">What's includes</p>
          <ul class="mb-10">
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Core engagement survey</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Topic-based assessments</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Custom topic-based assessments</p>
            </li>
            <li class="flex items-center">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Filterable heatmap &amp; analytics</p>
            </li>
          </ul>
          <a class="relative z-10 block px-14 py-4 text-center font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Start now</a>
          <img class="absolute bottom-0 right-0" src="nightsable-assets/images/pricing/shadow.svg" alt="">
        </div>
      </div>
      <div class="w-full lg:w-1/3 p-4">
        <div class="relative px-8 pt-12 pb-12 h-full bg-gradient-radial-dark border-2 border-gray-900 border-opacity-30 overflow-hidden rounded-5xl">
          <p class="mb-2 text-lg text-white font-light">Premium</p>
          <p class="mb-6 text-gray-300">During this phase the design is developed to meet the required technical standards to</p>
          <p class="mb-4 text-white font-medium text-5xl">
            <span :class="{ 'hidden': !toggle }">$50</span>
            <span :class="{ 'hidden': !toggle }" class="text-base font-medium text-gray-300">/ month</span>
            <span :class="{ 'hidden': toggle }" class="hidden">$100</span>
            <span :class="{ 'hidden': toggle }" class="hidden text-base font-medium text-gray-300">/ year</span>
          </p>
          <p class="mb-6 text-xs text-gray-300 font-light uppercase">What's includes</p>
          <ul class="mb-10">
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Core engagement survey</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Topic-based assessments</p>
            </li>
            <li class="flex items-center mb-4">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Custom topic-based assessments</p>
            </li>
            <li class="flex items-center">
              <div class="flex items-center justify-center w-5 h-5 mr-4 border border-green-400 rounded-full">
                <img src="nightsable-assets/images/modals/check.svg" alt="">
              </div>
              <p class="text-white">Filterable heatmap &amp; analytics</p>
            </li>
          </ul>
          <a class="relative z-10 block px-14 py-4 text-center font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Start now</a>
          <img class="absolute bottom-0 right-0" src="nightsable-assets/images/pricing/shadow.svg" alt="">
        </div>
      </div>
    </div>
  </div>
</section>