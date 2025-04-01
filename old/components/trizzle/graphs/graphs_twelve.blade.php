<section class="py-3">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-gray-500 rounded-xl">
      <div class="flex flex-wrap -mx-4 -mb-4 justify-between items-center">
        <div class="w-auto px-4 mb-4">
          <h4 class="text-gray-100 font-bold tracking-wide">Latest Sales</h4>
        </div>
        <div class="w-auto px-4 mb-4">
          <div class="flex items-center">
            <div class="mr-4">
              <span class="inline-block w-2 h-2 mr-1 bg-blue-500 rounded-full"></span>
              <span class="text-xs text-gray-300">This year</span>
            </div>
            <div class="mr-6">
              <span class="inline-block w-2 h-2 mr-1 bg-purple-500 rounded-full"></span>
              <span class="text-xs text-gray-300">Last year</span>
            </div>
            <div class="relative inline-block bg-gray-600 rounded-xl">
              <select class="relative py-3 pl-2 pr-6 cursor-pointer bg-transparent text-xs text-gray-400 font-semibold appearance-none outline-none" style="z-index: 1;" name="" id="">
                <option class="bg-gray-600" value="1">Last 7 days</option>
                <option class="bg-gray-600" value="2">Last Month</option>
              </select>
              <span class="absolute top-1/2 right-0 mr-2 transform -translate-y-1/2" style="z-index: 0;">
                <svg width="10" height="7" viewBox="0 0 10 7" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M1 1.5L5 5.5L9 1.5" stroke="#3D485B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
            </div>
          </div>
        </div>
      </div>
      <div class="chart mt-8 mb-3" data-type="columns-thin" data-variant="two" style="min-height: 200px;"></div>
    </div>
  </div>
</section>