<section class="py-24" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl mx-auto mb-20 text-center">
      <h2 class="text-4xl md:text-5xl font-heading mb-6" >Testimonials</h2>
      <p class="leading-8" >This UI Kit uses attractive colors and modern typography to make you look good, no matter what business you’re in.</p>
    </div>
    <div class="relative">
        <div class="relative z-10 hidden lg:block lg:absolute top-1/2 transform -translate-y-1/2">
            <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
                <img src="pstls-assets/icons/testimonials-arrow-left.svg" alt="">
            </button>
        </div>
        <div class="relative z-10 hidden lg:block lg:absolute right-0 top-1/2 transform -translate-y-1/2">
            <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
                <img src="pstls-assets/icons/testimonials-arrow-right.svg" alt="">
            </button>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap justify-center -mx-4 items-center">
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle.png" alt="" >
                                <p class="text-xl font-heading"  >Sophie Kovalsky</p><span class="text-sm text-gray-500" >UI/UX Designer</span>
                                <p class="leading-8 mt-6" >Many people were hoping that if the Democrats won control of Congress they would reverse the online</p>
                            </div>
                        </div>
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle-2.png" alt="" >
                                <p class="text-xl font-heading"  >John Doe</p><span class="text-sm text-gray-500" >Front-end developer</span>
                                <p class="leading-8 mt-6" >Many people were hoping that if the Democrats won control of Congress they would reverse the online</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap justify-center -mx-4 items-center">
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle.png" alt="" >
                                <p class="text-xl font-heading"  >Alex Johnson</p><span class="text-sm text-gray-500" >Software Engineer</span>
                                <p class="leading-8 mt-6" >Many stakeholders anticipated that with the advancement in AI technology, it would revolutionize the healthcare industry</p>
                            </div>
                        </div>
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle-2.png" alt="" >
                                <p class="text-xl font-heading"  >Emily Chen</p><span class="text-sm text-gray-500" >Marketing Manager</span>
                                <p class="leading-8 mt-6" >Numerous analysts predicted that with the rise of e-commerce, traditional retail would face significant challenges in the coming years</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <div class="flex flex-wrap justify-center -mx-4 items-center">
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle.png" alt="" >
                                <p class="text-xl font-heading"  >Marcus Rivera</p><span class="text-sm text-gray-500" >Data Scientist</span>
                                <p class="leading-8 mt-6" >Several experts were expecting that with the increasing use of renewable energy sources, fossil fuels would gradually decline in importance</p>
                            </div>
                        </div>
                        <div class="w-full sm:w-1/2 lg:w-5/12 mb-14 sm:mb-0">
                            <div class="max-w-sm mx-auto text-center"><img class="mb-4 mx-auto" src="pstls-assets/images/testimonials/testimonials-4-photo-circle-2.png" alt="" >
                                <p class="text-xl font-heading"  >Sarah Patel</p><span class="text-sm text-gray-500" >Product Manager</span>
                                <p class="leading-8 mt-6" >A lot of consumers were optimistic that with the launch of the latest smartphone models, they would experience a significant improvement in battery life and performance</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="lg:hidden w-full flex mt-12 justify-around">
            <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
                <img src="pstls-assets/icons/testimonials-arrow-left.svg" alt="">
            </button>
            <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
                <img src="pstls-assets/icons/testimonials-arrow-right.svg" alt="">
            </button>
        </div>
    </div>
  </div>
</section>