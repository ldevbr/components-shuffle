<section x-data="{ activeSlide: 1, slideCount: 3 }" class="pt-12 lg:pt-24 bg-orange-50">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewBox="0 0 8 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="#BEF264"></circle>
                </svg>                    
                <span class="inline-block ml-2 text-sm font-medium text-teal-900">Solutions</span>                        
            </div>
            <div class="border-t pt-16">
                <div>
                    <h1 class="font-heading text-4xl sm:text-5xl md:text-6xl mb-6">Key to clean future</h1>
                    <p class="text-lg text-gray-700">Our commitment to green energy is paving the way for a cleaner, healthier planet.</p>
                </div>
            </div>
        </div>
        <div class="px-4 pb-4 mt-12 md:mt-24">
            <div class="py-12 md:py-16 bg-teal-900 rounded-3xl">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-16 md:mb-0">
                            <div class="max-w-lg lg:pt-14">
                                <h1 class="font-heading text-4xl sm:text-5xl text-white mb-6">Solar Energy</h1>
                                <p class="text-lg text-white opacity-80 mb-10">Solar panels convert sunlight into electricity. Photovoltaic (PV) cells on these panels capture the energy from the sun and convert it into electrical power.</p>
                                <a href="#" class="inline-flex mb-20 py-4 px-6 items-center justify-center text-lg font-medium text-black border border-lime-500 hover:border-white bg-lime-500 hover:bg-white rounded-full transition duration-200">Learn more</a>
                                <div>
                                    <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="inline-block mr-4 text-white opacity-80 hover:text-lime-500 hover:opacity-100">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M24.4001 16H7.6001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16.0001 24.4L7.6001 16L16.0001 7.59998" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>                                        
                                    </button>
                                    <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="inline-block text-white opacity-80 hover:text-lime-500 hover:opacity-100">
                                        <svg width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M7.6001 16H24.4001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                            <path d="M16 7.59998L24.4 16L16 24.4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        </svg>                                                                           
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <div class="md:w-116 md:h-116 md:ml-auto rounded-2xl overflow-hidden">
                                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500">
                                    <img class="block flex-shrink-0 w-full px-4" src="flow-assets/features/image-right.png" alt="">
                                    <img class="block flex-shrink-0 w-full px-4" src="flow-assets/features/image-right.png" alt="">
                                    <img class="block flex-shrink-0 w-full px-4" src="flow-assets/features/image-right.png" alt="">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>