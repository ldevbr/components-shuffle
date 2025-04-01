<section class="bg-darkGreen-900 py-32" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 xl:w-1/2 p-4">
                <img class="mb-12" src="vista-assets/images/logos/cronix-logo.svg" alt="">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                        <div class="inline-block w-full whitespace-normal">
                            <h1 class="font-heading text-white text-3xl font-medium mb-12 max-w-lg">“The tool just keeps getting better and meets our needs more and more.”</h1>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <h1 class="font-heading text-white text-3xl font-medium mb-12 max-w-lg">“As a long-time user, I continue to be impressed by the tool's evolution.”</h1>
                        </div>
                        <div class="inline-block w-full whitespace-normal">
                            <h1 class="font-heading text-white text-3xl font-medium mb-12 max-w-lg">“With each update, the tool surpasses our expectations. It's like it anticipates our needs and delivers solutions.”</h1>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-12">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                            <div class="inline-block w-full whitespace-normal">
                                <div>
                                    <p class="text-white font-bold mb-2">Hanna Stanton</p>
                                    <p class="text-gray-400 text-sm">Founder of Cronix</p>
                                </div>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <div>
                                    <p class="text-white font-bold mb-2">Alex Johnson</p>
                                    <p class="text-gray-400 text-sm">CEO of InnoTech</p>
                                </div>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <div>
                                    <p class="text-white font-bold mb-2">Maria Lopez</p>
                                    <p class="text-gray-400 text-sm">Co-Founder of GreenWave Solutions</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center gap-6">
                        <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="rounded-full bg-white bg-opacity-5 border border-white border-opacity-40 text-opacity-40 p-2 w-10 h-10 flex items-center justify-center hover:bg-opacity-100 hover:border-opacity-100 text-white hover:text-black transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <g>
                                  <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </g>
                            </svg>
                        </button>
                        <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="rounded-full bg-white bg-opacity-5 border border-white border-opacity-40 text-opacity-40 p-2 w-10 h-10 flex items-center justify-center hover:bg-opacity-100 hover:border-opacity-100 text-white hover:text-black transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-2/3 xl:w-1/2 p-4">
                <div class="overflow-x-auto">
                    <div class="flex lg:justify-end gap-3">
                        <img class="rounded-3xl object-cover" style="height:500px" src="vista-assets/images/testimonials/woman-picture1.png" alt="">
                        <img class="rounded-3xl object-cover" style="height:500px" src="vista-assets/images/testimonials/woman-picture2.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>