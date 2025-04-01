<section x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-900 radius-for-skewed">
    <div class="border-b border-gray-800">
      <div class="mb-16 max-w-xl mx-auto px-4 text-center">
        <span class="text-purple-600 font-bold">Dolor sit amet consectutar</span>
        <h2 class="text-white text-4xl lg:text-5xl font-bold">Frequently Asked Questions</h2>
      </div>
      <div class="max-w-3xl mx-auto">
        <div class="flex flex-wrap px-4 text-center lg:-mx-4 lg:space-x-4 text-base lg:text-xl">
          <button x-ref="tab1" class="px-4 py-4 w-full md:w-1/2 lg:w-auto outline-none font-bold text-purple-600 border-b-2 border-purple-600 transition duration-150" :class="{'text-purple-600 border-b-2 border-purple-600': $refs.tab1.textContent == tab, 'text-gray-400 hover:text-purple-600 border-b-2 border-transparent hover:border-purple-600': $refs.tab1.textContent != tab }" x-on:click="tab = $refs.tab1.textContent">General</button>
          <button x-ref="tab2" class="px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-gray-400 hover:text-purple-600 border-b-2 border-transparent hover:border-purple-600 transition duration-150" :class="{'text-purple-600 border-b-2 border-purple-600': $refs.tab2.textContent == tab}" x-on:click="tab = $refs.tab2.textContent">Payments</button>
          <button x-ref="tab3" class="px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-gray-400 hover:text-purple-600 border-b-2 border-transparent hover:border-purple-600 transition duration-150" :class="{'text-purple-600 border-b-2 border-purple-600': $refs.tab3.textContent == tab}" x-on:click="tab = $refs.tab3.textContent">Returns</button>
          <button x-ref="tab4" class="px-4 py-4 w-full md:w-1/2 lg:w-auto font-bold text-gray-400 hover:text-purple-600 border-b-2 border-transparent hover:border-purple-600 transition duration-150" :class="{'text-purple-600 border-b-2 border-purple-600': $refs.tab4.textContent == tab}" x-on:click="tab = $refs.tab4.textContent">Refunds</button>
        </div>
      </div>
    </div>
    <div class="container mx-auto px-4">
      <div class="max-w-3xl mx-auto">
        <ul>
          <li class="py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab1.textContent == tab , 'hidden': $refs.tab1.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Lorem ipsum dolor sit amet, consectetur adipiscing elit?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
            </div>
          </li>
          <li class="py-6 lg:py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab1.textContent == tab, 'hidden': $refs.tab1.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Nunc maximus odio sit amet eros faucibus?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                  <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
          </li>
          <li class="py-6 lg:py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab1.textContent == tab, 'hidden': $refs.tab1.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Nunc maximus odio sit amet eros faucibus?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                  <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
          </li>
          <li class="hidden py-6 lg:py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab2.textContent == tab, 'hidden': $refs.tab2.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Nunc maximus odio sit amet eros faucibus?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                  <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
          </li>
          <li class="hidden py-6 lg:py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab3.textContent == tab, 'hidden': $refs.tab3.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Nunc maximus odio sit amet eros faucibus?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                  <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
          </li>
          <li class="hidden py-6 lg:py-12 pr-4 border-b border-gray-800" :class="{'block': $refs.tab4.textContent == tab, 'hidden': $refs.tab4.textContent != tab}" x-data="{ accordion: false }">
            <button class="w-full flex justify-between items-center text-left font-bold font-heading text-white hover:text-gray-300" x-on:click="accordion = !accordion">
              <span class="text-xl">Nunc maximus odio sit amet eros faucibus?</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                  <svg class="w-4 h-4 text-purple-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                  </svg>
              </span>
            </button>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-4 pr-4 text-gray-400 font-normal leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus quis ultricies est. Duis nec hendrerit magna. Ut vel orci gravida, hendrerit enim non, gravida turpis. Praesent non lectus porttitor, scelerisque nulla nec, ornare neque. Integer massa libero, ornare ut leo nec, scelerisque rutrum elit. Morbi et massa id ipsum lobortis rhoncus. Aenean sit amet porta nulla, quis varius risus. Suspendisse ultrices ut lectus non laoreet. Etiam ornare laoreet tortor quis porttitor. Suspendisse tempus erat non dui volutpat eleifend.</p>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-900" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>