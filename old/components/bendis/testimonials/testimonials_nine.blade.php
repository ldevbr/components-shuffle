<section class="relative pt-40 pb-24 bg-blue-50" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="absolute inset-0">
    <svg class="mt-20 mx-auto" width="236" height="179" viewBox="0 0 236 179" fill="none" xmlns="http://www.w3.org/2000/svg">
      <path d="M137.922 179V105.807L203.052 0H236L193.091 93.6716L226.422 95.5678V179H137.922ZM0 179V105.807L65.513 0H98.461L55.5519 93.6716L88.5 95.5678V179H0Z" fill="white"></path>
    </svg>
  </div>
  <div class="relative container px-4 mx-auto">
    <div class="flex items-center justify-between">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-14 h-14 mr-5 border-2 border-blue-800 hover:bg-blue-100 text-blue-800">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
        </svg>
      </button>
      <div class="max-w-3xl w-full mx-auto mt-10 text-center">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
              <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-blue-800">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
                    <p class="mb-12 text-lg text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales. Sed a ex accumsan, pellentesque sem eget, scelerisque dolor.</p>
                    <img class="mb-6 mx-auto h-20 w-20 object-cover object-top" src="https://images.unsplash.com/photo-1556474835-b0f3ac40d4d1?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <p class="mb-1 text-lg font-semibold font-heading text-blue-500">Tom Harris</p>
                    <p class="text-sm text-gray-500">UI Designer</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-blue-800">Fusce efficitur libero vel magna posuere, eget blandit magna tincidunt</h2>
                    <p class="mb-12 text-lg text-gray-500">Fusce efficitur libero vel magna posuere, eget blandit magna tincidunt. Sed in risus vel lorem congue feugiat nec sed velit. Vivamus nec dolor ut justo ullamcorper interdum sit amet sed purus. Nulla facilisi.</p>
                    <img class="mb-6 mx-auto h-20 w-20 object-cover object-top" src="https://images.unsplash.com/photo-1556474835-b0f3ac40d4d1?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <p class="mb-1 text-lg font-semibold font-heading text-blue-500">Sarah Johnson</p>
                    <p class="text-sm text-gray-500">Graphic Designer</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <h2 class="mb-8 max-w-2xl mx-auto text-4xl font-semibold font-heading text-blue-800">Curabitur blandit felis ut eleifend ultricies</h2>
                    <p class="mb-12 text-lg text-gray-500">Urabitur blandit felis ut eleifend ultricies. Integer et est sit amet eros fermentum bibendum. Fusce at nisi ac ligula consequat posuere. Vivamus non leo nec lacus consectetur tristique.</p>
                    <img class="mb-6 mx-auto h-20 w-20 object-cover object-top" src="https://images.unsplash.com/photo-1556474835-b0f3ac40d4d1?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <p class="mb-1 text-lg font-semibold font-heading text-blue-500">Alex Miller</p>
                    <p class="text-sm text-gray-500">Web Developer</p>
                </div>
            </div>
        </div>
        <div class="lg:hidden mt-8">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-14 h-14 mr-2 border-2 border-blue-800 text-blue-800">
            <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-14 h-14 border-2 border-blue-800 text-blue-800">
            <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
            </svg>
          </button>
        </div>
      </div>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-14 h-14 border-2 border-blue-800 hover:bg-blue-100 text-blue-800">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
  </div>
</section>