<section class="py-24 lg:py-32 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap lg:items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="max-w-max mx-auto">
          <img class="transform hover:-translate-y-2 transition duration-500" src="basko-assets/images/features/boost-brand.png" alt="">
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="md:max-w-md">
          <h2 class="font-heading mb-4 text-6xl tracking-tighter">Boost your brand's visibility and reach</h2>
          <p class="text-xl mb-20">Use this table to compare your product to a complete project.</p>
          <div class="flex flex-wrap">
            <div class="w-full">
              <div class="cursor-pointer block py-4 border-t border-b" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex flex-wrap justify-between items-center mb-0 -m-2">
                  <div class="w-auto p-2">
                    <h3 class="font-semibold tracking-tight">Cashless Payment</h3>
                  </div>
                  <div class="w-auto p-2">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3.33268 10L7.99935 5.33333L12.666 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                  </div>
                </div>
                <div class="flex flex-wrap">
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="tracking tight">Use this paragraph of text to expand on the heading above and add some extra information. Make the paragraph long enough to provide enticing detail, but short enough.</p>
                    </div>
                </div>
              </div>
            </div>
            <div class="w-full">
              <div class="cursor-pointer block py-4 border-b" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex flex-wrap justify-between items-center mb-0 -m-2">
                  <div class="w-auto p-2">
                    <h3 class="font-semibold tracking-tight">Low Transaction Fee</h3>
                  </div>
                  <div class="w-auto p-2">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3.33268 10L7.99935 5.33333L12.666 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                  </div>
                </div>
                <div class="flex flex-wrap">
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="tracking tight">Use this paragraph of text to expand on the heading above and add some extra information. Make the paragraph long enough to provide enticing detail, but short enough.</p>
                    </div>
                </div>
              </div>
            </div>
            <div class="w-full">
              <div class="cursor-pointer block py-4 border-b" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex flex-wrap justify-between items-center mb-0 -m-2">
                  <div class="w-auto p-2">
                    <h3 class="font-semibold tracking-tight">Easy Loan Providers</h3>
                  </div>
                  <div class="w-auto p-2">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M3.33268 10L7.99935 5.33333L12.666 10" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                  </div>
                </div>
                <div class="flex flex-wrap">
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="tracking tight">Use this paragraph of text to expand on the heading above and add some extra information. Make the paragraph long enough to provide enticing detail, but short enough.</p>
                    </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>