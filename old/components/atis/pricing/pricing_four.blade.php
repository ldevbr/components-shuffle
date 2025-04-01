<sectionx-data="{ pricing:="" 'monthly'="" }"="" x-init="pricing = $refs.pricing1.textContent">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-green-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-green-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-green-600 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="mb-16 max-w-lg mx-auto text-center">
        <span class="text-green-400 font-bold">Dolor sit amet consectutar</span>
        <h2 class="mb-2 text-4xl lg:text-5xl font-bold font-heading text-white">All the tools you need in one workspace.</h2>
        <p class="mb-6 text-gray-50">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
        <div class="inline-block py-1 px-1 bg-green-500 rounded-lg">
          <button x-ref="pricing1" class="mr-1 text-sm py-2 px-4 text-white bg-green-600 rounded-lg shadow-md font-bold" :class="{'text-white bg-green-600 rounded-lg shadow-md': $refs.pricing1.textContent == pricing, 'text-green-600 hover:text-green-700': $refs.pricing1.textContent != pricing}" x-on:click="pricing = $refs.pricing1.textContent">Monthly</button>
          <button x-ref="pricing2" class="text-sm py-2 px-4 text-green-600 hover:text-green-700 font-bold" :class="{'text-white bg-green-600 rounded-lg shadow-md': $refs.pricing2.textContent == pricing, 'text-green-600 hover:text-green-700': $refs.pricing2.textContent != pricing}" x-on:click="pricing = $refs.pricing2.textContent">Yearly</button>
        </div>
      </div>
      <div class="flex flex-wrap max-w-4xl mx-auto">
        <div class="w-full lg:w-1/2 px-4 mb-8 lg:mb-0">
          <div class="py-8 px-10 max-w-md mx-auto bg-white shadow rounded text-center">
            <div class="mb-12">
              <h3 class="mb-4 text-2xl font-bold font-heading">Intermediate</h3>
              <p class="mb-6 text-gray-500">Donec gravida, tortor sit amet volutpat laoreet, tortor purus pellentesque mi, id mattis augue nibh quis est.</p>
            </div>
            <div>
              <span :class="{'inline-block': $refs.pricing1.textContent == pricing, 'hidden': $refs.pricing1.textContent != pricing }" class="text-5xl lg:text-6xl font-bold">$24</span>
              <span :class="{'inline-block': $refs.pricing2.textContent == pricing, 'hidden': $refs.pricing2.textContent != pricing }" class="hidden text-5xl lg:text-6xl font-bold">$299</span>
              <span :class="{'inline-block': $refs.pricing1.textContent == pricing, 'hidden': $refs.pricing1.textContent != pricing }" class="text-gray-500">/month</span>
              <span :class="{'inline-block': $refs.pricing2.textContent == pricing, 'hidden': $refs.pricing2.textContent != pricing }" class="hidden text-gray-500">/year</span>
              <a class="inline-block mt-6 w-full py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-white font-bold leading-loose transition duration-200" href="#">Get Started</a>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="py-8 px-10 max-w-md mx-auto bg-white shadow rounded text-center">
            <div class="mb-12">
              <h3 class="mb-4 text-2xl font-bold font-heading">Professional</h3>
              <p class="mb-6 text-gray-500">Donec gravida, tortor sit amet volutpat laoreet, tortor purus pellentesque mi, id mattis augue nibh quis est.</p>
            </div>
            <div>
              <span :class="{'inline-block': $refs.pricing1.textContent == pricing, 'hidden': $refs.pricing1.textContent != pricing }" class="text-5xl lg:text-6xl font-bold">$48</span>
              <span :class="{'inline-block': $refs.pricing2.textContent == pricing, 'hidden': $refs.pricing2.textContent != pricing }" class="hidden text-5xl lg:text-6xl font-bold">$599</span>
              <span :class="{'inline-block': $refs.pricing1.textContent == pricing, 'hidden': $refs.pricing1.textContent != pricing }" class="text-gray-500">/month</span>
              <span :class="{'inline-block': $refs.pricing2.textContent == pricing, 'hidden': $refs.pricing2.textContent != pricing }" class="hidden text-gray-500">/year</span>
              <a class="inline-block mt-6 w-full py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-white font-bold leading-loose transition duration-200" href="#">Get Started</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-green-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-green-600" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</sectionx-data="{>