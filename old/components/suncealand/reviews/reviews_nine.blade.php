<section class="pt-20 pb-32 md:pt-24 md:pb-40 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-7xl">
      <div class="inline-flex items-center px-5 py-2 bg-white rounded-full mb-12">
        <span class="block w-2 h-2 mr-2 rounded-full bg-blue-500"></span>
        <span class="uppercase text-sm font-medium tracking-tight">CUSTOMER REVIEWS</span>
      </div>
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -mx-4">
            <div x-ref="slide1" class="flex-shrink-0 w-full px-4">
                <p class="font-heading text-3xl sm:text-4xl md:text-5xl font-medium mb-16 text-white">“Tried a lot, find the best Tried a lot. Choose this one. A real nice tools and app. It comes with a few free plug-ins that will be more than enough for beginners. For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but suncealand makes it quite easy to set them up.”</p>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full px-4">
                <p class="font-heading text-3xl sm:text-4xl md:text-5xl font-medium mb-16 text-white">“After extensive research and experimentation, I found the ultimate solution. This tool surpasses all others with its intuitive interface and powerful features. Plus, it offers a range of built-in plugins that cater to beginners' needs without breaking the bank. Advanced users can enhance their experience further with additional plugins.”</p>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full px-4">
                <p class="font-heading text-3xl sm:text-4xl md:text-5xl font-medium mb-16 text-white">“With a plethora of options on the market, I meticulously evaluated each one before finding the gem among them. This tool not only meets but exceeds expectations, offering a comprehensive suite of functionalities. Beginners will appreciate the included plugins, which provide a solid foundation for their journey.”</p>
            </div>
            <div x-ref="slide4" class="flex-shrink-0 w-full px-4">
                <p class="font-heading text-3xl sm:text-4xl md:text-5xl font-medium mb-16 text-white">“Diving deep into the sea of options, I surfaced with the perfect solution. This tool stands out for its unmatched performance and versatility, offering a seamless user experience. Beginners will find ample support with the included plugins, while advanced users can tailor their setup with additional plugins available for purchase.”</p>
            </div>
        </div>
      </div>
      <div class="inline-block py-3 px-10 mb-5 bg-gray-800 rounded-4xl">
        <div class="flex items-center justify-center">
          <a x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="group relative inline-flex items-center h-18 mr-4 sm:mr-8" href="#">
            <span class="hidden text-gray-800 group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100" :class="{ 'hidden opacity-0 scale-50': activeSlide != 0, 'opacity-100 scale-100': activeSlide == 0 }">
              <svg width="46" height="31" viewBox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
            <img class="w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300" :class="{ 'scale-125': activeSlide == 01 }" src="suncealand-assets/images/avatar-review-man.png" alt="">
            <div class="min-w-max text-center absolute top-full left-1/2 mt-8 transform -translate-x-1/2" :class="{ 'hidden': activeSlide != 0 }">
                <h4 class="text-xl font-medium text-white">Glen Harres</h4>
                <span class="text-white">Spotify</span>
            </div>
        </a>
          <a x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="group relative inline-flex items-center h-18 mr-4 sm:mr-8" href="#">
            <span class="hidden text-gray-800 group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100" :class="{ 'hidden opacity-0 scale-50': activeSlide != 1, 'opacity-100 scale-100': activeSlide == 1 }">
              <svg width="46" height="31" viewBox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
            <img class="w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300" :class="{ 'scale-125': activeSlide == 1 }" src="suncealand-assets/images/avatar-circle-column-reviews2.png" alt="">
            <div class="hidden min-w-max text-center absolute top-full left-1/2 mt-8 transform -translate-x-1/2" :class="{ 'hidden': activeSlide != 1 }">
                <h4 class="text-xl font-medium text-white">Jenna Park</h4>
                <span class="text-white">Adobe</span>
            </div>
          </a>
          <a x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="group relative inline-flex items-center h-18 mr-4 sm:mr-8" href="#">
            <span class="hidden text-gray-800 group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100" :class="{ 'hidden opacity-0 scale-50': activeSlide != 2, 'opacity-100 scale-100': activeSlide == 2 }">
              <svg width="46" height="31" viewBox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
            <img class="w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300" :class="{ 'scale-125': activeSlide == 2 }" src="suncealand-assets/images/avatar-circle-column-reviews3.png" alt="">
            <div class="hidden min-w-max text-center absolute top-full left-1/2 mt-8 transform -translate-x-1/2" :class="{ 'hidden': activeSlide != 2 }">
                <h4 class="text-xl font-medium text-white">Marcus Wong</h4>
                <span class="text-white">Microsoft</span>
            </div>
          </a>
          <a x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="group relative inline-flex items-center h-18" href="#">
            <span class="hidden text-gray-800 group-hover:opacity-100 absolute bottom-full left-1/2 -translate-x-1/2 transition duration-300 transform group-hover:scale-100" :class="{ 'hidden opacity-0 scale-50': activeSlide != 3, 'opacity-100 scale-100': activeSlide == 3 }">
              <svg width="46" height="31" viewBox="0 0 46 31" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M19.9258 1.69293C21.5251 -0.228204 24.4749 -0.228203 26.0742 1.69293L44.3866 23.6909C46.5557 26.2965 44.7027 30.25 41.3124 30.25L4.68763 30.25C1.29725 30.25 -0.555695 26.2965 1.61343 23.6908L19.9258 1.69293Z" fill="currentColor"></path>
              </svg>
            </span>
            <img class="w-12 h-12 rounded-full object-cover transform group-hover:scale-125 transition duration-300" :class="{ 'scale-125': activeSlide == 3 }" src="suncealand-assets/images/avatar-circle-column-reviews2.png" alt="">
            <div class="hidden min-w-max text-center absolute top-full left-1/2 mt-8 transform -translate-x-1/2" :class="{ 'hidden': activeSlide != 3 }">
                <h4 class="text-xl font-medium text-white">Emily Chen</h4>
                <span class="text-white">Google</span>
            </div>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>