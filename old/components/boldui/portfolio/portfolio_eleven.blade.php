<section class="pt-20 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex justify-between -mx-4 mb-20">
      <div class="w-2/3 px-4">
        <span class="font-semibold text-blue-400">Lorem ipsum</span>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <h2 class="mt-6 text-2xl text-white uppercase font-heading">Lorem ipsum dolor sit amet consectutar</h2>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <h2 class="mt-6 text-2xl text-white uppercase font-heading">Vivamus bibendum nulla sit amet fringilla</h2>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <h2 class="mt-6 text-2xl text-white uppercase font-heading">Curabitur vehicula purus sit amet facilisis</h2>
                </div>
            </div>
        </div>
      </div>
      <div class="w-auto px-4">
        <div>
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block p-6 border hover:border-gray-400 rounded-full">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4.49 4.08057H16.5V6.1639H4.49V9.2889L0.5 5.12223L4.49 0.955566V4.08057Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
        <div>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block p-6 border hover:border-gray-400 rounded-full">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.51 4.08057H0.5V6.1639H12.51V9.2889L16.5 5.12223L12.51 0.955566V4.08057Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </div>
  <div class="flex h-64 md:h-96">
    <div class="w-1/12">
      <img class="h-full w-full object-cover" src="boldui-assets/images/portfolio-1a.png" alt="">
    </div>
    <div class="relative w-6/12 md:w-4/12">
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 text-center">
        <h3 class="mb-6 text-2xl text-white font-heading">Spectacular team plan</h3>
        <a class="inline-flex items-center py-4 px-5 rounded-full text-black bg-yellow-400 hover:bg-yellow-500 transition duration-200" href="#">
          <svg class="mr-2" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.01 3.43884H0V5.52218H12.01V8.64718L16 4.48051L12.01 0.313843V3.43884Z" fill="black"></path>
          </svg>
          <span class="text-sm font-heading">Show</span>
        </a>
      </div>
      <img class="h-full w-full object-cover" src="boldui-assets/images/portfolio-4a.png" alt="">
    </div>
    <div class="w-2/12 md:w-4/12">
      <img class="h-full w-full object-cover" src="boldui-assets/images/portfolio-2b.png" alt="">
    </div>
    <div class="w-2/12">
      <img class="h-full w-full object-cover" src="boldui-assets/images/portfolio-3a.png" alt="">
    </div>
    <div class="w-1/12">
      <img class="h-full w-full object-cover" src="boldui-assets/images/portfolio-4a.png" alt="">
    </div>
  </div>
</section>