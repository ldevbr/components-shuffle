<section class="relative overflow-x-hidden py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="absolute top-0 left-0 mt-10" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="absolute bottom-0 right-0 mb-10" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 my-auto">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <p class="mb-3 text-2xl font-semibold font-heading">Esther Howard</p>
                    <p class="mb-12 text-gray-500">CEO &amp; Founder</p>
                    <h2 class="mb-12 text-4xl font-semibold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <p class="mb-3 text-2xl font-semibold font-heading">Robert Bailey</p>
                    <p class="mb-12 text-gray-500">CMO Founder</p>
                    <h2 class="mb-12 text-4xl font-semibold font-heading">Vestibulum ante ipsum primis in faucibus orci</h2>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <p class="mb-3 text-2xl font-semibold font-heading">Jennifer Carter</p>
                    <p class="mb-12 text-gray-500">CFO Co-Founder</p>
                    <h2 class="mb-12 text-4xl font-semibold font-heading">Sed consequat justo non nulla feugiat, sit amet ornare nisi aliquet</h2>
                </div>
            </div>
        </div>
        <div class="flex items-center">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-14 h-14 mr-4 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.30024 6.25122L18.2502 6.25122" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30029 1.25024L1.36329 6.25124L9.30029 11.2522L9.30029 1.25024Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-14 h-14 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9.69976 6.74878L0.749756 6.74878" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path fill-rule="evenodd" clip-rule="evenodd" d="M9.69971 11.7498L17.6367 6.74876L9.69971 1.74776V11.7498Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="relative w-full lg:w-1/2 px-4 flex flex-wrap items-center justify-center mb-6 lg:mb-0">
        <div class="lg:hidden mb-12">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-14 h-14 mr-6 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 12L5 12" stroke="#556B7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M12 19L5 12L12 5" stroke="#556B7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-14 h-14 rounded-full border hover:bg-gray-50">
            <svg class="mx-auto" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M5 12L19 12" stroke="#556B7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M12 5L19 12L12 19" stroke="#556B7A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <img class="relative w-full mx-auto object-cover" src="zeus-assets/images/z-picture.png" alt="">
        <img class="absolute top-0 right-0 -mr-96 hidden lg:block object-cover" src="zeus-assets/images/z-picture2.png" alt="">
      </div>
    </div>
  </div>
</section>