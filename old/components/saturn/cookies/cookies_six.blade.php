<div class="fixed bottom-0 inset-x-0 z-50 overflow-hidden" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="relative py-18 bg-gray-900">
    <img class="absolute bottom-0 right-0" src="saturn-assets/images/cookies/cookies-dark-right.svg" alt="">
    <div class="relative container px-4 mx-auto">
      <div class="max-w-5xl mx-auto">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
            <h4 class="text-xl text-gray-50 font-semibold mb-4">Cookies on this site</h4>
            <p class="text-gray-400">
              <span>By clicking "Accept all" you consent to cookies being stored on your device to improve website navigation, analyze website usage and assist with our marketing efforts. View our</span>
              <a class="inline-block text-orange-900 hover:text-orange-700" href="#">Personal Data Policy</a>
              <span>for more information.</span>
            </p>
          </div>
          <div class="w-full lg:w-1/3 px-4">
            <div class="flex items-center lg:justify-end"><a class="inline-block mr-4 py-3 px-5 text-sm font-semibold text-orange-50 border border-gray-700 rounded-md hover:border-orange-900 transition duration-200" href="#">Manage Cookies</a><a x-on:click.prevent="open = false" class="inline-block py-3 px-5 text-sm font-semibold text-orange-50 hover:text-orange-900 bg-orange-900 hover:bg-orange-50 rounded-md transition duration-200" href="#">Accept all</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>