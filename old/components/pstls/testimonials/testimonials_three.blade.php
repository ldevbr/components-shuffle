<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="py-24" style="background-image: url('pstls-assets/images/testimonials/testimonial-2-shadow.png'); background-size: cover; background-repeat: no-repeat; background-position: center" >
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto">
      <div class="flex flex-wrap -mx-4 mb-10 py-16 lg:py-20 px-6 lg:px-24 bg-black">
        <div class="w-full md:w-1/6 px-4 mb-6 md:mb-0"><img src="pstls-assets/icons/testimonials-quote.svg" alt=""></div>
        <div class="w-full md:w-5/6 px-4">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <h2 class="text-2xl md:text-4xl font-heading text-white mb-10" >Recently, the US Federal government banned online casinos from operating in America by making it illegal to transfer money to them through any US bank or payment system</h2>
                        <h5 class="text-xl font-heading text-white" >Sophie Kowalsky</h5><span class="text-gray-500" >CTO at Shuffle</span>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <h2 class="text-2xl md:text-4xl font-heading text-white mb-10" >Dive into the burgeoning trend of cryptocurrency-based casinos as a response to US government regulations on online gambling. Explore the financial implications and potential for growth in this evolving sector</h2>
                        <h5 class="text-xl font-heading text-white" >Alex Thompson</h5><span class="text-gray-500" >Financial Analyst at CryptoGuru</span>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <h2 class="text-2xl md:text-4xl font-heading text-white mb-10" >Gain insights into how Shuffle, a leading online gaming platform, navigates the recent ban on US operations. Learn about the company's strategic adjustments and its plans for maintaining market relevance in the face of regulatory challenges</h2>
                        <h5 class="text-xl font-heading text-white" >Marcus Chen</h5><span class="text-gray-500" >Business Development Manager at Shuffle</span>
                    </div>
                </div>
            </div>
          <div class="flex items-center mt-6">
            
            <a class="inline-block p-2 border-2 border-purple-400 mr-6 rounded-full" :class="{ 'border-purple-400': activeSlide == 0, 'border-transparent': activeSlide != 0 }" href="#">
              <img src="pstls-assets/images/testimonials/woman-circle.png" alt="" >
            </a>
            <a class="inline-block p-2 border-2 transparent mr-6 rounded-full" :class="{ 'border-purple-400': activeSlide == 1, 'border-transparent': activeSlide != 1 }" href="#">
              <img src="pstls-assets/images/testimonials/woman-2-circle.png" alt="" >
            </a>
            <a class="inline-block p-2 border-2 transparent rounded-full" :class="{ 'border-purple-400': activeSlide == 2, 'border-transparent': activeSlide != 2 }" href="#">
              <img src="pstls-assets/images/testimonials/man-circle.png" alt="" >
            </a>
          </div>
        </div>
      </div>
      <div>
        <ul class="flex justify-center">
          <li><a x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-2 h-2 mr-2 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 0, 'bg-indigo-100': activeSlide != 0 }" href="#"></a></li>
          <li><a x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block w-2 h-2 mr-2 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 1, 'bg-indigo-100': activeSlide != 1 }" href="#"></a></li>
          <li><a x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block w-2 h-2 mr-2 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 2, 'bg-indigo-100': activeSlide != 2 }" href="#"></a></li>
        </ul>
      </div>
    </div>
  </div>
</section>