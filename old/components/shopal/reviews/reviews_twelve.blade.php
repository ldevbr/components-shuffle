<section class="relative pt-20 lg:pt-0 bg-indigo-500 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
          <div class="max-w-md mx-auto">
            <h5 class="text-xl font-black mb-1 text-white">Danny Bailey</h5>
            <span class="font-bold text-white">CEO &amp; Founder</span>
            <h3 class="text-3xl lg:text-4xl font-black my-14 text-white">Lorem ipsum dolor sit amet consectutar domor at elis</h3>
            <div class="flex items-center">
              <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="group flex mr-6 items-center justify-center transform -translate-y-1 -translate-x-1 transition duration-500 h-16 w-16 rounded-full bg-gray-900">
                <div class="inline-flex z-10 items-center justify-center absolute top-0 left-0 h-16 w-16 transform -translate-y-1 -translate-x-1 group-hover:-translate-y-0 group-hover:-translate-x-0 bg-green-500 rounded-full transition-all duration-300">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM15.5 12.75H10.31L12.03 14.47C12.32 14.76 12.32 15.24 12.03 15.53C11.88 15.68 11.69 15.75 11.5 15.75C11.31 15.75 11.12 15.68 10.97 15.53L7.97 12.53C7.68 12.24 7.68 11.76 7.97 11.47L10.97 8.47C11.26 8.18 11.74 8.18 12.03 8.47C12.32 8.76 12.32 9.24 12.03 9.53L10.31 11.25H15.5C15.91 11.25 16.25 11.59 16.25 12C16.25 12.41 15.91 12.75 15.5 12.75Z" fill="black"></path>
                  </svg>
                </div>
              </button>
              <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="group flex items-center justify-center transform -translate-y-1 -translate-x-1 transition duration-500 h-16 w-16 rounded-full bg-gray-900">
                <div class="inline-flex z-10 items-center justify-center absolute top-0 left-0 h-16 w-16 transform -translate-y-1 -translate-x-1 group-hover:-translate-y-0 group-hover:-translate-x-0 bg-green-500 rounded-full transition-all duration-300">
                  <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 0C15.52 0 20 4.48 20 10C20 15.52 15.52 20 10 20C4.48 20 0 15.52 0 10C0 4.48 4.48 0 10 0ZM6.5 10.75H11.69L9.97 12.47C9.68 12.76 9.68 13.24 9.97 13.53C10.12 13.68 10.31 13.75 10.5 13.75C10.69 13.75 10.88 13.68 11.03 13.53L14.03 10.53C14.32 10.24 14.32 9.76 14.03 9.47L11.03 6.47C10.74 6.18 10.26 6.18 9.97 6.47C9.68 6.76 9.68 7.24 9.97 7.53L11.69 9.25H6.5C6.09 9.25 5.75 9.59 5.75 10C5.75 10.41 6.09 10.75 6.5 10.75Z" fill="black"></path>
                  </svg>
                </div>
              </button>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <div class="flex items-center">
            <div class="xs:flex-shrink-0 relative py-16 sm:pl-20">
              <img class="absolute top-0 h-full left-0 ml-28" src="shopal-assets/background/green-lines.svg" alt="">
              <img class="absolute top-1/2 w-10 sm:w-auto transform -translate-y-1/2 left-0 img-fluid" src="shopal-assets/background/dots-blue-vertical.svg" alt="">
              <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                  <div x-ref="slide1" class="relative flex-shrink-0 max-w-full p-3">
                    <div :class="{'bg-opacity-0': activeSlide == 0, 'bg-opacity-80': activeSlide != 0}" class="absolute top-0 left-0 z-10 h-full w-full bg-indigo-500 bg-opacity-0 transition duration-200 ease-in"></div>
                    <img class="relative img-fluid h-80 sm:h-100 w-full xs:w-auto border-2 border-black shadow rounded-md object-cover" src="shopal-assets/images/photo-men.png" alt="">
                  </div>
                  <div x-ref="slide2" class="relative flex-shrink-0 max-w-full p-3">
                    <div :class="{'bg-opacity-0': activeSlide == 1, 'bg-opacity-80': activeSlide != 1}" class="absolute top-0 left-0 z-10 h-full w-full bg-indigo-500 bg-opacity-0 transition duration-200 ease-in"></div>
                    <img class="relative img-fluid h-80 sm:h-100 w-full xs:w-auto border-2 border-black shadow rounded-md object-cover" src="shopal-assets/images/photo-men.png" alt="">
                  </div>
                  <div x-ref="slide3" class="relative flex-shrink-0 max-w-full p-3">
                    <div :class="{'bg-opacity-0': activeSlide == 2, 'bg-opacity-80': activeSlide != 2}" class="absolute top-0 left-0 z-10 h-full w-full bg-indigo-500 bg-opacity-0 transition duration-200 ease-in"></div>
                    <img class="relative img-fluid h-80 sm:h-100 w-full xs:w-auto border-2 border-black shadow rounded-md object-cover" src="shopal-assets/images/photo-men.png" alt="">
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