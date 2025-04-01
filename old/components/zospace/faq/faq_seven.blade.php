<section class="relative pb-20 2xl:py-40 bg-gray-800 overflow-hidden" x-data="{ showContent: false }">
  <img class="hidden lg:block absolute z-10 top-0 left-0 w-2/6 h-full object-cover" src="https://images.unsplash.com/photo-1617791160505-6f00504e3519?ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1100&amp;q=80" alt="">
  <img class="hidden lg:block absolute bottom-0 left-0 h-128 -mb-64 ml-64" src="zospace-assets/lines/circle.svg" alt="">
  <div class="relative w-full lg:w-4/6 ml-auto pl-4 lg:pl-24 pr-4 pt-20">
    <div class="mb-20">
      <span class="text-lg font-bold text-blue-500">Hey! Have any questions?</span>
      <h2 class="mt-8 text-7xl text-white font-bold font-heading">FAQ's</h2>
    </div>
    <div class="max-w-4xl">
      <div class="flex flex-wrap -m-2">
        <div class="w-full md:w-1/2 p-2">
          <div class="mb-4 py-10 px-8 bg-gray-700 rounded-xl">
            <button class="flex flex-wrap -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
              <div class="w-1/4 px-1">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">1</span>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="mt-8 ml-6 inline-block lg:h-20 w-px bg-gray-500"></div>
                </div>
              </div>
              <div class="w-3/4 px-1">
                <div class="flex items-center">
                  <h3 class="text-xl text-white font-bold">How should I develop my workflow over time?</h3>
                  <span class="pl-4">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                        </svg>
                    </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="w-full mt-8 pr-4">
                      <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                    </div>
                </div>
              </div>
            </button>
          </div>
          <div class="mb-4 py-10 px-8 bg-gray-700 rounded-xl">
            <button class="flex flex-wrap items-center -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
              <div class="w-1/4 px-1">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">2</span>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                </div>
              </div>
              <div class="w-3/4 px-1">
                <div class="flex items-center">
                  <h3 class="text-xl text-white font-bold">Are Zospace apps free?</h3>
                  <span class="pl-4">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                        </svg>
                    </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="w-full mt-8 pr-4">
                      <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                    </div>
                </div>
              </div>
            </button>
          </div>
          <div class="mb-4 py-10 px-8 bg-gray-700 rounded-xl">
            <button class="flex flex-wrap items-center -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
              <div class="w-1/4 px-1">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">3</span>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                </div>
              </div>
              <div class="w-3/4 px-1">
                <div class="flex items-center">
                  <h3 class="text-xl text-white font-bold">How often should the app be updated?</h3>
                  <span class="pl-4">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                        </svg>
                    </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="w-full mt-8 pr-4">
                      <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                    </div>
                </div>
              </div>
            </button>
          </div>
          <div :class="{ 'hidden': !showContent }" class="hidden py-10 px-8 bg-gray-700 rounded-xl">
            <button class="flex flex-wrap items-center -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
              <div class="w-1/4 px-1">
                <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">4</span>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                </div>
              </div>
              <div class="w-3/4 px-1">
                <div class="flex items-center">
                  <h3 class="text-xl text-white font-bold">Are Zospace apps free?</h3>
                  <span class="pl-4">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                        </svg>
                    </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="w-full mt-8 pr-4">
                      <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                    </div>
                </div>
              </div>
            </button>
          </div>
        </div>
        <div class="w-full md:w-1/2 p-2">
          <div>
            <div class="mb-4 py-10 px-8 bg-gray-700 rounded-xl">
              <button class="flex flex-wrap items-center -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="w-1/4 px-1">
                  <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">5</span>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                  </div>
                </div>
                <div class="w-3/4 px-1">
                  <div class="flex items-center">
                    <h3 class="text-xl text-white font-bold">Can I pay by card?</h3>
                    <span class="pl-4">
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                          <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                          </svg>
                        </span>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="w-full mt-8 pr-4">
                        <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                      </div>
                  </div>
                </div>
              </button>
            </div>
            <div class="mb-4 py-10 px-8 bg-gray-700 rounded-xl">
              <button class="flex flex-wrap items-center -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="w-1/4 px-1">
                  <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">6</span>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                  </div>
                </div>
                <div class="w-3/4 px-1">
                  <div class="flex items-center">
                    <h3 class="text-xl text-white font-bold">How often should the app be updated?</h3>
                    <span class="pl-4">
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                          <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                          </svg>
                        </span>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="w-full mt-8 pr-4">
                        <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                      </div>
                  </div>
                </div>
              </button>
            </div>
            <div class="py-10 px-8 bg-gray-700 rounded-xl">
              <button class="flex flex-wrap -mx-1 w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="w-1/4 px-1">
                  <span class="flex items-center justify-center w-12 h-12 text-lg font-bold bg-white rounded-full">7</span>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="mt-8 ml-6 h-20 w-px bg-gray-500"></div>
                  </div>
                </div>
                <div class="w-3/4 px-1">
                  <div class="flex items-center">
                    <h3 class="text-xl text-white font-bold">Are Zospace apps free?</h3>
                    <span class="pl-4">
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                          <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                          </svg>
                        </span>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <div class="w-full mt-8 pr-4">
                        <p class="text-lg text-gray-300">The point of using Lorem Ipsum is that it has a more-or-less normal.</p>
                      </div>
                  </div>
                </div>
              </button>
            </div>
          </div>
        </div>
      </div>
      <div class="mt-12 text-right"><a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block py-4 px-12 border border-gray-500 hover:border-gray-400 text-white font-bold rounded-full" href="#">Show more</a></div>
    </div>
  </div>
</section>