<div class="px-8 md:px-24 py-32" x-data="{ activeSlide: 1, slideCount: 3 }">
    <div class="relative px-8 md:px-16 py-12" style="height:800px;">
        <img class="absolute inset-0 w-full h-full object-cover rounded-2xl" src="consulty-assets/testimonials/shape1.svg" alt="">
        <img class="hidden xl:block absolute top-72 right-36" style="height:580px;" src="consulty-assets/testimonials/picture1.png" alt="">
        <div class="relative z-50">
            <div class="flex flex-wrap -m-4">
                <div class="w-full lg:w-2/3 p-4">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex transition-transform duration-500 ease-in-out">
                            <div class="flex-shrink-0 w-full">
                                <p class="text-lg sm:text-xl lg:text-2xl tracking-tight mb-8 max-w-2xl">“Thanks to their  expertise, our website traffic tripled to within to three months. A game-changer for our business! The intuitive and then interface and powerful on that collaboration and the features are on streamlined our workflow and away eliminated to the bottlenecks. Their team understands the intricacies of our industry, and it's reflected in the targeted campaigns they run”.</p>
                                <p class="text-lg tracking-tight font-semibold mb-1">Marvin McKinney</p>
                                <p class="text-sm text-gray-600 tracking-tight font-semibold mb-24">Founder, BrainX</p>
                            </div>
                            <div class="flex-shrink-0 w-full">
                                <p class="text-lg sm:text-xl lg:text-2xl tracking-tight mb-8 max-w-2xl">“Thanks to their  expertise, our website traffic tripled to within to three months. A game-changer for our business! The intuitive and then interface and powerful on that collaboration and the features are on streamlined our workflow and away eliminated to the bottlenecks."</p>
                                <p class="text-lg tracking-tight font-semibold mb-1">John Lock</p>
                                <p class="text-sm text-gray-600 tracking-tight font-semibold mb-24">Founder, BrainX</p>
                            </div>
                            <div class="flex-shrink-0 w-full">
                                <p class="text-lg sm:text-xl lg:text-2xl tracking-tight mb-8 max-w-2xl">“Thanks to their  expertise, our website traffic tripled to within to three months. A game-changer for our business! The intuitive and then interface and powerful on that collaboration and the features are on streamlined our workflow and away eliminated to the bottlenecks. Their team understands the intricacies of our industry, and it's reflected in the targeted campaigns they run”.</p>
                                <p class="text-lg tracking-tight font-semibold mb-1">Marta Jonhson</p>
                                <p class="text-sm text-gray-600 tracking-tight font-semibold mb-24">Founder, BrainX</p>
                            </div>
                        </div>

                    </div>
                    <div class="flex flex-wrap gap-4">
                        <a href="#" x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="border border-gray-200 w-16 h-16 p-5 flex items-center justify-center text-gray-300 hover:text-gray-900 hover:border-gray-900 transition duration-200 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </a>
                        <a href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="border border-gray-200 w-16 h-16 p-5 flex items-center justify-center text-gray-300 hover:text-gray-900 hover:border-gray-900 transition duration-200 rounded-full">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>