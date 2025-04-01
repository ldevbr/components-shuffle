<section x-data="{ showContent: false }" class="py-12 lg:py-24 bg-teal-900 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="#BEF264"></circle>
                </svg>
                <span class="inline-block ml-2 text-sm font-medium text-white">Blog</span>                        
            </div>
            <div class="border-t border-white border-opacity-25 pt-16">
                <div class="flex flex-wrap items-center justify-between mb-20 -mx-4">
                    <div class="w-full sm:w-2/3 px-4 mb-10 sm:mb-0">
                        <div class="sm:max-w-lg xl:max-w-none">
                            <h1 class="font-heading text-4xl xs:text-6xl text-white mb-6">Learn more from our blog</h1>
                            <p class="text-lg text-white opacity-80">Our team boasts top green energy experts, driving innovation in sustainability.</p>
                        </div>
                    </div>
                    <div class="w-full sm:w-1/3 px-4 sm:text-right">
                        <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-black border border-white hover:border-lime-500 hover:bg-lime-500 rounded-full transition duration-300">See all</a>
                    </div>
                </div>
            </div>
            <div class="mt-20 flex">
                <a href="#" class="sm:flex-shrink-0 h-full max-w-md md:max-w-xl sm:mr-8 border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-1.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                        <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible po...</p>
                        <div class="flex mt-auto items-center">
                            <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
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
                <a href="#" class="hidden sm:block flex-shrink-0 h-full max-w-md md:max-w-xl mr-8 border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-2.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h4>
                        <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar technology, its environmental benefit...</p>
                        <div class="flex mt-auto items-center">
                            <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                            <div class="flex items-center ml-4">
                                <span class="text-sm font-medium">Jenny Wilson</span>
                                <span class="mx-2 sm:mx-4">
                                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                    </svg>                                                
                                </span>
                                <span class="text-sm font-medium">12 min read</span>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="#" class="hidden sm:block flex-shrink-0 h-full max-w-md md:max-w-xl border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-1.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">From Trash to Treasure: The Promising World of Biomass Energy</h4>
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
            <div :class="{'hidden': !showContent}" class="hidden mt-8 flex">
                <a href="#" class="sm:flex-shrink-0 h-full max-w-md md:max-w-xl sm:mr-8 border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-1.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                        <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible po...</p>
                        <div class="flex mt-auto items-center">
                            <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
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
                <a href="#" class="hidden sm:block flex-shrink-0 h-full max-w-md md:max-w-xl mr-8 border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-2.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h4>
                        <p class="text-lg text-gray-700 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar technology, its environmental benefit...</p>
                        <div class="flex mt-auto items-center">
                            <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                            <div class="flex items-center ml-4">
                                <span class="text-sm font-medium">Jenny Wilson</span>
                                <span class="mx-2 sm:mx-4">
                                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                    </svg>                                                
                                </span>
                                <span class="text-sm font-medium">12 min read</span>
                            </div>
                        </div>
                    </div>
                </a>
                <a href="#" class="hidden sm:block flex-shrink-0 h-full max-w-md md:max-w-xl border border-transparent hover:border-lime-500 rounded-2xl overflow-hidden transition duration-200">
                    <img class="block w-full" src="flow-assets/blog/image-post2-1.png" alt="">
                    <div class="flex flex-col h-full lg:h-80 py-8 pl-8 pr-10 bg-white">
                        <h4 class="text-3xl font-medium mb-4">From Trash to Treasure: The Promising World of Biomass Energy</h4>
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
        </div>
    </section>