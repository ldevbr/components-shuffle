<section class="relative bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 5 }">
  <div class="relative">
    <img class="absolute bottom-0 right-0" src="coleos-assets/images/shoe-right-half.png" alt="">
    <div class="relative">
      <div class="container px-4 mx-auto pt-24 pb-20">
        <div class="max-w-sm sm:max-w-md lg:max-w-xl">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="mb-8 flex transition-transform duration-500 ease-in-out -m-5">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-heading text-white font-semibold mb-8">Take care of your performance every day.</h1>
                        <p class="max-w-sm lg:max-w-md mb-8 text-rhino-300 text-sm lg:text-base">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-heading text-white font-semibold mb-8">The Daily Grind: Cultivating Peak Performance.</h1>
                        <p class="max-w-sm lg:max-w-md mb-8 text-rhino-300 text-sm lg:text-base">Empower Yourself with Consistent Self-Care and Growth Practices to Sustain Optimal Performance Levels Every Day.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-heading text-white font-semibold mb-8">Brand Brilliance: Crafting a Compelling Identity.</h1>
                        <p class="max-w-sm lg:max-w-md mb-8 text-rhino-300 text-sm lg:text-base">Strategies for Developing a Beloved Brand and Maintaining Integrity Through Thoughtful Presentation and Customer-Centric Values.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-heading text-white font-semibold mb-8">Innovation Avenue: Paving the Way for Success.</h1>
                        <p class="max-w-sm lg:max-w-md mb-8 text-rhino-300 text-sm lg:text-base">Adaptability and Creativity as Cornerstones of Business Evolution: Embrace Change and Forge New Paths to Stay Ahead in Dynamic Markets.</p>
                    </div>
                    <div x-ref="slide5" class="flex-shrink-0 w-full p-5">
                        <h1 class="text-3xl xs:text-4xl sm:text-5xl md:text-6xl font-heading text-white font-semibold mb-8">Nurturing Customer Connections.</h1>
                        <p class="max-w-sm lg:max-w-md mb-8 text-rhino-300 text-sm lg:text-base">Building Trust and Loyalty Through Meaningful Engagement: Cultivate Authentic Relationships and Provide Value to Customers at Every Interaction.</p>
                    </div>
                </div>
            </div>
          <div class="flex items-center flex-wrap gap-6 mb-24">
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
          <div class="flex gap-3">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="rounded-full w-3 h-3 bg-purple-500" :class="{'bg-purple-500': activeSlide == 0, 'bg-transparent border border-rhino-400': activeSlide != 0}"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 1, 'bg-transparent border border-rhino-400': activeSlide != 1}"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 2, 'bg-transparent border border-rhino-400': activeSlide != 2}"></button>
            <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 3, 'bg-transparent border border-rhino-400': activeSlide != 3}"></button>
            <button x-on:click="activeSlide = 4, slideWidth = $refs['slide5'].offsetWidth * 4" class="rounded-full w-3 h-3 bg-transparent border border-rhino-400" :class="{'bg-purple-500': activeSlide == 4, 'bg-transparent border border-rhino-400': activeSlide != 4}"></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>