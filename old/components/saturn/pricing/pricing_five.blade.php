<section x-data="{ toggle: true }" class="relative py-20 overflow-hidden bg-gray-50">
  <img class="absolute top-0 right-0 -mr-32 md:-mr-0" src="saturn-assets/images/pricing/circle-star.png" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto mb-24 text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl font-bold text-gray-900 mb-8">
        <span>Choose a plan for a more</span>
        <span class="font-serif italic">advanced</span>
        <span>business</span>
      </h1>
      <div class="flex items-center justify-center">
        <div x-on:click="toggle = !toggle" class="relative inline-flex p-1 w-12 h-7 items-center justify-end bg-gray-100 rounded-full">
          <span :class="{'left-1/2': toggle}" class="absolute left-1 w-5 h-5 bg-orange-900 rounded-full transition-all duration-500"></span>
        </div>
        <span x-show="!toggle" class="ml-3 text-xl text-gray-900">Monthly pricing (save 20%)</span>
        <span x-show="toggle" class="visibility-item ml-3 text-xl text-gray-900">Annual pricing (save 20%)</span>
      </div>
    </div>
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 lg:pt-16 mb-8 lg:mb-0">
          <div class="max-w-sm mx-auto p-10 bg-gray-50 border border-gray-100 rounded-3xl">
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-gray-100 rounded-full">
              <img src="saturn-assets/images/pricing/icon1.svg" alt="">
            </div>
            <span class="block text-2xl font-semibold text-gray-900 mb-2">Starter</span>
            <p class="text-gray-500 mb-6">Simply dummy text of the printing and typesetting industry.</p>
            <span class="flex items-end">
              <span x-show="!toggle" class="text-5xl font-extrabold text-gray-900 leading-none">$100</span>
              <span x-show="!toggle" class="text-gray-400">/month</span>
              <span x-show="toggle" class="visibility-item text-5xl font-extrabold text-gray-900 leading-none">$200</span>
              <span x-show="toggle" class="visibility-item text-gray-400">/year</span>
            </span>
            <div class="mt-6">
              <span class="block font-bold mb-4">What's included:</span>
              <ul class="mb-10">
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Unlimited Upload</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Advanced Statistic</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Profile Badge</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Access to the community</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">Component Library</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">All limited links</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">Own analytics platform</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">Chat support</span>
                </li>
              </ul>
              <a class="relative group inline-block py-4 px-7 text-sm text-center text-orange-900 hover:text-orange-50 font-semibold border border-gray-200 rounded-full overflow-hidden transition duration-200" href="#">
                <div class="absolute top-0 right-full w-full h-full bg-gray-900 transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
                <span class="relative">Choose Plan</span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="max-w-sm mx-auto p-10 bg-gray-900 rounded-3xl">
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-orange-900 rounded-full">
              <img src="saturn-assets/images/pricing/icon3.svg" alt="">
            </div>
            <span class="block text-2xl font-semibold text-white mb-2">Popular</span>
            <p class="text-gray-500 mb-6">Simply dummy text of the printing and typesetting industry.</p>
            <span class="flex items-end">
              <span x-show="!toggle" class="text-5xl font-extrabold text-white leading-none">$1400</span>
              <span x-show="!toggle" class="text-gray-50">/month</span>
              <span x-show="toggle" class="visibility-item text-5xl font-extrabold text-white leading-none">$2800</span>
              <span x-show="toggle" class="visibility-item text-gray-50">/year</span>
            </span>
            <div class="mt-6">
              <span class="block text-white font-bold mb-4">What's included:</span>
              <ul class="mb-10">
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-white">Unlimited Upload</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-white">Advanced Statistic</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-white">Profile Badge</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-white">Access to the community</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">History of all Liked Photos</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-white">Directory Listing</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">Customize Your Profile</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                  <span class="ml-2 text-sm text-gray-500 line-through">Display Your Workshops</span>
                </li>
              </ul>
              <a class="relative group inline-block py-4 px-7 text-sm text-center text-orange-50 hover:text-orange-900 font-semibold bg-orange-900 rounded-full overflow-hidden transition duration-200" href="#">
                <div class="absolute top-0 right-full w-full h-full bg-white transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
                <span class="relative">Choose Plan</span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 lg:pt-16">
          <div class="max-w-sm mx-auto p-10 bg-gray-50 border border-gray-100 rounded-3xl">
            <div class="flex mb-4 items-center justify-center w-10 h-10 bg-gray-100 rounded-full">
              <img src="saturn-assets/images/pricing/icon2.svg" alt="">
            </div>
            <span class="block text-2xl font-semibold text-gray-900 mb-2">Enterprise</span>
            <p class="text-gray-500 mb-6">Simply dummy text of the printing and typesetting industry.</p>
            <span class="flex items-end">
              <span x-show="!toggle" class="text-5xl font-extrabold text-gray-900 leading-none">$2100</span>
              <span x-show="!toggle" class="text-gray-400">/month</span>
              <span x-show="toggle" class="visibility-item text-5xl font-extrabold text-gray-900 leading-none">$4200</span>
              <span x-show="toggle" class="visibility-item text-gray-400">/year</span>
            </span>
            <div class="mt-6">
              <span class="block font-bold mb-4">What's included:</span>
              <ul class="mb-10">
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Unlimited Upload</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Advanced Statistic</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Profile Badge</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Access to the community</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">History of all Liked Photos</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Directory Listing</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Customize Your Profile</span>
                </li>
                <li class="flex mb-6 items-center">
                  <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                  <span class="ml-2 text-sm text-gray-900">Display Your Workshops</span>
                </li>
              </ul>
              <a class="relative group inline-block py-4 px-7 text-sm text-center text-orange-900 hover:text-orange-50 font-semibold border border-gray-200 rounded-full overflow-hidden transition duration-200" href="#">
                <div class="absolute top-0 right-full w-full h-full bg-gray-900 transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
                <span class="relative">Choose Plan</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>