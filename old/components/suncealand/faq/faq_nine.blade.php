<section class="py-20 bg-yellowGray-500">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full lg:w-2/3 px-4 mb-20 md:mb-32">
        <div class="max-w-xl mx-auto lg:mx-0">
          <div class="max-w-md">
            <div class="inline-flex px-5 py-2 items-center mb-8 bg-purple-50 rounded-full">
              <span class="block w-2 h-2 mr-2 rounded-full bg-blue-500"></span>
              <span class="uppercase text-sm font-medium tracking-tight">HELP CENTER</span>
            </div>
            <h1 class="text-5xl sm:text-7xl md:text-8xl font-heading font-semibold mb-18">How can we help you</h1>
            <p class="text-2xl mb-22">We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
          </div>
          <div class="flex flex-wrap -mx-4 items-center">
            <div class="relative w-full sm:w-2/3 px-4 mb-5 sm:mb-0">
              <span class="absolute top-1/2 left-0 ml-8 transform -translate-y-1/2">
                <svg width="23" height="21" viewBox="0 0 23 21" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="10" cy="10" r="9" stroke="#04082F" stroke-width="2"></circle><rect x="16" y="15.4141" width="2" height="7.1336" rx="1" transform="rotate(-45 16 15.4141)" fill="#04082F"></rect></svg>
              </span>
              <input class="h-17 w-full pl-20 pr-4 py-4 bg-white rounded-xl text-lg font-semibold placeholder-blueGray-900" type="search" placeholder="Search a question">
            </div>
            <div class="w-full sm:w-1/3 px-4">
              <button class="group relative inline-block h-16 w-full sm:w-40 bg-blueGray-900 rounded" type="submit">
                <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                  <div class="flex h-full w-full items-center justify-center bg-blue-500 border-2 border-blueGray-900 rounded">
                    <span class="text-base font-semibold uppercase">Search</span>
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-20 md:mb-32">
        <img class="h-166 lg:h-auto w-full mx-auto lg:mr-0 max-w-xl lg:max-w-md rounded-4xl" src="suncealand-assets/images/laptop-on-table-photo.png" alt="">
      </div>
      <div class="w-full px-4">
        <div class="max-w-xl mx-auto lg:mx-0 lg:max-w-2xl xl:max-w-3xl">
          <h3 class="text-5xl font-heading font-semibold mb-20">General questions</h3>
          <button class="group block mb-6 w-full text-left pb-5 border-b border-yellowGray-600" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                <h4 class="relative inline-block text-3xl font-medium">
                  <span class="relative z-10">Can I change my plan later?</span>
                  <div class="hidden group-hover:block absolute bottom-0 left-0 mb-2 h-2 w-full bg-blue-500"></div>
                </h4>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg">Record your audio and upload it to Suncealand. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-14 h-14 items-center justify-center bg-white border-2 border-black rounded-full">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="#04082F"></path>
                    </svg>
                </span>
              </div>
            </div>
          </button>
          <button class="group block mb-6 w-full text-left pb-5 border-b border-yellowGray-600" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                <h4 class="relative inline-block text-3xl font-medium">
                  <span class="relative z-10">How do I change my address?</span>
                  <div class="hidden group-hover:block absolute bottom-0 left-0 mb-2 h-2 w-full bg-blue-500"></div>
                </h4>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg">Record your audio and upload it to Suncealand. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-14 h-14 items-center justify-center bg-white border-2 border-black rounded-full">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="#04082F"></path>
                    </svg>
                </span>
              </div>
            </div>
          </button>
          <button class="group block mb-6 w-full text-left pb-5 border-b border-yellowGray-600" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                <h4 class="relative inline-block text-3xl font-medium">
                  <span class="relative z-10">How does billing work?</span>
                  <div class="hidden group-hover:block absolute bottom-0 left-0 mb-2 h-2 w-full bg-blue-500"></div>
                </h4>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg">Record your audio and upload it to Suncealand. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-14 h-14 items-center justify-center bg-white border-2 border-black rounded-full">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="#04082F"></path>
                    </svg>
                </span>
              </div>
            </div>
          </button>
          <button class="group block mb-6 w-full text-left pb-5 border-b border-yellowGray-600" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                <h4 class="relative inline-block text-3xl font-medium">
                  <span class="relative z-10">How are you?</span>
                  <div class="hidden group-hover:block absolute bottom-0 left-0 mb-2 h-2 w-full bg-blue-500"></div>
                </h4>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg">Record your audio and upload it to Suncealand. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-14 h-14 items-center justify-center bg-white border-2 border-black rounded-full">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="#04082F"></path>
                    </svg>
                </span>
              </div>
            </div>
          </button>
          <button class="group block mb-6 w-full text-left pb-5 border-b border-yellowGray-600" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-start justify-between">
              <div class="max-w-lg pr-4">
                <h4 class="relative inline-block text-3xl font-medium">
                  <span class="relative z-10">How do I contact support?</span>
                  <div class="hidden group-hover:block absolute bottom-0 left-0 mb-2 h-2 w-full bg-blue-500"></div>
                </h4>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-5 text-lg">Record your audio and upload it to Suncealand. We'll help you distribute your podcast to Spotify, Apple and Google Podcasts.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-14 h-14 items-center justify-center bg-white border-2 border-black rounded-full">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="16" height="10" viewBox="0 0 16 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16 1.99996L14.585 0.584961L9 6.16996L8 7.25L7 6.16996L1.415 0.58496L8.91823e-07 1.99996L8 9.99996L16 1.99996Z" fill="#04082F"></path>
                    </svg>
                </span>
              </div>
            </div>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>