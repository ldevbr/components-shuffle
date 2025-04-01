<section class="py-12 md:py-24 bg-coolGray-50">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl sm:text-8xl md:text-10xl tracking-tighter mb-20">FAQ</h1>
    <div class="flex flex-wrap -mx-4 mb-20">
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
            <div class="flex">
                <div class="max-w-md pr-10">
                <span class="block mb-3 text-coolGray-600">Question #1</span>
                <h4 class="text-2xl">What if my business partner doesn't appear in search results when I try to add them as?</h4>
                </div>
                <div class="ml-auto self-center">
                <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </button>
                </div>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-lg text-coolGray-600 mt-6">If your business partner doesn't appear, check the entered details. If correct, they might not be registered. Invite them directly or confirm their information.</p>
            </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="h-full py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
          <div class="flex">
            <div class="max-w-md pr-10">
              <span class="block mb-3 text-coolGray-600">Question #2</span>
              <h4 class="text-2xl">What is Cult Wine Investment?</h4>
            </div>
            <div class="ml-auto self-center">
              <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </button>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-coolGray-600 mt-6">Cult Wine Investment involves investing in prestigious and limited-production wines known for their quality and collectability.</p>
        </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
          <div class="flex">
            <div class="max-w-md pr-10">
              <span class="block mb-3 text-coolGray-600">Question #3</span>
              <h4 class="text-2xl">What kind of returns can I expect with wine investment?</h4>
            </div>
            <div class="ml-auto self-center">
              <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </button>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-coolGray-600 mt-6">Returns vary based on wine quality, market conditions, and investment duration, historically offering attractive long-term returns.</p>
        </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
          <div class="flex">
            <div class="max-w-md pr-10">
              <span class="block mb-3 text-coolGray-600">Question #4</span>
              <h4 class="text-2xl">What if my business partner doesn't appear in search results when I try to add them as?</h4>
            </div>
            <div class="ml-auto self-center">
              <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </button>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-coolGray-600 mt-6">If your business partner doesn't appear, check the entered details. If correct, they might not be registered. Invite them directly or confirm their information.</p>
        </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="h-full py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
          <div class="flex">
            <div class="max-w-md pr-10">
              <span class="block mb-3 text-coolGray-600">Question #5</span>
              <h4 class="text-2xl">What kind of returns can I expect with wine investment?</h4>
            </div>
            <div class="ml-auto self-center">
              <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </button>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-coolGray-600 mt-6">Returns vary based on wine quality, market conditions, and investment duration, historically offering attractive long-term returns.</p>
        </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-8">
        <div class="h-full py-12 px-6 sm:px-12 border rounded-4xl" x-data="{ accordion: false }">
          <div class="flex">
            <div class="max-w-md pr-10">
              <span class="block mb-3 text-coolGray-600">Question #6</span>
              <h4 class="text-2xl">What if my business partner doesn't appear in search results when I try to add them as?</h4>
            </div>
            <div class="ml-auto self-center">
              <button class="flex-shrink-0 inline-flex ml-4 items-center justify-center w-12 h-12 text-black hover:text-white border border-black hover:bg-black rounded-full transition duration-150" :class="{'bg-black text-white': accordion}" x-on:click="accordion = !accordion">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M13.459 10.4893L9.21179 14.7365L4.9646 10.4893" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                      <path d="M9.21094 2.84155L9.21094 14.6175" stroke="currentColor" stroke-width="1.04955" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
              </button>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-lg text-coolGray-600 mt-6">If your business partner doesn't appear, check the entered details. If correct, they might not be registered. Invite them directly or confirm their information.</p>
        </div>
        </div>
      </div>
    </div>
    <div class="text-center">
      <a class="group inline-flex items-center justify-center py-5 px-8 text-base leading-none border-1.5 border-black font-medium text-black hover:text-white hover:bg-black rounded-full transition duration-200" href="#">
        <span class="mr-4">Go to all questions</span>
        <span class="group-hover:rotate-45 transform transition duration-100">
          <svg width="11" height="11" viewBox="0 0 11 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9.5 1.5L1.5 9.5" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M9.5 8.83571V1.5H2.16429" stroke="currentColor" stroke-width="1.3" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </span>
      </a>
    </div>
  </div>
</section>