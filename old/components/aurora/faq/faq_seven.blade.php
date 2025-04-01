<section class="relative overflow-hidden">
  <div class="flex flex-wrap">
    <div class="relative w-full md:w-5/12 pb-52 xs:pb-64 md:pb-80 xl:pb-112 pt-12 md:pt-28 px-6 lg:pr-10 bg-radial-dark-green">
      <div class="mx-auto max-w-md">
        <span class="inline-flex items-center h-6 mb-6 px-2 text-sm font-medium text-white bg-gray-700 rounded-full">FAQ</span>
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-semibold text-white mb-6">FAQs</h1>
        <p class="text-gray-400">Everything you need to know about the product. Can’t find the answer you’re looking for? Please chat to our team.</p>
      </div>
      <img class="absolute bottom-0 left-0" src="aurora-assets/contact/line-half-circle-dark.png" alt="">
    </div>
    <div class="w-full md:w-7/12 px-6 py-28 md:pl-12 xl:pl-24 bg-gray-900">
      <div class="max-w-lg mx-auto lg:mx-0 lg:max-w-xl">
        <div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">What is Aurora?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">How does it work?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">How much does it cost?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">Is there a free trial available?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">How much does it cost?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
          <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="cursor-pointer group flex mb-8 items-center justify-between text-left w-full pb-5 border-b border-gray-700 focus:outline-none">
            <div class="pr-4">
              <h6 class="text-xl font-semibold text-white">Is there a free trial available?</h6>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="mt-2 text-sm text-gray-400">Orders are usually shipped within 1-2 business days after placing the order.</p>
              </div>
            </div>
            <span class="inline-block transform" :class="{'rotate-45 text-yellowGreen-700': accordion, 'rotate-0 text-white': !accordion }">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6 12H12M18 12H12M12 12V6M12 12V18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>