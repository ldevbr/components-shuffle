<div class="fixed bottom-0 inset-x-0 py-12 z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl mx-auto">
      <div class="relative py-10 px-8 xl:px-16 bg-gray-900 rounded-lg">
        <div class="absolute top-0 left-0 -mt-3 ml-16 w-8 h-8 bg-gray-900 transform rotate-45 rounded-sm"></div>
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
            <p class="max-w-2xl text-gray-400">
              <span>By clicking "Accept all" you consent to cookies being stored on your device to improve website navigation, analyze website usage and assist with our marketing efforts. View our</span>
              <a class="inline-block text-orange-900 hover:text-orange-700" href="#">Personal Data Policy</a>
              <span>for more information.</span>
            </p>
          </div>
          <div class="w-full lg:w-1/3 px-4">
            <div class="flex items-center lg:justify-end"><a x-on:click.prevent="open = false" class="inline-block mr-4 py-3 px-5 text-sm font-semibold text-orange-50 border border-gray-700 rounded-md hover:border-orange-900 transition duration-200" href="#">Decline</a><a class="inline-block py-3 px-5 text-sm font-semibold text-orange-50 hover:text-orange-900 bg-orange-900 hover:bg-orange-50 rounded-md transition duration-200" href="#">Accept all cookies</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>