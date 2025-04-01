<section class="relative pb-20 2xl:py-40 bg-white overflow-hidden">
  <img class="hidden lg:block absolute z-10 top-0 left-0 w-2/6 h-full object-cover" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=460" alt="">
  <div class="relative w-full lg:w-4/6 ml-auto pl-4 lg:pl-24 pr-4 pt-20">
    <div class="mb-20">
      <span class="text-lg font-bold text-blue-500">Hey! Have any questions?</span>
      <h2 class="mt-8 text-7xl font-bold font-heading">FAQ's</h2>
    </div>
    <div class="max-w-4xl">
      <ul>
        <li class="mb-4 px-4 lg:px-12 py-8" :class="{ 'bg-blue-600 rounded-2xl': accordion, 'border-b border-gray-50': !accordion }" x-data="{ accordion: false }">
          <button class="flex w-full text-left" x-on:click="accordion = !accordion">
            <div class="w-auto mr-8">
              <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">1</span>
            </div>
            <div class="w-full mt-3">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold" :class="{ 'text-white': accordion }">How should I develop my workflow over time?</h3>
                <span class="ml-4">
                    <span :class="{'rotate-180 text-white': accordion, 'rotate-0 text-blue-500': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <div class="mt-6 border-l-2 border-blue-400 pl-10">
                    <p class="mb-5 text-xl text-white font-bold">The point of using Lorem Ipsum is that it has a more-or-less normal. Vestibulum lectus ex, molestie id erat at, consectetur.</p>
                    <p class="text-lg text-blue-100">Etiam finibus nibh enim, et tempus sem imperdiet eget.</p>
                  </div>
              </div>
            </div>
          </button>
        </li>
        <li class="mb-4 px-4 lg:px-12 py-8" :class="{ 'bg-blue-600 rounded-2xl': accordion, 'border-b border-gray-50': !accordion }" x-data="{ accordion: false }">
          <button class="flex w-full text-left" x-on:click="accordion = !accordion">
            <div class="w-auto mr-8">
              <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">2</span>
            </div>
            <div class="w-full mt-3">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold" :class="{ 'text-white': accordion }">Can I pay by card?</h3>
                <span class="ml-4">
                    <span :class="{'rotate-180 text-white': accordion, 'rotate-0 text-blue-500': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <div class="mt-6 border-l-2 border-blue-400 pl-10">
                    <p class="text-xl text-blue-100">The point of using Lorem Ipsum is that it has a more-or-less normal:</p>
                  </div>
              </div>
            </div>
          </button>
        </li>
        <li class="mb-4 px-4 lg:px-12 py-8" :class="{ 'bg-blue-600 rounded-2xl': accordion, 'border-b border-gray-50': !accordion }" x-data="{ accordion: false }">
          <button class="flex w-full text-left" x-on:click="accordion = !accordion">
            <div class="w-auto mr-8">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">3</span>
            </div>
            <div class="w-full mt-3">
              <div class="flex items-center justify-between">
                <h3 class="text-xl font-bold" :class="{ 'text-white': accordion }">How often should the app be updated?</h3>
                <span class="ml-4">
                    <span :class="{'rotate-180 text-white': accordion, 'rotate-0 text-blue-500': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <div class="mt-6 border-l-2 border-blue-400 pl-10">
                    <p class="text-xl text-blue-100">The point of using Lorem Ipsum is that it has a more-or-less normal:</p>
                  </div>
              </div>
            </div>
          </button>
        </li>
        <li class="mb-4 px-4 lg:px-12 py-8" :class="{ 'bg-blue-600 rounded-2xl': accordion, 'border-b border-gray-50': !accordion }" x-data="{ accordion: false }">
            <button class="flex w-full text-left" x-on:click="accordion = !accordion">
              <div class="w-auto mr-8">
                  <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">4</span>
              </div>
              <div class="w-full mt-3">
                <div class="flex items-center justify-between">
                  <h3 class="text-xl font-bold" :class="{ 'text-white': accordion }">Are Zospace apps free?</h3>
                  <span class="ml-4">
                      <span :class="{'rotate-180 text-white': accordion, 'rotate-0 text-blue-500': !accordion }" class="inline-block transform">
                          <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="currentColor"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="mt-6 border-l-2 border-blue-400 pl-10">
                      <p class="text-xl text-blue-100">The point of using Lorem Ipsum is that it has a more-or-less normal:</p>
                    </div>
                </div>
              </div>
            </button>
          </li>
      </ul>
    </div>
  </div>
</section>