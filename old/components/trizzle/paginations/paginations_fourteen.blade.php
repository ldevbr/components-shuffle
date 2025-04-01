<section x-data="{ inc: 10, show: 10, min: 10, max: 20 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="px-5 py-6 bg-gray-500 rounded-xl">
      <div class="flex flex-wrap items-center">
        <div class="w-full sm:w-1/2 md:w-auto mb-6 md:mb-0">
          <div x-data="{ toggle: false }" class="flex items-center gap-2">
            <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
              <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
              <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
            </button>
            <span class="text-sm text-gray-200 font-medium">Dense</span>
          </div>
        </div>
        <div class="w-full sm:w-1/2 md:w-auto ml-auto mb-6 md:mb-0 md:mr-6">
          <div class="flex items-center justify-end ml-auto">
            <div class="sm:mr-8">
              <span class="text-sm text-gray-400 font-medium">Rows per page</span>
              <select class="text-sm text-gray-200 font-medium bg-transparent outline-none" name="" id="">
                <option value="">1</option>
              </select>
            </div>
            <span x-text="(inc > show ? inc - show : 1) + '-' + inc + ' of ' + max" class="hidden sm:inline text-sm text-gray-400 font-medium">1-10 of 50</span>
          </div>
        </div>
        <div class="w-full md:w-auto">
          <div class="flex items-center justify-end">
            <a x-on:click.prevent="inc > min ? inc -= show : min" class="inline-flex items-center justify-center w-12 h-8 mr-2 text-gray-300 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">
              <svg width="6" height="8" viewBox="0 0 6 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.52655 4.00001L4.88655 1.64001C5.01072 1.5151 5.08041 1.34613 5.08041 1.17001C5.08041 0.993883 5.01072 0.824915 4.88655 0.700006C4.82457 0.637521 4.75084 0.587925 4.6696 0.554079C4.58836 0.520233 4.50122 0.502808 4.41321 0.502808C4.32521 0.502808 4.23807 0.520233 4.15683 0.554079C4.07559 0.587925 4.00186 0.637521 3.93988 0.700006L1.11321 3.52667C1.05073 3.58865 1.00113 3.66238 0.967287 3.74362C0.933441 3.82486 0.916016 3.912 0.916016 4.00001C0.916016 4.08801 0.933441 4.17515 0.967287 4.25639C1.00113 4.33763 1.05073 4.41136 1.11321 4.47334L3.93988 7.33334C4.00217 7.39513 4.07605 7.44401 4.15728 7.47719C4.2385 7.51036 4.32548 7.52718 4.41321 7.52667C4.50095 7.52718 4.58793 7.51036 4.66915 7.47719C4.75038 7.44401 4.82425 7.39513 4.88655 7.33334C5.01072 7.20843 5.08041 7.03946 5.08041 6.86334C5.08041 6.68722 5.01072 6.51825 4.88655 6.39334L2.52655 4.00001Z" fill="#919EB0"></path>
              </svg>
            </a>
            <a x-on:click.prevent="inc < max ? inc += show : max" class="inline-flex items-center justify-center w-12 h-8 text-gray-300 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">
              <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.36015 4.52667L1.58682 0.760004C1.52484 0.697518 1.45111 0.647922 1.36987 0.614077C1.28863 0.580231 1.20149 0.562805 1.11348 0.562805C1.02548 0.562805 0.938339 0.580231 0.8571 0.614077C0.77586 0.647922 0.702126 0.697518 0.640151 0.760004C0.515983 0.884912 0.446289 1.05388 0.446289 1.23C0.446289 1.40613 0.515983 1.5751 0.640151 1.7L3.94015 5.03334L0.640151 8.33334C0.515983 8.45824 0.446289 8.62721 0.446289 8.80334C0.446289 8.97946 0.515983 9.14843 0.640151 9.27334C0.701894 9.33633 0.775524 9.38644 0.856774 9.42077C0.938024 9.4551 1.02528 9.47297 1.11348 9.47334C1.20169 9.47297 1.28894 9.4551 1.37019 9.42077C1.45144 9.38644 1.52507 9.33633 1.58682 9.27334L5.36015 5.50667C5.42782 5.44424 5.48183 5.36847 5.51876 5.28414C5.5557 5.19981 5.57477 5.10874 5.57477 5.01667C5.57477 4.9246 5.5557 4.83353 5.51876 4.7492C5.48183 4.66487 5.42782 4.5891 5.36015 4.52667Z" fill="#F4F6FF"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>