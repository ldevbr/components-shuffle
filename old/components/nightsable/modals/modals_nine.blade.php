<section x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-40 fixed top-0 left-0 flex items-center justify-center w-full h-full bg-black bg-opacity-30">
  <div class="p-4 max-w-3xl w-full">
    <div class="relative bg-blueGray-900 bg-opacity-30 overflow-hidden rounded-5xl">
      <div class="p-10">
        <div class="text-left">
          <h3 class="mb-4 text-3xl text-white font-medium tracking-3xl">Select plan</h3>
          <p class="mb-8 text-white">Update your credit card details</p>
        </div>
        <div class="flex flex-wrap -m-2 mb-8">
          <div class="w-full md:w-1/2 p-2">
            <div class="p-8 h-full bg-gradient-radial-dark border border-gray-900 border-opacity-30 rounded-5xl">
              <div class="flex flex-wrap items-center justify-between">
                <div class="w-auto">
                  <p class="mb-2 text-sm text-white font-medium">Team+</p>
                </div>
                <div class="w-auto">
                  <input type="radio" placeholder="">
                </div>
              </div>
              <p class="mb-4 text-white font-medium text-4xl">
                <span>$10</span>
                <span class="text-xs font-medium text-gray-300">/ month</span>
              </p>
              <ul>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Privacy control for rooms and murals</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Overage allowance</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">In-app chat and email support</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Monthly billing available</p>
                </li>
                <li class="flex items-center">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Priority support</p>
                </li>
              </ul>
            </div>
          </div>
          <div class="w-full md:w-1/2 p-2">
            <div class="p-8 h-full bg-gradient-radial-dark border border-gray-900 border-opacity-30 rounded-5xl">
              <div class="flex flex-wrap items-center justify-between">
                <div class="w-auto">
                  <p class="mb-2 text-sm text-white font-medium">Business plan</p>
                </div>
                <div class="w-auto">
                  <input type="radio" placeholder="">
                </div>
              </div>
              <p class="mb-4 text-white font-medium text-4xl">
                <span>$40</span>
                <span class="text-xs font-medium text-gray-300">/ month</span>
              </p>
              <ul>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Privacy control for rooms and murals</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Overage allowance</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">In-app chat and email support</p>
                </li>
                <li class="flex items-center mb-4">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Monthly billing available</p>
                </li>
                <li class="flex items-center">
                  <div class="flex items-center justify-center w-3.5 h-3.5 mr-3 border border-green-400 rounded-full">
                    <img src="nightsable-assets/images/modals/check2.svg" alt="">
                  </div>
                  <p class="text-sm text-white">Priority support</p>
                </li>
              </ul>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap -m-2">
          <div class="w-auto p-2"><a class="inline-block px-14 py-4 text-white hover:text-black font-medium tracking-2xl hover:bg-green-400 border-2 border-white focus:border-green-400 focus:border-opacity-40 hover:border-green-400 focus:ring-4 focus:ring-green-400 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Cancel</a></div>
          <div class="w-auto p-2"><a class="inline-block px-14 py-4 font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Select plan</a></div>
        </div>
      </div>
      <a x-on:click.prevent="modal = false" class="absolute top-10 right-10" href="#">
        <img src="nightsable-assets/images/modals/close-icon.png">
      </a>
    </div>
  </div>
</section>