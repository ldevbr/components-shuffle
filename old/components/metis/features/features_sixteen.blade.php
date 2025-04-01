<section class="py-20" x-data="{ activeSlide: 1 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:flex-nowrap">
      <div class="flex lg:flex-col w-full lg:w-auto justify-center items-center mb-2 lg:mr-16">
        <button class="inline-block rounded-full bg-blue-600 h-2 w-2 mb-2" :class="{ 'bg-blueGray-200': activeSlide != 1, 'bg-blue-600': activeSlide == 1 }" x-on:click="activeSlide=1"></button>
        <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2 mb-2" :class="{ 'bg-blueGray-200': activeSlide != 2, 'bg-blue-600': activeSlide == 2 }" x-on:click="activeSlide=2"></button>
        <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2" :class="{ 'bg-blueGray-200': activeSlide != 3, 'bg-blue-600': activeSlide == 3 }" x-on:click="activeSlide=3"></button>
      </div>
      <div class="flex flex-wrap lg:max-w-sm mx-auto">
        <div class="w-1/2 md:w-1/3 lg:w-full mb-4" :class="{ 'opacity-50': activeSlide!=1 }">
          <div class="pt-10 pb-8 px-6 bg-white text-center rounded shadow" :class="{ 'shadow': activeSlide==1 }">
            <svg class="w-10 h-10 mx-auto mb-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
            </svg>
            <h3 class="mb-2 font-bold font-heading">Category Example</h3>
            <p class="text-sm text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
          </div>
        </div>
        <div class="w-1/2 md:w-1/3 lg:w-full mb-4" :class="{ 'opacity-50': activeSlide!=2 }">
          <div class="pt-10 pb-8 px-6 bg-white text-center rounded" :class="{ 'shadow': activeSlide==2 }">
            <svg class="w-10 h-10 mx-auto mb-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"></path>
            </svg>
            <h3 class="mb-2 font-bold font-heading">Category Example</h3>
            <p class="text-sm text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
          </div>
        </div>
        <div class="w-full md:w-1/3 lg:w-full mb-4" :class="{ 'opacity-50': activeSlide!=3 }">
          <div class="pt-10 pb-8 px-6 bg-white text-center rounded" :class="{ 'shadow': activeSlide==3 }">
            <svg class="w-10 h-10 mx-auto mb-4 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"></path>
            </svg>
            <h3 class="mb-2 font-bold font-heading">Category Example</h3>
            <p class="text-sm text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipisicing elit.</p>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-auto">
        <div class="py-6 lg:pl-32">
          <div class="mb-4">
            <span class="text-xs py-1 px-3 text-blue-600 font-semibold bg-blue-50 rounded-xl">Lorem ipsum</span>
            <h2 class="text-4xl mt-3 font-bold font-heading">Key Features</h2>
          </div>
          <div class="flex items-start py-4">
            <div class="w-8 mr-5 text-blue-500">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
              </svg>
            </div>
            <div>
              <h3 class="mb-2 text-xl font-semibold font-heading">Easy to customize</h3>
              <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veritatis expedita animi.</p>
            </div>
          </div>
          <div class="flex items-start py-4">
            <div class="w-8 mr-5 text-blue-500">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z"></path>
              </svg>
            </div>
            <div>
              <h3 class="mb-2 text-xl font-semibold font-heading">Flexible software</h3>
              <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veritatis expedita animi.</p>
            </div>
          </div>
          <div class="flex items-start py-4">
            <div class="w-8 mr-5 text-blue-500">
              <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
              </svg>
            </div>
            <div>
              <h3 class="mb-2 text-xl font-semibold font-heading">Best access for all of the resources</h3>
              <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Veritatis expedita animi.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>