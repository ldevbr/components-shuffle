<section x-data="{ activeSlide: 1, slideCount: 3 }" class="p-4 bg-orange-50">
        <div class="py-16 px-4 sm:px-8 bg-teal-900 rounded-3xl">
            <div class="container mx-auto px-4">
                <div class="flex mb-4 items-center">
                    <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <circle cx="4" cy="4" r="4" fill="#BEF264"></circle>
                    </svg>                        
                    <span class="inline-block ml-2 text-sm font-medium text-white">Testimonials</span>                        
                </div>
                <div class="border-t border-white border-opacity-25 pt-16">
                    <div class="max-w-md mx-auto md:max-w-none">
                        <div class="flex flex-wrap items-center -mx-4">
                            <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
                                <div class="max-w-lg mx-auto md:mr-0 overflow-hidden">
                                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500">
                                        <div class="flex-shrink-0 px-4 w-full">
                                            <h4 class="text-3xl lg:text-4xl font-medium text-white mb-10">“Flow transformed my energy use. Efficient, green tech, outstanding service!”</h4>
                                            <span class="block text-xl font-medium text-white">Jenny Wilson</span>
                                            <span class="block mb-12 lg:mb-32 text-lg text-gray-500">Solar energy service</span>
                                        </div>
                                        <div class="flex-shrink-0 px-4 w-full">
                                            <h4 class="text-3xl lg:text-4xl font-medium text-white mb-10">“Efficient, green tech, outstanding service”</h4>
                                            <span class="block text-xl font-medium text-white">John Jones</span>
                                            <span class="block mb-12 lg:mb-32 text-lg text-gray-500">CE0 Solar Company</span>
                                        </div>
                                        <div class="flex-shrink-0 px-4 w-full">
                                            <h4 class="text-3xl lg:text-4xl font-medium text-white mb-10">“Flow transformed my energy use, efficient, green tech, outstanding service.”</h4>
                                            <span class="block text-xl font-medium text-white">James Harrison</span>
                                            <span class="block mb-12 lg:mb-32 text-lg text-gray-500">Developer</span>
                                        </div>
                                    </div>
                                    <div>
                                        <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="inline-block mr-4 text-gray-700 hover:text-lime-500">
                                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M24.4 16H7.59998" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M16 24.4L7.59998 16L16 7.59998" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>                                    
                                        </button>
                                        <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-block text-gray-700 hover:text-lime-500">
                                            <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M7.59998 16H24.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M16 7.59998L24.4 16L16 24.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>                                                                  
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div class="w-full md:w-1/2 px-4">
                                <div class="max-w-lg mx-auto md:mr-0 overflow-hidden">
                                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500">
                                        <img class="block flex-shrink-0 w-full px-4" src="flow-assets/testimonials/photo-lg.png" alt="">
                                        <img class="block flex-shrink-0 w-full px-4" src="flow-assets/testimonials/photo-lg.png" alt="">
                                        <img class="block flex-shrink-0 w-full px-4" src="flow-assets/testimonials/photo-lg.png" alt="">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>