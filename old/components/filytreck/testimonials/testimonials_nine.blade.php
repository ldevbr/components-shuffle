<section class="pt-24 md:pt-36 bg-black overflow-hidden" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-20 font-heading text-4xl md:text-5xl font-bold text-white text-center">What others say about us</h2>
    </div>
    <div class="relative max-w-5xl mx-auto px-4" :style="showContent ? 'height: auto' : 'height: 1200px'" style="height: 1200px;">
        <div :class="{'hidden': showContent}" class="flex items-center justify-center absolute z-20 bottom-0 left-0 w-full h-44 md:h-72 px-4" style="background: linear-gradient(0deg, #060918 21.24%, rgba(6, 9, 24, 0.80) 127.09%);">
            <a href="#" x-on:click.prevent="showContent = true" class="inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">Show more</a>
        </div>
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="absolute top-0 left-0 w-full h-full bg-black rounded-3xl"></div>
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            <img class="object-cover transform hover:scale-105 rounded-3xl transition duration-200" style="width: 248px; height: 275px" src="fily-assets/testimonials/pic-medium.jpg" alt="">
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-white font-bold">Heath Kaufman</h3>
                                    <p class="text-sm text-blue-500 font-medium">Owner, Director</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-white bg-opacity-10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-white">4.95</span>
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-gray-500 leading-normal">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="absolute top-0 left-0 w-full h-full bg-black rounded-3xl"></div>
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            <img class="object-cover transform hover:scale-105 rounded-3xl transition duration-200" style="width: 248px; height: 275px" src="fily-assets/testimonials/pic-medium2.jpg" alt="">
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-white font-bold">Deacon Galvan</h3>
                                    <p class="text-sm text-blue-500 font-medium">Owner, Director</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-white bg-opacity-10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-white">4.35</span>
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-gray-500 leading-normal">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="absolute top-0 left-0 w-full h-full bg-black rounded-3xl"></div>
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            <img class="object-cover transform hover:scale-105 rounded-3xl transition duration-200" style="width: 248px; height: 275px" src="fily-assets/testimonials/pic-medium.jpg" alt="">
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-white font-bold">Margaret Reiss</h3>
                                    <p class="text-sm text-blue-500 font-medium">Owner, Director</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-white bg-opacity-10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-white">4.9</span>
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-gray-500 leading-normal">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="absolute top-0 left-0 w-full h-full bg-black rounded-3xl"></div>
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            <img class="object-cover transform hover:scale-105 rounded-3xl transition duration-200" style="width: 248px; height: 275px" src="fily-assets/testimonials/pic-medium2.jpg" alt="">
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-white font-bold">Mark Can</h3>
                                    <p class="text-sm text-blue-500 font-medium">Owner, Director</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-white bg-opacity-10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-white">4.9</span>
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-gray-500 leading-normal">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 p-px bg-gradient-white overflow-hidden rounded-3xl">
            <div class="relative h-full">
                <div class="absolute top-0 left-0 w-full h-full bg-black rounded-3xl"></div>
                <div class="relative z-10 p-10 lg:p-18 h-full">
                    <div class="flex flex-wrap -m-5">
                        <div class="w-full md:w-1/3 p-5">
                            <img class="object-cover transform hover:scale-105 rounded-3xl transition duration-200" style="width: 248px; height: 275px" src="fily-assets/testimonials/pic-medium.jpg" alt="">
                        </div>
                        <div class="w-full md:w-2/3 p-5">
                            <div class="flex flex-wrap justify-between -m-2 mb-8 pt-8">
                                <div class="w-full md:flex-1 p-2">
                                    <h3 class="font-heading text-2xl text-white font-bold">Elizabeth Wenger</h3>
                                    <p class="text-sm text-blue-500 font-medium">Owner, Director</p>
                                </div>
                                <div class="w-full md:w-auto p-2">
                                    <div class="inline-flex items-center px-2.5 h-8 bg-white bg-opacity-10 rounded-xl gap-1">
                                        <span class="font-medium mr-1.5 text-white">4.9</span>
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                        <img class="h-5" src="fily-assets/testimonials/star.svg" alt="">
                                    </div>
                                </div>
                            </div>
                            <p class="text-xl text-gray-500 leading-normal">Aliquam erat enim, feugiat non ante tincidunt, efficitur molestie elit. Cras molestie lectus non risus laoreet tempor. Morbi ac faucibus nisl. Vestibulum ante.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>