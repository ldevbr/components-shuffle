<section class="relative py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="hidden lg:block absolute top-0 left-0 mt-10" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute bottom-0 right-0 mb-10" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-14 h-14 mr-5 rounded-full border hover:bg-gray-50">
        <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.30018 6.25122L18.2502 6.25122" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.30017 1.25024L1.36317 6.25124L9.30017 11.2522L9.30017 1.25024Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
      <div class="overflow-hidden">
        <div class="max-w-3xl mx-auto text-center">
            <span class="text-xs text-blue-400 font-semibold">What's new at Shuffle</span>
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
                    <p class="mb-12 text-xl text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales. Sed a ex accumsan, pellentesque sem eget, scelerisque dolor.</p>
                    <img class="mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full" src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                    <p class="mb-2 text-2xl font-semibold font-heading">Esther Howard</p>
                    <p class="text-gray-500">CEO &amp; Founder</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading">Vivamus ultricies velit eget justo finibus</h2>
                    <p class="mb-12 text-xl text-gray-500">Vivamus ultricies velit eget justo finibus, vel dictum purus eleifend. Integer a justo vel mauris maximus eleifend nec in elit. Sed vitae lorem vitae nulla vehicula consequat. Proin aliquet fermentum mauris, id lacinia ligula finibus at.</p>
                    <img class="mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full" src="https://images.unsplash.com/photo-1544717297-fa95b6ee9643?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <p class="mb-2 text-2xl font-semibold font-heading">Jennifer Smith</p>
                    <p class="text-gray-500">Co-Founder &amp; Chief Operating Officer</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <h2 class="mt-8 mb-10 text-4xl font-semibold font-heading">Fusce euismod nisi eu lorem pharetra</h2>
                    <p class="mb-12 text-xl text-gray-500">Fusce euismod nisi eu lorem pharetra, eget volutpat sem scelerisque. Nullam vestibulum magna et turpis commodo, sed vestibulum nulla suscipit. Vestibulum ante ipsum primis in faucibus orci luctus et ultrices posuere cubilia Curae.</p>
                    <img class="mb-8 mx-auto h-20 w-20 object-cover object-top rounded-full" src="https://images.unsplash.com/photo-1524508762098-fd966ffb6ef9?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <p class="mb-2 text-2xl font-semibold font-heading">Michael Johnson</p>
                    <p class="text-gray-500">Chief Technology Officer</p>
                </div>
            </div>
        </div>
        <div class="max-w-3xl mx-auto text-center">
          <div class="lg:hidden mt-8">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-14 h-14 mr-5 rounded-full border hover:bg-gray-50">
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
        </div>
      </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-14 h-14 rounded-full border hover:bg-gray-50">
        <svg class="mx-auto" width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9.69979 6.74878L0.749786 6.74878" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          <path fill-rule="evenodd" clip-rule="evenodd" d="M9.6998 11.7498L17.6368 6.74876L9.6998 1.74776V11.7498Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
    </div>
  </div>
</section>