<section class="py-24 2xl:pt-64 2xl:pb-48 font-medium bg-blueGray-100 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="container relative px-4 mx-auto">
    <span class="block mb-9 uppercase tracking-widest text-xs leading-4">The Most popular</span>
    <h2 class="mb-20 xl:mb-44 font-heading text-9xl md:text-10xl xl:text-11xl leading-tight">FAQ’s</h2>
    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex mb-20 xl:mb-40 transition-transform duration-500 ease-in-out -m-1">
        <div x-ref="slide1" class="flex-shrink-0 md:max-w-sm w-full p-1">
            <div class="relative py-9 px-16 h-full bg-white rounded-3xl" x-data="{ accordion: false }">
                <h3 class="font-heading text-3xl xl:text-6xl leading-tighter">How should i develop my workflow over time?</h3>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                </div>
                <button x-on:click="accordion = !accordion" class="absolute -bottom-6 right-10 block w-12 h-12 bg-blue-500 rounded-full">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform w-full h-full">
                        <img class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2" src="uinel-assets/elements/faqs/arrow-down-white.svg" alt="">
                    </span>
                </button>
            </div>
        </div>
        <div x-ref="slide2" class="flex-shrink-0 md:max-w-sm w-full p-1">
            <div class="relative py-9 px-16 h-full bg-white rounded-3xl" x-data="{ accordion: false }">
                <h3 class="font-heading text-3xl xl:text-6xl leading-tighter">Can i pay by credit card?</h3>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                </div>
                <button x-on:click="accordion = !accordion" class="absolute -bottom-6 right-10 block w-12 h-12 bg-blue-500 rounded-full">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform w-full h-full">
                        <img class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2" src="uinel-assets/elements/faqs/arrow-down-white.svg" alt="">
                    </span>
                </button>
            </div>
        </div>
        <div x-ref="slide3" class="flex-shrink-0 md:max-w-sm w-full p-1">
            <div class="relative py-9 px-16 h-full bg-white rounded-3xl" x-data="{ accordion: false }">
                <h3 class="font-heading text-3xl xl:text-6xl leading-tighter">How often should the app be updated?</h3>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                </div>
                <button x-on:click="accordion = !accordion" class="absolute -bottom-6 right-10 block w-12 h-12 bg-blue-500 rounded-full">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform w-full h-full">
                        <img class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2" src="uinel-assets/elements/faqs/arrow-down-white.svg" alt="">
                    </span>
                </button>
            </div>
        </div>
        <div x-ref="slide4" class="flex-shrink-0 md:max-w-sm w-full p-1">
            <div class="relative py-9 px-16 h-full bg-white rounded-3xl" x-data="{ accordion: false }">
                <h3 class="font-heading text-3xl xl:text-6xl leading-tighter">What is a product key?</h3>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                </div>
                <button x-on:click="accordion = !accordion" class="absolute -bottom-6 right-10 block w-12 h-12 bg-blue-500 rounded-full">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform w-full h-full">
                        <img class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2" src="uinel-assets/elements/faqs/arrow-down-white.svg" alt="">
                    </span>
                </button>
            </div>
        </div>
        <div x-ref="slide5" class="flex-shrink-0 md:max-w-sm w-full p-1">
            <div class="relative py-9 px-16 h-full bg-white rounded-3xl" x-data="{ accordion: false }">
                <h3 class="font-heading text-3xl xl:text-6xl leading-tighter">What are the minimum system requirements?</h3>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-lg text-left font-normal leading-6 mt-5">The nulla commodo, commodo eros a, tristique lectus.</p>
                </div>
                <button x-on:click="accordion = !accordion" class="absolute -bottom-6 right-10 block w-12 h-12 bg-blue-500 rounded-full">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform w-full h-full">
                        <img class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2" src="uinel-assets/elements/faqs/arrow-down-white.svg" alt="">
                    </span>
                </button>
            </div>
        </div>
      </div>
      <div class="relative flex flex-wrap justify-center">
        <div class="flex items-center mx-auto w-full md:w-1/2 xl:w-full max-w-max">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="mr-4 lg:mr-8 xl:mr-24">
            <img src="uinel-assets/elements/faqs/arrow-left-black.svg" alt="">
          </button>
          <div class="flex mx-auto w-56 lg:w-96 h-px bg-gray-100" style="height: 2px;">
              <a class="bg-indigo-500" :class="{ 'w-1/5': activeSlide == 0, 'w-5/12': activeSlide == 1, 'w-7/12': activeSlide == 2, 'w-10/12': activeSlide == 3, 'w-full': activeSlide == 4 }" href="#"></a>
          </div>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="ml-4 lg:ml-8 xl:ml-24">
            <img src="uinel-assets/elements/faqs/arrow-right-black.svg" alt="">
          </button>
        </div>
        <a class="xl:absolute xl:top-0 xl:right-0 xl:transform xl:-translate-y-1/2 inline-block mt-10 sm:mt-0 hover:text-darkBlueGray-400" href="#">
          <div class="relative py-5 px-16">
            <span class="relative z-10 font-heading text-xl">Scroll for more</span>
            <img class="absolute top-0 left-0" src="uinel-assets/elements/faqs/elipse1-blue.svg" alt="">
            <img class="absolute top-0 left-0" src="uinel-assets/elements/faqs/elipse2-blue.svg" alt="">
          </div>
        </a>
      </div>
  </div>
</section>