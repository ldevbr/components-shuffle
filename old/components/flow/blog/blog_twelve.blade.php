<section x-data="{ showContent: false }" class="py-12 lg:py-24 bg-teal-900 overflow-hidden">
        <div class="container mx-auto px-4">
            <div class="flex mb-4 items-center">
                <svg width="8" height="8" viewBox="0 0 9 9" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="4" cy="4" r="4" fill="#BEF264"></circle>
                </svg>
                <span class="inline-block ml-2 text-sm font-medium text-white">About us</span>                        
            </div>
            <div class="border-t border-white border-opacity-25 pt-16">
                <div class="flex flex-wrap items-center justify-between mb-20 -mx-4">
                    <div class="w-full sm:w-2/3 px-4 mb-10 sm:mb-0">
                        <div class="sm:max-w-lg xl:max-w-none">
                            <h1 class="font-heading text-4xl xs:text-6xl text-white">Blog</h1>
                        </div>
                    </div>
                    <div class="w-full sm:w-1/3 px-4 sm:text-right">
                        <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-black border border-white hover:border-lime-500 hover:bg-lime-500 rounded-full transition duration-300">
                            <span class="mr-2">See all</span>
                            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.75 10H15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M10 4.75L15.25 10L10 15.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>                            
                        </a>
                    </div>
                </div>
            </div>
            <div class="mt-20 flex flex-wrap -mx-4">
                <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
                    <a href="#" class="block group">
                        <img class="block w-full h-87 mb-8 rounded-2xl" src="flow-assets/blog/image-post2-1.png" alt="">
                        <div class="pr-8">
                            <h4 class="text-3xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <p class="text-lg text-white opacity-80 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar techno...</p>
                            <div class="flex items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium text-white">Leslie Alexander</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium text-white">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full md:w-1/2 px-4">
                    <a href="#" class="block group">
                        <img class="block w-full h-87 mb-8 rounded-2xl" src="flow-assets/blog/image-post2-2.png" alt="">
                        <div class="pr-8">
                            <h4 class="text-3xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-4">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h4>
                            <p class="text-lg text-white opacity-80 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar techno...</p>
                            <div class="flex items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium text-white">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium text-white">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden mt-12 flex flex-wrap -mx-4">
                <div class="w-full md:w-1/2 px-4 mb-12 md:mb-0">
                    <a href="#" class="block group">
                        <img class="block w-full h-87 mb-8 rounded-2xl" src="flow-assets/blog/image-post2-1.png" alt="">
                        <div class="pr-8">
                            <h4 class="text-3xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-4">Harnessing the Power of the Sun: Exploring the World of Solar Energy</h4>
                            <p class="text-lg text-white opacity-80 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar techno...</p>
                            <div class="flex items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium text-white">Leslie Alexander</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium text-white">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="w-full md:w-1/2 px-4">
                    <a href="#" class="block group">
                        <img class="block w-full h-87 mb-8 rounded-2xl" src="flow-assets/blog/image-post2-2.png" alt="">
                        <div class="pr-8">
                            <h4 class="text-3xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-4">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h4>
                            <p class="text-lg text-white opacity-80 mb-6">Solar energy is revolutionizing the way we power our world. In this blog post, we'll delve into the incredible potential of solar techno...</p>
                            <div class="flex items-center">
                                <img class="w-10 h-10 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
                                <div class="flex items-center ml-4">
                                    <span class="text-sm font-medium text-white">Jenny Wilson</span>
                                    <span class="mx-2 sm:mx-4">
                                        <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                        </svg>                                                
                                    </span>
                                    <span class="text-sm font-medium text-white">9 min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>