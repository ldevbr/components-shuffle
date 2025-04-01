<section class="relative py-12 md:py-24 bg-radial-dark-green">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-20">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-white">Frequently asked questions</h1>
    </div>
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-3 md:mb-0">
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
            <div class="pr-4">
              <h6 class="font-semibold text-white">What is Aurora?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
            <div class="pr-4">
              <h6 class="font-semibold text-white">How does it work?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
            <div class="pr-4">
              <h6 class="font-semibold text-white">How much does it cost?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
            <div class="pr-4">
              <h6 class="font-semibold text-white">Is there a free trial available?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
            <div class="pr-4">
              <h6 class="font-semibold text-white">How to export my assets?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
          </div>
        </div>
        <div class="w-full md:w-1/2 px-4">
            <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
              <div class="pr-4">
                <h6 class="font-semibold text-white">What is Aurora?</h6>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                  <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                  </span>
              </div>
            </div>
            <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
              <div class="pr-4">
                <h6 class="font-semibold text-white">How does it work?</h6>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                  <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                  </span>
              </div>
            </div>
            <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
              <div class="pr-4">
                <h6 class="font-semibold text-white">How much does it cost?</h6>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                  <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                  </span>
              </div>
            </div>
            <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
              <div class="pr-4">
                <h6 class="font-semibold text-white">Is there a free trial available?</h6>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                  <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                  </span>
              </div>
            </div>
            <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-3 items-center justify-between text-left w-full px-6 py-5 bg-white bg-opacity-10 rounded-xl border border-transparent hover:border-yellowGreen-800 ring ring-transparent hover:ring-yellowGreen-800 focus:outline-none">
              <div class="pr-4">
                <h6 class="font-semibold text-white">How to export my assets?</h6>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="mt-2 text-sm text-gray-300">Orders are usually shipped within 1-2 business days after placing the order.</p>
                </div>
              </div>
              <div class="flex-shrink-0 flex w-7 h-7 items-center justify-center bg-white bg-opacity-20 rounded-full">
                  <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                      <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M4 6L8 10L12 6" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                  </span>
              </div>
            </div>
          </div>
      </div>
    </div>
  </div>
</section>