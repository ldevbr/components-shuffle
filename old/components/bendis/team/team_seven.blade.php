<section class="relative py-24 bg-blue-800 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="absolute inset-0">
    <svg class="mx-auto mt-10" width="736" height="736" viewBox="0 0 736 736" fill="none" xmlns="http://www.w3.org/2000/svg">
      <g opacity="0.1">
        <path d="M0.175052 1.40088L91.5841 92.8099C62.8655 131.16 45.8796 178.79 45.8796 230.274C45.8796 327.987 107.169 411.691 193.15 445.137L0.174988 734.599C-0.000121978 734.949 -0.000122009 735.299 0.174988 735.475C0.174988 735.825 0.525269 736 0.875488 736L735.124 736C735.475 736 735.825 735.825 735.825 735.475C735.825 735.124 736 734.949 735.825 734.599L571.044 487.34L735.825 322.733C736 322.558 736 322.383 736 322.033C736 321.683 736 321.508 735.825 321.332C735.65 321.157 735.475 321.157 735.124 321.157C734.774 321.157 734.599 321.157 734.424 321.332L569.993 485.764L475.957 344.622C495.395 311.001 506.602 271.951 506.602 230.274C506.602 103.317 403.285 3.19483e-05 276.153 2.08341e-05C201.38 1.42972e-05 134.662 35.8981 92.6348 91.4089L1.57599 0.350156C1.40088 0.175046 1.22577 0.175046 0.875553 0.175046C0.525333 0.175046 0.350162 0.175046 0.175052 0.350155C-5.77731e-05 0.525265 3.24677e-06 0.700375 3.21616e-06 1.05059C3.18554e-06 1.40081 -5.78343e-05 1.22577 0.175052 1.40088ZM568.767 487.164L505.026 550.906C504.851 551.081 504.851 551.256 504.851 551.606C504.851 551.956 504.851 552.131 505.026 552.306C505.376 552.657 505.901 552.657 506.252 552.306L569.818 488.74L733.548 734.249L2.45154 734.249L194.726 445.838C220.117 455.469 247.435 460.722 275.978 460.722C360.733 460.722 434.806 414.843 474.906 346.549L568.767 487.164ZM195.776 444.262L368.088 185.97L474.031 344.798C434.455 412.916 360.558 458.796 276.328 458.796C247.96 458.971 220.817 453.718 195.776 444.262ZM276.153 1.75112C402.235 1.75113 504.851 104.367 504.851 230.274C504.851 271.25 493.994 309.775 474.906 343.222L368.788 184.044C368.613 183.869 368.438 183.694 368.088 183.694C367.737 183.694 367.562 183.869 367.387 184.044L194.2 443.561C108.57 410.465 47.6307 327.286 47.6307 230.098C47.6307 179.141 64.4416 131.86 92.8099 93.8605L183.869 184.919C184.219 185.269 184.744 185.269 185.094 184.919C185.27 184.744 185.27 184.569 185.27 184.219C185.27 183.869 185.27 183.693 185.094 183.518L93.8605 92.2845C135.537 37.4741 201.73 1.75111 276.153 1.75112Z" fill="white"></path>
        <path d="M574.546 208.209L735.124 208.209C735.65 208.209 736 207.859 736 207.334L736 46.7553C736 46.23 735.65 45.8798 735.124 45.8798L574.546 45.8797C574.02 45.8797 573.67 46.23 573.67 46.7553L573.67 207.334C573.67 207.859 574.02 208.209 574.546 208.209ZM575.421 47.6309L734.249 47.6309L734.249 206.458L575.421 206.458L575.421 47.6309Z" fill="white"></path>
        <path d="M311.175 527.791C311 527.615 310.825 527.615 310.65 527.615C310.475 527.615 310.3 527.615 310.125 527.791L206.808 596.61C206.633 596.785 206.458 596.96 206.458 597.31C206.458 597.661 206.633 597.836 206.808 598.011L310.125 666.83C310.475 667.005 310.825 667.005 311.175 666.83L414.492 598.011C414.667 597.836 414.842 597.661 414.842 597.31C414.842 596.96 414.667 596.785 414.492 596.61L311.175 527.791ZM310.65 665.254L208.909 597.486L310.65 529.717L412.391 597.486L310.65 665.254Z" fill="white"></path>
      </g>
    </svg>
  </div>
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto mb-12 md:mb-20 text-center">
      <span class="text-blue-400 uppercase font-semibold tracking-widest">New feature</span>
      <h2 class="mt-4 mb-6 text-4xl font-bold text-white font-heading">Take quick action that increases your brand's regular profit.</h2>
      <p class="text-lg text-gray-50">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
    </div>
    <div class="relative max-w-5xl mx-auto mb-20">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <div class="bg-white md:clip-path-right-top-sm">
                      <div class="flex flex-wrap items-center">
                        <img class="w-full md:w-80 h-72 object-cover md:clip-path-right-top" src="https://images.unsplash.com/photo-1612282131240-6e878907d0f6?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1008&amp;q=80" alt="">
                        <div class="max-w-sm pl-8 py-10 lg:py-0">
                          <h3 class="mb-1 text-3xl font-semibold font-heading text-blue-800">Sara Harris</h3>
                          <p class="mb-4 text-blue-500">UI Designer</p>
                          <p class="text-blue-800">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh.</p>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <div class="bg-white md:clip-path-right-top-sm">
                      <div class="flex flex-wrap items-center">
                        <img class="w-full md:w-80 h-72 object-cover md:clip-path-right-top" src="https://images.unsplash.com/photo-1612282131240-6e878907d0f6?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1008&amp;q=80" alt="">
                        <div class="max-w-sm pl-8 py-10 lg:py-0">
                          <h3 class="mb-1 text-3xl font-semibold font-heading text-blue-800">John Smith</h3>
                          <p class="mb-4 text-blue-500">UX Researcher</p>
                          <p class="text-blue-800">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.</p>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <div class="bg-white md:clip-path-right-top-sm">
                      <div class="flex flex-wrap items-center">
                        <img class="w-full md:w-80 h-72 object-cover md:clip-path-right-top" src="https://images.unsplash.com/photo-1612282131240-6e878907d0f6?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1008&amp;q=80" alt="">
                        <div class="max-w-sm pl-8 py-10 lg:py-0">
                          <h3 class="mb-1 text-3xl font-semibold font-heading text-blue-800">Emily Johnson</h3>
                          <p class="mb-4 text-blue-500">Graphic Designer</p>
                          <p class="text-blue-800">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                    <div class="bg-white md:clip-path-right-top-sm">
                      <div class="flex flex-wrap items-center">
                        <img class="w-full md:w-80 h-72 object-cover md:clip-path-right-top" src="https://images.unsplash.com/photo-1612282131240-6e878907d0f6?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1008&amp;q=80" alt="">
                        <div class="max-w-sm pl-8 py-10 lg:py-0">
                          <h3 class="mb-1 text-3xl font-semibold font-heading text-blue-800">Michael Brown</h3>
                          <p class="mb-4 text-blue-500">Frontend Developer</p>
                          <p class="text-blue-800">Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur.</p>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      <div class="absolute bottom-0 right-0 -mb-10 lg:mb-0 lg:-mr-2 flex justify-end">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="h-16 w-16 border-4 border-r-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
          <svg class="mx-auto" width="12" height="17" viewBox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.75 0.409668L11.25 2.90967L5.75 8.40967L11.25 13.9097L8.75 16.4097L0.75 8.40967L8.75 0.409668Z" fill="currentColor"></path>
          </svg>
        </button>
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="h-16 w-16 border-4 border-l-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
          <svg class="mx-auto" width="12" height="17" viewBox="0 0 12 17" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.25 0.409668L0.75 2.90967L6.25 8.40967L0.75 13.9097L3.25 16.4097L11.25 8.40967L3.25 0.409668Z" fill="currentColor"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="flex items-center justify-center relative z-10">
      <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block mr-10 bg-blue-500 w-3 h-3" :class="{ 'w-3 h-3': activeSlide == 0, 'w-1 h-1 rounded-full': activeSlide != 0 }"></button>
      <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block mr-10 bg-blue-500 w-1 h-1 rounded-full" :class="{ 'w-3 h-3': activeSlide == 1, 'w-1 h-1 rounded-full': activeSlide != 1 }"></button>
      <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block mr-10 bg-blue-500 w-1 h-1 rounded-full" :class="{ 'w-3 h-3': activeSlide == 2, 'w-1 h-1 rounded-full': activeSlide != 2 }"></button>
      <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block mr-10 bg-blue-500 w-1 h-1 rounded-full" :class="{ 'w-3 h-3': activeSlide == 3, 'w-1 h-1 rounded-full': activeSlide != 3 }"></button>
    </div>
  </div>
</section>