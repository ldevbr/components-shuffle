<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full py-8">
  <div class="max-w-6xl px-4 xl:px-0 mx-auto">
    <div class="p-6 bg-white rounded-xl border-2 border-gray-100 shadow-4xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full md:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="max-w-xl">
            <p class="text-gray-500 mb-4">We use technologies such as cookies, to process information about you and your devices to operate, analyze, and improve this site.</p>
            <a class="inline-block text-sm text-gray-500 hover:text-gray-900 font-semibold" href="#">Cookie Policy</a>
          </div>
        </div>
        <div class="w-full md:w-4/12 px-4 text-right"><a x-on:click.prevent="modal = false" class="flex xs:inline-flex items-center justify-center h-12 px-5 text-center text-base text-gray-700 hover:text-yellowGreen-700 font-semibold border border-gray-200 hover:border-yellowGreen-600 shadow-sm hover:shadow-none rounded-lg transition duration-200" href="#">Good to know</a></div>
      </div>
    </div>
  </div>
</div>