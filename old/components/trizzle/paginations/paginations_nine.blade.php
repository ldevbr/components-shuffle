<section x-data="{ inc: 10, show: 10, min: 10, max: 20 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="px-5 py-6 bg-gray-500 rounded-xl">
      <div class="flex flex-wrap items-center justify-between -m-2">
        <div class="w-full sm:w-auto p-2">
          <p class="text-sm font-medium text-gray-400">
            <span>Showing</span>
            <span x-text="inc > show ? inc - show : 1" class="text-gray-200">1</span>
            <span>to</span>
            <span x-text="inc" class="text-gray-200">10</span>
            <span x-text="'of ' + max + ' results'">of 20 results</span>
          </p>
        </div>
        <div class="w-full sm:w-auto p-2">
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-full sm:w-auto"><a x-on:click.prevent="inc > min ? inc -= show : min" class="inline-block w-full sm:w-auto py-2 px-4 mb-2 mr-3 text-xs text-center font-semibold leading-normal text-gray-400 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Previous</a></div>
            <div class="w-full sm:w-auto"><a x-on:click.prevent="inc < max ? inc += show : max" class="inline-block w-full sm:w-auto py-2 px-4 mb-2 text-xs text-center font-semibold leading-normal text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Next</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>