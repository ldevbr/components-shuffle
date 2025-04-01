<section class="py-20 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 1, slideCount: 3 }" x-init="slideWidth = $refs.slide1.offsetWidth">
  <div class="container mx-auto px-4 mb-20 xl:mb-0">
    <div class="relative z-10 flex flex-wrap xl:flex-nowrap justify-center items-center mb-12">
      <div class="flex-shrink-0 order-first inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
          <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.99 3.13846H16V5.23077H3.99V8.36923L0 4.18462L3.99 0V3.13846Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
      <div class="w-full xl:w-auto text-center mx-auto">
        <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
        <h2 class="mt-6 text-2xl text-white uppercase font-heading max-w-2xl mx-auto">Curabitur vehicula purus sit amet facilisis</h2>
      </div>
      <div class="flex-shrink-0 order-first xl:order-last inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
          <svg width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.9902 3.70731H0.980225V5.79962H12.9902V8.93808L16.9802 4.75346L12.9902 0.568848V3.70731Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
  <div class="mx-auto max-w-xl w-full">
    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
      <div x-ref="slide1" class="flex-shrink-0 h-full w-full max-w-xl px-3">
        <a class="block" href="#">
          <img class="h-96 w-full mb-12 object-cover" src="boldui-assets/images/article2.png" alt="">
          <div class="pr-10">
            <h3 class="mb-4 text-xl text-white group-hover:underline font-heading">Making changes simple and easy</h3>
            <p class="text-lg text-gray-500">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum.</p>
          </div>
        </a>
      </div>
      <div x-ref="slide2" class="flex-shrink-0 h-full w-full max-w-xl px-3">
        <a class="block" href="#">
          <img class="h-96 w-full mb-12 object-cover" src="boldui-assets/images/article1.jpeg" alt="">
          <div class="pr-10">
            <h3 class="mb-4 text-xl text-white group-hover:underline font-heading">Making changes simple and easy</h3>
            <p class="text-lg text-gray-500">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum.</p>
          </div>
        </a>
      </div>
      <div x-ref="slide3" class="flex-shrink-0 h-full w-full max-w-xl px-3">
        <a class="block" href="#">
          <img class="h-96 w-full mb-12 object-cover" src="boldui-assets/images/portfolio1.png" alt="">
          <div class="pr-10">
            <h3 class="mb-4 text-xl text-white group-hover:underline font-heading">Making changes simple and easy</h3>
            <p class="text-lg text-gray-500">Etiam pellentesque non nibh non pulvinar. Mauris posuere, tellus sit amet tempus vestibulum.</p>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>