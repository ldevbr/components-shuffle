<section x-data="{ showContent: false }" class="py-12 lg:py-24 bg-teal-900">
        <div class="container mx-auto px-4">
            <div class="flex flex-wrap mb-20 -mx-4">
                <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
                    <div class="flex flex-col h-full items-start max-w-md">
                        <h1 class="font-heading text-4xl xs:text-6xl text-white mb-6">Learn more from our blog</h1>
                        <p class="text-lg text-white opacity-80 mb-20">Our team boasts top green energy experts, driving innovation in sustainability.</p>
                        <a x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" href="#" class="inline-flex mt-auto py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-black border border-white hover:border-lime-500 hover:bg-lime-500 rounded-full transition duration-300">See all</a>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 px-4">
                    <div class="max-w-xl">
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group mb-8 items-center">
                            <img class="block" src="flow-assets/blog/image-sm-1.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Wade Warren</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">7 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group mb-8 items-center">
                            <img class="block" src="flow-assets/blog/image-sm-2.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">From Trash to Treasure: The Promising World of Biomass Energy</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Jenny Wilson</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">7 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group items-center">
                            <img class="block" src="flow-assets/blog/image-sm-3.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">Hydrogen: Fueling the Green Energy Revolution</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Leslie Alexander</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">5 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                    <div :class="{'hidden': !showContent}" class="hidden mt-8 max-w-xl">
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group mb-8 items-center">
                            <img class="block" src="flow-assets/blog/image-sm-1.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">Wind Power: A Breath of Fresh Air for Clean Energy Enthusiasts</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-1.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Wade Warren</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">7 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group mb-8 items-center">
                            <img class="block" src="flow-assets/blog/image-sm-2.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">From Trash to Treasure: The Promising World of Biomass Energy</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-2.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Jenny Wilson</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">7 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <a href="#" class="flex flex-wrap sm:flex-nowrap group items-center">
                            <img class="block" src="flow-assets/blog/image-sm-3.png" alt="">
                            <div class="mt-6 sm:mt-0 sm:ml-8">
                                <h3 class="text-2xl font-medium text-white group-hover:text-lime-500 transition duration-200 mb-6">Hydrogen: Fueling the Green Energy Revolution</h3>
                                <div class="flex items-center">
                                    <img class="w-8 h-8 rounded-full" src="flow-assets/blog/circle-avatar-3.png" alt="">
                                    <div class="flex items-center ml-4">
                                        <span class="text-sm font-medium text-white">Leslie Alexander</span>
                                        <span class="mx-2 sm:mx-4">
                                            <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <circle cx="2" cy="2" r="2" fill="#929C9A"></circle>
                                            </svg>                                                
                                        </span>
                                        <span class="text-sm font-medium text-white">5 min read</span>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>