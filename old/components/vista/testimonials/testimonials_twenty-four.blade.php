<section class="bg-darkGreen-900 pt-20 pb-44" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <img class="mx-auto mb-10" src="vista-assets/images/testimonials/quote.svg" alt="">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                    <div class="inline-block w-full whitespace-normal">
                        <h1 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                            <span>We’re </span>
                            <span class="text-green-500">very happy</span>
                            <span>that they are created this amazing bookkeeping software.</span>
                        </h1>
                    </div>
                    <div class="inline-block w-full whitespace-normal">
                        <h1 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                            <span>Excited to</span>  
                            <span class="text-green-500">Announce the Arrival</span>
                            <span>of This Fantastic Bookkeeping Software.</span>
                        </h1>
                    </div>
                    <div class="inline-block w-full whitespace-normal">
                        <h1 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                            <span>Delighted to</span>
                            <span class="text-green-500">Introduce This</span>
                            <span>Exceptional Bookkeeping Software Creation.</span>
                        </h1>
                    </div>
                </div>
            </div>
            <div class="w-px h-20 mx-auto bg-white bg-opacity-20 mb-6"></div>
            <div class="flex justify-between gap-4 mb-8 sm:mb-0">
                <div class="hidden sm:block">
                    <a href="#" x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                        <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                        <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                </div>
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                        <div class="inline-block w-full whitespace-normal">
                            <div class="rounded-full mx-auto bg-white bg-opacity-10 py-2 pl-2 pr-8 flex gap-4 w-60">
                                <img class="h-12" src="vista-assets/images/testimonials/avatar.png" alt="">
                                <div>
                                    <p class="text-white font-semibold">Cooper Levin</p>
                                    <p class="text-gray-400 text-sm">Founder of AIME Inc.</p>
                                </div>
                            </div>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <div class="rounded-full mx-auto bg-white bg-opacity-10 py-2 pl-2 pr-8 flex gap-4 w-60">
                                <img class="h-12" src="vista-assets/images/testimonials/avatar.png" alt="">
                                <div>
                                    <p class="text-white font-semibold">David Dobryk</p>
                                    <p class="text-gray-400 text-sm">Founder &amp; CEO</p>
                                </div>
                            </div>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <div class="rounded-full mx-auto bg-white bg-opacity-10 py-2 pl-2 pr-8 flex gap-4 w-60">
                                <img class="h-12" src="vista-assets/images/testimonials/avatar.png" alt="">
                                <div>
                                    <p class="text-white font-semibold">Milena Graz</p>
                                    <p class="text-gray-400 text-sm">Head of Technology</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="hidden sm:block">
                    <a href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                        <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                        <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
            <div class="flex sm:hidden justify-center gap-4">
                <a href="#" x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                    <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                    <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </a>
                <a href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                    <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                    <div class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </div>
</section>