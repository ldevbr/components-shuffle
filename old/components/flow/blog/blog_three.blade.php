<section x-data="{ showContent: false }" class="py-12 lg:py-24 bg-orange-50 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap items-center justify-between mb-20 -mx-4">
                <div class="w-full sm:w-2/3 px-4 mb-10 sm:mb-0">
                    <div class="sm:max-w-lg xl:max-w-none">
                        <h1 class="font-heading text-4xl xs:text-6xl mb-6">Learn more from our blog</h1>
                        <p class="text-lg text-gray-700">Our team boasts top green energy experts, driving innovation in sustainability.</p>
                    </div>
                </div>
                <div class="w-full sm:w-1/3 px-4 sm:text-right">
                    <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-black hover:text-white bg-lime-500 hover:bg-black border border-lime-500 hover:border-black rounded-full transition duration-300">See all</a>
                </div>
            </div>
            <div class="flex flex-wrap -mx-4 -mb-8 mt-20">
                <div class="w-full lg:w-1/2 px-4 mb-8">
                    <a href="#" class="block border hover:border-teal-700 rounded-2xl shadow hover:shadow-none overflow-hidden transition duration-200">
                        <img class="block w-full" src="flow-assets/blog/image-post2-1.png" alt="">
                        <div class="flex flex-col lg:h-80 py-8 pl-8 pr-10 bg-white">
                            <h4 class="text-3xl font-medium mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible po...</p>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Leslie Alexander</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/2 px-4 mb-8">
                    <a href="#" class="block border hover:border-teal-700 rounded-2xl shadow hover:shadow-none overflow-hidden transition duration-200">
                        <img class="block w-full" src="flow-assets/blog/image-post2-2.png" alt="">
                        <div class="flex flex-col lg:h-80 py-8 pl-8 pr-10 bg-white">
                            <h4 class="text-3xl font-medium mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible po...</p>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">Hydrogen: Fueling the Green Energy Revolution</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Leslie Alexander</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">From Trash to Treasure: The Promising World of Biomass Energy</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden flex flex-wrap -mx-4 -mb-8 mt-8">
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">Hydrogen: Fueling the Green Energy Revolution</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Leslie Alexander</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full lg:w-1/3 px-4 mb-8">
                    <a href="#" class="block h-full p-8 bg-white border hover:border-teal-700 rounded-2xl shadow hover:shadow-none transition duration-200">
                        <div class="flex flex-col h-full">
                            <h4 class="max-w-md text-2xl font-medium mb-6">From Trash to Treasure: The Promising World of Biomass Energy</h4>
                            <div class="flex mt-auto items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>