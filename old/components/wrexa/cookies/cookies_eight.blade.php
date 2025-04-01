<div class="fixed left-0 right-0 bottom-0 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="py-9 md:px-24 bg-gray-900">
    <div class="px-4 mx-auto">
      <div class="pt-10 pb-6 px-8 md:px-12 xl:px-24 bg-gray-800 rounded-2xl">
        <div class="flex flex-wrap items-end justify-between pb-6 border-b border-gray-700">
          <div class="w-full 2xl:w-7/12 mb-8 2xl:mb-0">
            <h3 class="font-heading text-3xl text-white mb-2">Cookies on this site</h3>
            <p class="text-sm font-light text-gray-500">By clicking accept, you agree to the storing of cookies on your device to enhance site navigation. Cookies are important to the proper functioning of a site....</p>
          </div>
          <div class="w-full 2xl:w-auto ml-auto"><a x-on:click.prevent="open=false" class="inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 sm:mr-5 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Accept All Cookies</a><a class="inline-block w-full sm:w-auto px-7 py-4 text-center font-medium border border-gray-500 hover:border-gray-400 text-white rounded" href="#">Settings</a></div>
        </div>
      </div>
    </div>
  </div>
</div>