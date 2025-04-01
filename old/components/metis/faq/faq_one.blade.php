<section class="pt-12 pb-20 lg:bg-contain bg-top bg-no-repeat" style="background-image: url('metis-assets/backgrounds/intersect.svg');">
  <div class="container px-4 mx-auto">
    <img class="mx-auto sm:max-w-sm mb-10" src="metis-assets/illustrations/hardworking-man.png" alt="">
    <form class="flex justify-center max-w-3xl mx-auto mb-16">
      <input class="w-2/3 p-4 text-xs placeholder-blueGray-800 font-bold font-heading bg-white focus:border-gray-500 focus:outline-none rounded-l" placeholder="Search, find any question you want to ask...">
      <button class="pr-4 rounded-r bg-white text-blue-600">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
        </svg>
      </button>
    </form>
    <div class="flex flex-wrap justify-between -mx-3 mb-12">
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-6 bg-white rounded shadow">
          <h4 class="mb-3 font-bold font-heading">Category 1</h4>
          <ul class="list-disc list-inside text-xs text-blueGray-400">
            <li class="mb-2">Lorem ipsum dolor sit amet</li>
            <li class="mb-2">Maecenas efficitur pharetra urna, eget ullamcorper neque gravida quis</li>
            <li class="mb-2">Sed lorem ante</li>
            <li>Ullamcorper neque gravida quis</li>
          </ul>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-6 bg-white rounded shadow">
          <h4 class="mb-3 font-bold font-heading">Category 2</h4>
          <ul class="list-disc list-inside text-xs text-blueGray-400">
            <li class="mb-2">Lorem ipsum dolor sit amet</li>
            <li class="mb-2">Maecenas efficitur pharetra urna, eget ullamcorper neque gravida quis</li>
            <li class="mb-2">Sed lorem ante</li>
            <li>Ullamcorper neque gravida quis</li>
          </ul>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-6 bg-white rounded shadow">
          <h4 class="mb-3 font-bold font-heading">Category 3</h4>
          <ul class="list-disc list-inside text-xs text-blueGray-400">
            <li class="mb-2">Lorem ipsum dolor sit amet</li>
            <li class="mb-2">Maecenas efficitur pharetra urna, eget ullamcorper neque gravida quis</li>
            <li class="mb-2">Sed lorem ante</li>
            <li>Ullamcorper neque gravida quis</li>
          </ul>
        </div>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/4 px-3 mb-6">
        <div class="p-6 bg-white rounded shadow">
          <h4 class="mb-3 font-bold font-heading">Category 4</h4>
          <ul class="list-disc list-inside text-xs text-blueGray-400">
            <li class="mb-2">Lorem ipsum dolor sit amet</li>
            <li class="mb-2">Maecenas efficitur pharetra urna, eget ullamcorper neque gravida quis</li>
            <li class="mb-2">Sed lorem ante</li>
            <li>Ullamcorper neque gravida quis</li>
          </ul>
        </div>
      </div>
    </div>
    <div class="max-w-4xl mx-auto">
      <ul class="space-y-8">
        <li x-data="{ accordion: false }">
          <button class="w-full flex justify-between items-center text-left font-bold font-heading" x-on:click="accordion = !accordion" :class="{ 'text-blue-600 hover:text-blue-700': accordion, 'hover:text-blueGray-700': !accordion }">
            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit?</span>
            <span :class="{'rotate-90 text-blueGray-500': accordion, 'rotate-0 text-blueGray-300': !accordion }" class="inline-block transform">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </span>
          </button>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
              <p class="mt-2 text-blueGray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
          </div>
        </li>
        <li x-data="{ accordion: false }">
        <button class="w-full flex justify-between items-center text-left font-bold font-heading" x-on:click="accordion = !accordion" :class="{ 'text-blue-600 hover:text-blue-700': accordion, 'hover:text-blueGray-700': !accordion }">
            <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit?</span>
            <span :class="{'rotate-90 text-blueGray-500': accordion, 'rotate-0 text-blueGray-300': !accordion }" class="inline-block transform">
                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </span>
          </button>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
              <p class="mt-2 text-blueGray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
          </div>
        </li>
        <li x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading" x-on:click="accordion = !accordion" :class="{ 'text-blue-600 hover:text-blue-700': accordion, 'hover:text-blueGray-700': !accordion }">
                <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit?</span>
                <span :class="{'rotate-90 text-blueGray-500': accordion, 'rotate-0 text-blueGray-300': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
              </button>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-blueGray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
              </div>
        </li>
        <li x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading" x-on:click="accordion = !accordion" :class="{ 'text-blue-600 hover:text-blue-700': accordion, 'hover:text-blueGray-700': !accordion }">
                <span>Lorem ipsum dolor sit amet, consectetur adipiscing elit?</span>
                <span :class="{'rotate-90 text-blueGray-500': accordion, 'rotate-0 text-blueGray-300': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-2 text-blueGray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
        </li>
      </ul>
    </div>
  </div>
</section>