<section class="font-medium bg-white overflow-hidden">
  <div class="lg:grid lg:grid-cols-2 gap-8 xl:gap-36">
    <div class="px-10 py-24 lg:flex lg:items-center bg-blueGray-100 rounded-b-10xl">
      <div class="relative max-w-max mx-auto">
        <img src="uinel-assets/images/faqs/widget2.png" alt="">
      </div>
    </div>
    <div class="container mx-auto">
      <div class="max-w-4xl px-4 lg:pl-0 py-24 2xl:pt-44 2xl:pb-52">
        <span class="uppercase tracking-widest text-xs text-gray-300 leading-4 mb-9 block text-center lg:text-left">The most popular</span>
        <h2 class="font-heading text-9xl md:text-10xl xl:text-11xl leading-tight mb-20 xl:mb-36 text-center lg:text-left">FAQ's</h2>
        <div class="grid gap-4 mb-20 xl:mb-24">
            <div x-data="{ accordion: false }">
                <div :class="{'hidden': !accordion }" class="hidden mx-auto w-3/4 md:w-80 md:ml-16 bg-purple-500" style="height:3px;"></div>
                <button x-on:click="accordion = !accordion" class="w-full border border-black border-opacity-10 rounded-3xl py-9 px-6 md:px-16">
                    <div class="flex items-start justify-between">
                        <h3 class="font-heading text-left text-4xl leading-tighter leading-10 mr-16">How should i develop my workflow over time?</h3>
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <img class="mt-4" src="uinel-assets/elements/faqs/arrow-down-black.svg" alt="">
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                    </div>
                </button>
            </div>
            <div x-data="{ accordion: false }">
                <div :class="{'hidden': !accordion }" class="hidden mx-auto w-3/4 md:w-80 md:ml-16 bg-purple-500" style="height:3px;"></div>
                <button x-on:click="accordion = !accordion" class="w-full border border-black border-opacity-10 rounded-3xl py-9 px-6 md:px-16">
                    <div class="flex items-start justify-between">
                        <h3 class="font-heading text-left text-4xl leading-tighter leading-10 mr-16">Can i pay by credit card?</h3>
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <img class="mt-4" src="uinel-assets/elements/faqs/arrow-down-black.svg" alt="">
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                    </div>
                </button>
            </div>
            <div x-data="{ accordion: false }">
                <div :class="{'hidden': !accordion }" class="hidden mx-auto w-3/4 md:w-80 md:ml-16 bg-purple-500" style="height:3px;"></div>
                <button x-on:click="accordion = !accordion" class="w-full border border-black border-opacity-10 rounded-3xl py-9 px-6 md:px-16">
                    <div class="flex items-start justify-between">
                        <h3 class="font-heading text-left text-4xl leading-tighter leading-10 mr-16">Helpdesk</h3>
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <img class="mt-4" src="uinel-assets/elements/faqs/arrow-down-black.svg" alt="">
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                    </div>
                </button>
            </div>
            <div x-data="{ accordion: false }">
                <div :class="{'hidden': !accordion }" class="hidden mx-auto w-3/4 md:w-80 md:ml-16 bg-purple-500" style="height:3px;"></div>
                <button x-on:click="accordion = !accordion" class="w-full border border-black border-opacity-10 rounded-3xl py-9 px-6 md:px-16">
                    <div class="flex items-start justify-between">
                        <h3 class="font-heading text-left text-4xl leading-tighter leading-10 mr-16">Direct messeges</h3>
                        <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <img class="mt-4" src="uinel-assets/elements/faqs/arrow-down-black.svg" alt="">
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                        <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                    </div>
                </button>
            </div>
          </div>
        <div class="flex justify-center"><a class="inline-block py-5 px-10 mx-auto lg:ml-0 text-xl leading-6 text-white font-medium tracking-tighter font-heading bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl" href="#">Show more</a></div>
      </div>
    </div>
  </div>
</section>