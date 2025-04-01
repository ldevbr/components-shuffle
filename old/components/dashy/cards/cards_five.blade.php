<section class="py-4 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="relative bg-white overflow-hidden border rounded-xl">
      <div class="absolute z-10 right-7 top-4">
        <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-flex mr-3.5 text-neutral-300 hover:text-neutral-400" href="#">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7.62623 16.5405C8.01675 16.931 8.64992 16.931 9.04044 16.5405C9.43096 16.1499 9.43096 15.5168 9.04044 15.1262L7.62623 16.5405ZM2.5 10L1.79289 9.29291C1.40237 9.68344 1.40237 10.3166 1.79289 10.7071L2.5 10ZM9.04044 4.87379C9.43096 4.48327 9.43096 3.8501 9.04044 3.45958C8.64992 3.06906 8.01675 3.06906 7.62623 3.45958L9.04044 4.87379ZM17.5 11C18.0523 11 18.5 10.5523 18.5 10C18.5 9.44774 18.0523 9.00002 17.5 9.00002V11ZM9.04044 15.1262L3.20711 9.29291L1.79289 10.7071L7.62623 16.5405L9.04044 15.1262ZM3.20711 10.7071L9.04044 4.87379L7.62623 3.45958L1.79289 9.29291L3.20711 10.7071ZM2.5 11L17.5 11V9.00002L2.5 9.00002L2.5 11Z" fill="currentColor"></path>
          </svg>
        </a>
        <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-flex text-neutral-300 hover:text-neutral-400" href="#">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.3738 3.45958C11.9832 3.06906 11.3501 3.06906 10.9596 3.45958C10.569 3.8501 10.569 4.48327 10.9596 4.87379L12.3738 3.45958ZM17.5 10L18.2071 10.7071C18.3946 10.5196 18.5 10.2652 18.5 10C18.5 9.7348 18.3946 9.48045 18.2071 9.29291L17.5 10ZM10.9596 15.1262C10.569 15.5168 10.569 16.1499 10.9596 16.5405C11.3501 16.931 11.9832 16.931 12.3738 16.5405L10.9596 15.1262ZM2.5 9.00002C1.94772 9.00002 1.5 9.44773 1.5 10C1.5 10.5523 1.94772 11 2.5 11L2.5 9.00002ZM10.9596 4.87379L16.7929 10.7071L18.2071 9.29291L12.3738 3.45958L10.9596 4.87379ZM16.7929 9.29291L10.9596 15.1262L12.3738 16.5405L18.2071 10.7071L16.7929 9.29291ZM17.5 9.00002L2.5 9.00002L2.5 11L17.5 11V9.00002Z" fill="currentColor"></path>
          </svg>
        </a>
      </div>
      <div class="">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
          <div x-ref="slide1" class="flex-shrink-0 px-7 pt-4 pb-7 w-full">
            <div class="flex flex-wrap items-center justify-between mb-1 -m-2">
              <div class="w-auto p-2">
                <h3 class="font-heading text-lg font-semibold">Learn New Skills</h3>
              </div>
            </div>
            <p class="mb-7 text-neutral-500">You might want to consider downloading a few UI kits for web or app design</p>
            <a class="inline-flex flex-wrap items-center px-5 py-3 text-neutral-50 font-medium bg-gradient-purple-left hover:bg-gradient-purple-left-dark rounded-lg transition duration-300" href="#">
              <svg class="mr-2.5" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.18003 11.6762C5.8586 12.6418 4 11.6981 4 10.0614V5.27203C4 3.63536 5.8586 2.69158 7.18003 3.65724L10.457 6.05193C11.5503 6.85087 11.5503 8.48255 10.457 9.28149L7.18003 11.6762Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <span class="font-medium">Watch 1 Min Video</span>
            </a>
          </div>
          <div x-ref="slide2" class="flex-shrink-0 px-7 pt-4 pb-7 w-full">
            <div class="flex flex-wrap items-center justify-between mb-1 -m-2">
              <div class="w-auto p-2">
                <h3 class="font-heading text-lg font-semibold">Free UI kits</h3>
              </div>
            </div>
            <p class="mb-7 text-neutral-500">You might want to consider downloading a few UI kits for web or app design</p>
            <a class="inline-flex flex-wrap items-center px-5 py-3 text-neutral-50 font-medium bg-gradient-purple-left hover:bg-gradient-purple-left-dark rounded-lg transition duration-300" href="#">
              <svg class="mr-2.5" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.18003 11.6762C5.8586 12.6418 4 11.6981 4 10.0614V5.27203C4 3.63536 5.8586 2.69158 7.18003 3.65724L10.457 6.05193C11.5503 6.85087 11.5503 8.48255 10.457 9.28149L7.18003 11.6762Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <span class="font-medium">Watch 1 Min Video</span>
            </a>
          </div>
          <div x-ref="slide3" class="flex-shrink-0 px-7 pt-4 pb-7 w-full">
            <div class="flex flex-wrap items-center justify-between mb-1 -m-2">
              <div class="w-auto p-2">
                <h3 class="font-heading text-lg font-semibold">Marketing your bussiness</h3>
              </div>
            </div>
            <p class="mb-7 text-neutral-500">You might want to consider downloading a few UI kits for web or app design</p>
            <a class="inline-flex flex-wrap items-center px-5 py-3 text-neutral-50 font-medium bg-gradient-purple-left hover:bg-gradient-purple-left-dark rounded-lg transition duration-300" href="#">
              <svg class="mr-2.5" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.18003 11.6762C5.8586 12.6418 4 11.6981 4 10.0614V5.27203C4 3.63536 5.8586 2.69158 7.18003 3.65724L10.457 6.05193C11.5503 6.85087 11.5503 8.48255 10.457 9.28149L7.18003 11.6762Z" stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
              <span class="font-medium">Watch 1 Min Video</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>