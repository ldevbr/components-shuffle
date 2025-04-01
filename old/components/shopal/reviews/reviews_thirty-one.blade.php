<section class="pt-16 pb-14 bg-indigo-500" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-6xl mx-auto">
      <div class="flex flex-wrap items-center justify-between -mx-4">
        <div class="hidden lg:block w-auto px-4">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="group flex items-center justify-center transform -translate-y-1 -translate-x-1 transition duration-500 h-16 w-16 rounded-full bg-gray-900">
            <div class="inline-flex z-10 items-center justify-center absolute top-0 left-0 h-16 w-16 transform -translate-y-1 -translate-x-1 group-hover:-translate-y-0 group-hover:-translate-x-0 bg-green-500 rounded-full transition-all duration-300">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM13.5 10.75H8.31L10.03 12.47C10.32 12.76 10.32 13.24 10.03 13.53C9.88 13.68 9.69 13.75 9.5 13.75C9.31 13.75 9.12 13.68 8.97 13.53L5.97 10.53C5.68 10.24 5.68 9.76 5.97 9.47L8.97 6.47C9.26 6.18 9.74 6.18 10.03 6.47C10.32 6.76 10.32 7.24 10.03 7.53L8.31 9.25H13.5C13.91 9.25 14.25 9.59 14.25 10C14.25 10.41 13.91 10.75 13.5 10.75Z" fill="black"></path>
              </svg>
            </div>
          </button>
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="max-w-3xl mx-auto">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <img class="w-16 h-16 mb-6 rounded-full border-2 border-black shadow img-fluid" src="shopal-assets/images/avatar-men.png" alt="">
                              <h5 class="text-xl font-black mb-1 text-white">Danny Bailey</h5>
                              <span class="font-bold text-white">CEO &amp; Founder</span>
                            </div>
                          </div>
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-white">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales. Sed a ex accumsan, pellentesque sem eget, scelerisque dolor.</p>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <img class="w-16 h-16 mb-6 rounded-full border-2 border-black shadow img-fluid" src="shopal-assets/images/avatar-men.png" alt="">
                              <h5 class="text-xl font-black mb-1 text-white">Sarah Johnson</h5>
                              <span class="font-bold text-white">Web Developer</span>
                            </div>
                          </div>
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-white">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce eleifend consequat lectus, eget pretium ligula vestibulum eu. Sed eget sapien nec est vehicula rhoncus. Phasellus auctor nulla a mi fermentum, at consectetur dui tristique.</p>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <div class="flex flex-wrap items-center justify-between -mx-4">
                          <div class="w-full md:w-1/3 px-4 mb-8 md:mb-0">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <img class="w-16 h-16 mb-6 rounded-full border-2 border-black shadow img-fluid" src="shopal-assets/images/avatar-men.png" alt="">
                              <h5 class="text-xl font-black mb-1 text-white">Alex Chen</h5>
                              <span class="font-bold text-white">Designer</span>
                            </div>
                          </div>
                          <div class="w-full md:w-2/3 xl:w-auto px-4">
                            <div class="max-w-md mx-auto lg:mx-0">
                              <p class="text-lg font-bold text-white">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus id eros felis. Integer sed dapibus velit. Nam nec convallis est. Proin vel ex eu orci laoreet tempor. Nullam eu nunc id mauris blandit hendrerit. In hac habitasse platea dictumst.</p>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
        </div>
        <div class="lg:hidden w-full px-4 mt-16">
          <div class="flex items-center justify-center">
            <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="group flex mr-6 items-center justify-center transform -translate-y-1 -translate-x-1 transition duration-500 h-16 w-16 rounded-full bg-gray-900">
              <div class="inline-flex z-10 items-center justify-center absolute top-0 left-0 h-16 w-16 transform -translate-y-1 -translate-x-1 group-hover:-translate-y-0 group-hover:-translate-x-0 bg-green-500 rounded-full transition-all duration-300">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10 0C4.48 0 0 4.48 0 10C0 15.52 4.48 20 10 20C15.52 20 20 15.52 20 10C20 4.48 15.52 0 10 0ZM13.5 10.75H8.31L10.03 12.47C10.32 12.76 10.32 13.24 10.03 13.53C9.88 13.68 9.69 13.75 9.5 13.75C9.31 13.75 9.12 13.68 8.97 13.53L5.97 10.53C5.68 10.24 5.68 9.76 5.97 9.47L8.97 6.47C9.26 6.18 9.74 6.18 10.03 6.47C10.32 6.76 10.32 7.24 10.03 7.53L8.31 9.25H13.5C13.91 9.25 14.25 9.59 14.25 10C14.25 10.41 13.91 10.75 13.5 10.75Z" fill="black"></path>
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
        <div class="hidden lg:block w-auto px-4">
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
  </div>
</section>