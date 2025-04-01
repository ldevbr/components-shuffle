<section class="bg-darkGreen-900" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="bg-gradient-to-t from-green-400 via-green-500 to-darkGreen-900 relative pt-24 pb-32">
        <div class="container mx-auto px-4">
            <img class="hidden lg:block absolute left-16 xl:left-36 2xl:left-56 3xl:left-128 top-40" src="vista-assets/images/hero/stars-pattern1.svg" alt="">
            <img class="hidden lg:block absolute right-4 xl:right-36 2xl:right-56 3xl:right-128 top-40" src="vista-assets/images/hero/stars-pattern2.svg" alt="">
            <div class="relative z-50">
                <h1 class="font-heading text-white text-center text-4xl sm:text-5xl md:text-7xl font-bold max-w-sm sm:max-w-lg md:max-w-3xl mx-auto mb-32">Our mission is to make bookkeeping simple</h1>
            </div>
            <div class="bg-darkGreen-900 rounded-2xl p-10">
                <div class="flex flex-wrap items-stretch -m-4">
                    <div class="w-full md:w-1/3 lg:w-1/2 p-4">
                        <div class="border-r border-transparent md:border-white md:border-opacity-10 flex flex-col justify-center h-full md:pr-4">
                            <p class="text-white text-center md:text-left text-opacity-50 mb-2">Investors</p>
                            <p class="text-white text-center md:text-left mx-auto md:mx-0 text-2xl font-semibold max-w-xs">Funded by industry-leading investors</p>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 lg:w-1/4 p-4">
                        <div class="border-r border-transparent md:border-white md:border-opacity-10 flex flex-col justify-center h-full md:pr-4">
                            <p class="text-white text-opacity-50 mb-2 text-center">Team members</p>
                            <p class="text-white text-5xl font-bold text-center">110</p>
                        </div>
                    </div>
                    <div class="w-full md:w-1/3 lg:w-1/4 p-4">
                        <div class="flex flex-col justify-center h-full">
                            <p class="text-white text-opacity-50 mb-2 text-center">Founded in</p>
                            <p class="text-white text-5xl font-bold text-center">2024</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="bg-darkGreen-900 pt-32 pb-40">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap -m-4 mb-56">
                <div class="w-full lg:w-1/2 p-4">
                    <p class="text-white text-xl font-medium mb-10">Our investors</p>
                    <div class="flex flex-wrap gap-8 mb-10">
                        <img class="h-6" src="vista-assets/images/logos/aurevo-logo.svg" alt="">
                        <img class="h-6" src="vista-assets/images/logos/syra-logo-light.svg" alt="">
                        <img class="h-6" src="vista-assets/images/logos/lume-logo.svg" alt="">
                    </div>
                    <div class="flex flex-wrap gap-8">
                        <img class="h-6" src="vista-assets/images/logos/acme-logo.svg" alt="">
                        <img class="h-6" src="vista-assets/images/logos/cronix-logo.svg" alt="">
                        <img class="h-6" src="vista-assets/images/logos/axiomatic-logo.svg" alt="">
                    </div>
                </div>
                <div class="w-full lg:w-1/2 p-4">
                    <p class="text-xl text-white max-w-3xl">
                        <span>Vista is more than a software;</span>
                        <span class="text-white text-opacity-50">it's the culmination of years of industry insight and dedication to revolutionize the way businesses manage their financial records. Built on the pillars of efficiency, accuracy, and collaboration, Vista sets a new standard for bookkeeping solutions, empowering businesses to navigate their financial landscape with ease and confidence.</span>
                    </p>
                </div>
            </div>
            <div class="max-w-3xl mx-auto">
                <img class="mx-auto mb-10 h-12" src="vista-assets/images/testimonials/quote.svg" alt="">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                        <div class="inline-block w-full whitespace-normal">
                            <h2 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                                <span>We’re </span>
                                <span class="text-green-500">very happy</span>
                                <span>that they are created this amazing bookkeeping software.</span>
                            </h2>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <h2 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                                <span>Excited to</span>  
                                <span class="text-green-500">Announce the Arrival</span>
                                <span>of This Fantastic Bookkeeping Software.</span>
                            </h2>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <h2 class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                                <span>Delighted to</span>
                                <span class="text-green-500">Introduce This</span>
                                <span>Exceptional Bookkeeping Software Creation.</span>
                            </h2>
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
    </div>
    <div class="bg-gradient-to-b from-green-400 via-green-500 to-darkGreen-900 relative overflow-hidden pt-28 pb-64">
        <div class="container mx-auto px-4">
            <h2 class="font-heading text-white text-center text-4xl md:text-5xl font-bold mb-4">Optimize your finances now</h2>
            <p class="text-white text-center text-lg mb-10">Take control of your money. Optimize your finances for a brighter tomorrow!</p>
            <div class="text-center">
                <a href="#" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                    <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                    <div class="relative z-50 flex items-center py-3 px-5 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                        <p class="mr-2 text-white">Get Started</p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
        <img class="absolute left-1/2 -bottom-36 transform -translate-x-1/2 object-cover" style="height:300px" src="vista-assets/images/about/vista-text.svg" alt="">
    </div>
</section>