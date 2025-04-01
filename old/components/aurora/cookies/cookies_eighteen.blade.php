<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full py-8">
  <div class="max-w-6xl px-4 xl:px-0 mx-auto">
    <div class="p-6 bg-radial-dark-green rounded-xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full md:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="max-w-xl">
            <p class="text-gray-200 mb-4">We use technologies such as cookies, to process information about you and your devices to operate, analyze, and improve this site.</p>
            <a class="inline-block text-sm text-white hover:text-gray-900 font-semibold" href="#">Cookie Policy</a>
          </div>
        </div>
        <div class="w-full md:w-4/12 px-4 text-right">
          <a x-on:click.prevent="modal = false" class="flex xs:inline-flex justify-center items-center h-12 px-5 text-center text-base text-white bg-white bg-opacity-20 hover:bg-opacity-30 border border-white border-opacity-20 font-semibold rounded-lg" href="#">
            <span>Good to know</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>