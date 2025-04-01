<section class="relative bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="relative">
    <img class="absolute bottom-0 left-0 hidden lg:block" src="coleos-assets/images/men-side.png" alt="">
    <img class="absolute bottom-0 right-0" src="coleos-assets/images/shoe-right-half.png" alt="">
    <div class="relative">
      <div class="container mx-auto px-4">
        <div class="pt-24 pb-20 text-center sm:flex items-center justify-between gap-2">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="group hidden sm:inline-block">
            <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-white rounded-full group-hover:bg-purple-500 transition duration-200">
              <div class="text-rhino-500 group-hover:text-white transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                  <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
          </button>
          <div class="max-w-xs md:max-w-md lg:max-w-xl mx-auto">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="mb-8 flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-white font-semibold mb-8">Take care of your performance every day.</h1>
                        <p class="max-w-md mx-auto mb-8 text-rhino-300 text-sm lg:text-base">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-white font-semibold mb-8">The Daily Grind: Cultivating Peak Performance.</h1>
                        <p class="max-w-md mx-auto mb-8 text-rhino-300 text-sm lg:text-base">Empower Yourself with Consistent Self-Care and Growth Practices to Sustain Optimal Performance Levels Every Day.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-white font-semibold mb-8">Brand Brilliance: Crafting a Compelling Identity.</h1>
                        <p class="max-w-md mx-auto mb-8 text-rhino-300 text-sm lg:text-base">Strategies for Developing a Beloved Brand and Maintaining Integrity Through Thoughtful Presentation and Customer-Centric Values.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-white font-semibold mb-8">Innovation Avenue: Paving the Way for Success.</h1>
                        <p class="max-w-md mx-auto mb-8 text-rhino-300 text-sm lg:text-base">Adaptability and Creativity as Cornerstones of Business Evolution: Embrace Change and Forge New Paths to Stay Ahead in Dynamic Markets.</p>
                    </div>
                    <div x-ref="slide5" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-heading text-white font-semibold mb-8">Nurturing Customer Connections.</h1>
                        <p class="max-w-md mx-auto mb-8 text-rhino-300 text-sm lg:text-base">Building Trust and Loyalty Through Meaningful Engagement: Cultivate Authentic Relationships and Provide Value to Customers at Every Interaction.</p>
                    </div>
                </div>
            </div>
            <div class="flex items-center justify-center flex-wrap gap-6 mb-24">
              <a class="inline-flex h-12 py-1 px-6 items-center text-center text-sm font-medium text-white rounded-sm bg-purple-500 hover:bg-purple-600 transition duration-200" href="#">Start Buying</a>
              <a class="flex items-center gap-2 group" href="#">
                <div class="text-white group-hover:text-opacity-80 transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M4.16699 10H15.8337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M16.6663 10C16.6664 10.0826 16.6508 10.1643 16.6203 10.2406C16.5898 10.3169 16.545 10.3862 16.4886 10.4445L11.8685 15.2326C11.7548 15.3504 11.6005 15.4167 11.4396 15.4167C11.2787 15.4167 11.1244 15.3504 11.0107 15.2326C10.8969 15.1147 10.833 14.9548 10.833 14.7881C10.833 14.6214 10.8969 14.4615 11.0107 14.3436L15.2019 10L11.0107 5.65641C10.8969 5.53853 10.833 5.37864 10.833 5.21193C10.833 5.04522 10.8969 4.88533 11.0107 4.76745C11.1244 4.64957 11.2787 4.58334 11.4396 4.58334C11.6005 4.58334 11.7547 4.64956 11.8685 4.76745L16.4886 9.55554C16.545 9.61384 16.5898 9.68312 16.6203 9.75939C16.6508 9.83567 16.6664 9.91744 16.6663 10Z" fill="currentColor"></path>
                  </svg>
                </div>
                <span class="text-sm text-white font-medium group-hover:text-opacity-80 transition duration-200">Check our Catalog</span>
              </a>
            </div>
            <div class="flex justify-center gap-3">
              <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="rounded-full w-3 h-3 bg-purple-500" :class="{'bg-purple-500': activeSlide == 0, 'bg-transparent border border-rhino-400': activeSlide != 0}"></button>
              <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 1, 'bg-transparent border border-rhino-400': activeSlide != 1}"></button>
              <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 2, 'bg-transparent border border-rhino-400': activeSlide != 2}"></button>
              <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 3, 'bg-transparent border border-rhino-400': activeSlide != 3}"></button>
              <button x-on:click="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 4, 'bg-transparent border border-rhino-400': activeSlide != 4}"></button>
            </div>
          </div>
          <div class="sm:hidden flex mt-14 items-center justify-center">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="group inline-block mr-4">
              <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-white rounded-full group-hover:bg-purple-500 transition duration-200">
                <div class="text-rhino-500 group-hover:text-white transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M8.5002 12.8L14.2002 18.4C14.6002 18.8 15.2002 18.8 15.6002 18.4C16.0002 18 16.0002 17.4 15.6002 17L10.7002 12L15.6002 7C16.0002 6.6 16.0002 6 15.6002 5.6C15.4002 5.4 15.2002 5.3 14.9002 5.3C14.6002 5.3 14.4002 5.4 14.2002 5.6L8.5002 11.2C8.1002 11.7 8.1002 12.3 8.5002 12.8C8.5002 12.7 8.5002 12.7 8.5002 12.8Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </button>
            <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="group inline-block">
              <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-white rounded-full group-hover:bg-purple-500 transition duration-200">
                <div class="text-rhino-500 group-hover:text-white transition duration-200">
                  <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                  </svg>
                </div>
              </div>
            </button>
          </div>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="group hidden sm:inline-block">
            <div class="w-10 h-10 lg:h-16 lg:w-16 flex items-center justify-center bg-white rounded-full group-hover:bg-purple-500 transition duration-200">
              <div class="text-rhino-500 group-hover:text-white transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                  <path d="M15.5397 11.29L9.87974 5.64C9.78677 5.54627 9.67617 5.47188 9.55431 5.42111C9.43246 5.37034 9.30175 5.3442 9.16974 5.3442C9.03773 5.3442 8.90702 5.37034 8.78516 5.42111C8.6633 5.47188 8.5527 5.54627 8.45974 5.64C8.27349 5.82736 8.16895 6.08081 8.16895 6.345C8.16895 6.60918 8.27349 6.86264 8.45974 7.05L13.4097 12.05L8.45974 17C8.27349 17.1874 8.16895 17.4408 8.16895 17.705C8.16895 17.9692 8.27349 18.2226 8.45974 18.41C8.55235 18.5045 8.6628 18.5797 8.78467 18.6312C8.90655 18.6826 9.03743 18.7094 9.16974 18.71C9.30204 18.7094 9.43293 18.6826 9.5548 18.6312C9.67668 18.5797 9.78712 18.5045 9.87974 18.41L15.5397 12.76C15.6412 12.6664 15.7223 12.5527 15.7777 12.4262C15.8331 12.2997 15.8617 12.1631 15.8617 12.025C15.8617 11.8869 15.8331 11.7503 15.7777 11.6238C15.7223 11.4973 15.6412 11.3836 15.5397 11.29Z" fill="currentColor"></path>
                </svg>
              </div>
            </div>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>