<section class="py-26 bg-white relative overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="absolute top-0 md:h-full left-0 w-1/2 md:w-1/3" src="nigodo-assets/background-elements/pattern-circle-big-indigo-light-left.svg" alt="">
  <img class="absolute top-0 md:h-full right-0 w-1/2 md:w-1/3" src="nigodo-assets/background-elements/pattern-circle-big-indigo-light-right.svg" alt="">
  <div class="container px-4 mx-auto relative">
    <div class="flex flex-wrap -mx-4 items-center">
      <div class="w-full md:w-1/2 px-4 mb-10 md:mb-0">
        <img class="block w-full max-w-lg mx-auto h-128 object-cover border-3 border-indigo-900 rounded-2xl shadow-md" src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=387&amp;q=80" alt="">
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="mb-6 text-indigo-300 opacity-10">
          <svg width="75" height="64" viewBox="0 0 75 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M74.1252 0.631112L72.2546 13.9596C68.5132 13.6478 65.4734 14.2714 63.1351 15.8303C60.7967 17.3112 59.1599 19.4937 58.2246 22.3776C57.3672 25.1836 57.2113 28.4573 57.7569 32.1986H74.1252V64H42.3239V32.1986C42.3239 20.9746 44.935 12.4787 50.1573 6.71079C55.3796 0.864946 63.3689 -1.16161 74.1252 0.631112ZM31.8014 0.631112L29.9307 13.9596C26.1894 13.6478 23.1495 14.2714 20.8112 15.8303C18.4729 17.3112 16.836 19.4937 15.9007 22.3776C15.0433 25.1836 14.8874 28.4573 15.433 32.1986H31.8014V64H0V32.1986C0 20.9746 2.61114 12.4787 7.83342 6.71079C13.0557 0.864946 21.045 -1.16161 31.8014 0.631112Z" fill="currentColor"></path>
          </svg>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12">The best solution for anyone who wants to work a flexible schedule but still earn a full-time income.</h1>
                    <h4 class="text-xl font-extrabold">Macauley Herring</h4>
                    <span class="block mb-12 text-gray-400 font-bold">CEO &amp; Founder at Nigodo</span>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12">Empowering Independence: A Game-Changer for Balancing Work and Life.</h1>
                    <h4 class="text-xl font-extrabold">Sienna Hawthorne</h4>
                    <span class="block mb-12 text-gray-400 font-bold">Co-Founder of FlexPro Solutions</span>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full">
                    <h1 class="max-w-md text-2xl lg:text-3xl font-extrabold font-heading mb-12">Unlocking Freedom: The Ultimate Answer to Flexibility and Financial Stability.</h1>
                    <h4 class="text-xl font-extrabold">Oliver Tate</h4>
                    <span class="block mb-12 text-gray-400 font-bold">Founder &amp; CEO of FlexEarn Technologies</span>
                </div>
            </div>
        </div>
        <div class="flex items-center">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-4 h-4 mr-4 bg-indigo-500 rounded-full" :class="{ 'bg-indigo-100 hover:bg-indigo-200': activeSlide != 0, 'bg-indigo-500': activeSlide == 0 }"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-4 h-4 mr-4 bg-indigo-100 hover:bg-indigo-200 rounded-full" :class="{ 'bg-indigo-100 hover:bg-indigo-200': activeSlide != 1, 'bg-indigo-500': activeSlide == 1 }"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-4 h-4 mr-4 bg-indigo-100 hover:bg-indigo-200 rounded-full" :class="{ 'bg-indigo-100 hover:bg-indigo-200': activeSlide != 2, 'bg-indigo-500': activeSlide == 2 }"></button>
        </div>
      </div>
    </div>
  </div>
</section>