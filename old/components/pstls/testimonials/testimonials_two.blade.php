<section class="py-24 overflow-hidden relative" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
    <img class="absolute top-0 left-0" src="pstls-assets/images/testimonials/testimonial-1-shadow.png" alt="">
    <div class="container px-4 mx-auto">
        <div class="flex flex-wrap -mx-4 items-center">
        <div class="w-full md:w-1/2 lg:w-2/5 px-4 mb-20 lg:mb-0">
            <div class="max-w-md"><img class="block mb-6" src="pstls-assets/icons/testimonials-quote.svg" alt="">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                        <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                            <h2 class="text-3xl md:text-4xl font-heading mb-12" >Recently, the US Federal government banned online casinos from operating in America by making it illegal to transfer money to them through any US bank or payment system.</h2>
                            <h5 class="text-xl font-heading mb-2" >Sophie Kowalsky</h5><span class="text-gray-500" >CTO at Shuffle</span>
                        </div>
                        <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                            <h2 class="text-3xl md:text-4xl font-heading mb-12" >Dive into the burgeoning trend of cryptocurrency-based casinos as a response to US government regulations on online gambling. Explore the financial implications and potential for growth in this evolving sector.</h2>
                            <h5 class="text-xl font-heading mb-2" >Alex Thompson</h5><span class="text-gray-500" >Financial Analyst at CryptoGuru</span>
                        </div>
                        <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                            <h2 class="text-3xl md:text-4xl font-heading mb-12" >Gain insights into how Shuffle, a leading online gaming platform, navigates the recent ban on US operations. Learn about the company's strategic adjustments and its plans for maintaining market relevance in the face of regulatory challenges.</h2>
                            <h5 class="text-xl font-heading mb-2" >Marcus Chen</h5><span class="text-gray-500" >Business Development Manager at Shuffle</span>
                        </div>
                        <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                            <h2 class="text-3xl md:text-4xl font-heading mb-12" >Join legal expert Emily Rodriguez as she unpacks the complexities of the US government's crackdown on online casinos. Delve into the legal intricacies, potential loopholes, and broader implications.</h2>
                            <h5 class="text-xl font-heading mb-2" >Emily Rodriguez</h5><span class="text-gray-500" >Legal Counsel at GambleSafe</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-3/5 xl:w-7/12 px-4">
            <div class="relative pt-12 max-w-lg">
            <div class="absolute px-80 h-full top-0 left-1/2 xl:-ml-16" style="background-image: url('pstls-assets/images/testimonials/colors.png'); background-size: cover;" ></div>
            <img class="relative" src="pstls-assets/images/testimonials/woman.jpeg" alt="" style="z-index: 1" >
            <div class="relative flex justify-around xl:justify-start">
                <div class="xl:ml-4 mt-4">
                <ul class="flex">
                    <li class="mr-2"><a x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="block w-2 h-2 bg-indigo-200 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 0, 'bg-gray-100': activeSlide != 0 }" href="#"></a></li>
                    <li class="mr-2"><a x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="block w-2 h-2 bg-gray-100 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 1, 'bg-gray-100': activeSlide != 1 }" href="#"></a></li>
                    <li class="mr-2"><a x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="block w-2 h-2 bg-gray-100 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 2, 'bg-gray-100': activeSlide != 2 }" href="#"></a></li>
                    <li><a x-on:click.prevent="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="block w-2 h-2 bg-gray-100 transform rotate-45" :class="{ 'bg-indigo-200': activeSlide == 3, 'bg-gray-100': activeSlide != 3 }" href="#"></a></li>
                </ul>
                </div>
                <div class="xl:ml-44 inline-flex">
                    <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex items-center justify-center h-12 w-12 bg-indigo-200 hover:bg-indigo-400">
                        <img src="pstls-assets/icons/testimonials-arrow-left.svg" alt="">
                    </button>
                    <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center h-12 w-12 bg-indigo-300 hover:bg-indigo-400">
                        <img src="pstls-assets/icons/testimonials-arrow-right.svg" alt="">
                    </button>
                </div>
            </div>
            </div>
        </div>
        </div>
    </div>
</section>