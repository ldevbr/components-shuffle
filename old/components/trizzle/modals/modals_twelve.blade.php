<div x-data="{ activeSlide: 1, slideCount: 6 }" class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto">
  <div class="max-w-xl w-full mx-auto p-6 bg-gray-500 rounded-xl">
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="mb-8 whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Welcome to your dashboard</h4>
                  <p class="text-gray-300 font-medium leading-6">We’re glad to have you onboard. Here are some quick tips to get you up and running.</p>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Navigating Your Dashboard: Your Essential Guide to Success</h4>
                  <p class="text-gray-300 font-medium leading-6">Unlocking the Power Within - A Quickstart Handbook for New Users</p>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Embark on Your Dashboard Journey: A Beginner's Manual</h4>
                  <p class="text-gray-300 font-medium leading-6">Maximize Your Potential with These Proven Strategies</p>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Your Dashboard Primer: Essential Insights for Newcomers</h4>
                  <p class="text-gray-300 font-medium leading-6">Accelerate Your Progress with These Insider Tips</p>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Mastering Your Dashboard: The Ultimate Starter Kit</h4>
                  <p class="text-gray-300 font-medium leading-6">Hit the Ground Running with These Expert Recommendations</p>
                </div>
            </div>
            <div class="visibility-item inline-block w-full whitespace-normal">
                <img class="block w-full mb-8" src="trizzle-assets/images/placeholder-modal-dashboard.png" alt="">
                <div class="max-w-sm mx-auto mb-6 text-center">
                  <h4 class="text-2xl font-semibold text-gray-100 mb-4">Welcome to Your Control Center: Your Quick Guide to Getting Started</h4>
                  <p class="text-gray-300 font-medium leading-6">Harnessing the Full Potential of Your Dashboard - Tips and Tricks Inside</p>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center mb-8">
      <button x-on:click="activeSlide = 1" :class="{'bg-blue-600': activeSlide == 1, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 1}" class="inline-block w-3 h-3 mr-3 rounded-full bg-blue-600"></button>
      <button x-on:click="activeSlide = 2" :class="{'bg-blue-600': activeSlide == 2, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 2}" class="inline-block w-3 h-3 mr-3 rounded-full bg-gray-600 hover:bg-gray-700"></button>
      <button x-on:click="activeSlide = 3" :class="{'bg-blue-600': activeSlide == 3, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 3}" class="inline-block w-3 h-3 mr-3 rounded-full bg-gray-600 hover:bg-gray-700"></button>
      <button x-on:click="activeSlide = 4" :class="{'bg-blue-600': activeSlide == 4, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 4}" class="inline-block w-3 h-3 mr-3 rounded-full bg-gray-600 hover:bg-gray-700"></button>
      <button x-on:click="activeSlide = 5" :class="{'bg-blue-600': activeSlide == 5, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 5}" class="inline-block w-3 h-3 mr-3 rounded-full bg-gray-600 hover:bg-gray-700"></button>
      <button x-on:click="activeSlide = 6" :class="{'bg-blue-600': activeSlide == 6, 'bg-gray-600 hover:bg-gray-700': activeSlide !== 6}" class="inline-block w-3 h-3 rounded-full bg-gray-600 hover:bg-gray-700"></button>
    </div>
    <div class="flex flex-wrap -mx-3">
      <div class="w-full sm:w-1/2 px-3 mb-2 sm:mb-0"><a class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-gray-200 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Skip</a></div>
      <div class="w-full sm:w-1/2 px-3"><a x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Next</a></div>
    </div>
  </div>
</div>