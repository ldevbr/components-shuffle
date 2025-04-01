<section class="px-8 md:px-24 py-32 overflow-hidden bg-black" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
    <div class="flex items-end justify-between gap-8 flex-wrap mb-20">
        <h1 class="font-heading tracking-tight text-6xl text-white font-medium max-w-xs">Case Studies</h1>
        <div class="flex flex-wrap gap-4">
            <a href="#" x-on:click.prevent="activeSlide = 0, slideWidth = 0" class="rounded-full w-16 h-16 border border-gray-300 hover:border-white text-gray-300 hover:text-white transition duration-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
            <a href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : slideCount, activeSlide < slideCount ? slideWidth += $refs['slide' + activeSlide].offsetWidth : slideCount" class="rounded-full w-16 h-16 border border-gray-300 hover:border-white text-gray-300 hover:text-white transition duration-200 flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                    <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
    </div>
    <div class="relative" style="height:600px;">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
            <div x-ref="slide1" class="flex-shrink-0 max-w-full">
                <div class="mr-6">
                    <img class="mb-4 object-cover rounded-2xl" style="height:400px;" src="consulty-assets/work/picture11.png" alt="">
                    <p class="tracking-tight text-white text-xl font-medium mb-16">We helped Flarezo to increase their website conversion rate by 310%</p>
                </div>
                <div class="w-full h-px bg-orange-400"></div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 max-w-full">
                <div class="mr-6">
                    <img class="mb-4 object-cover rounded-2xl" style="height:400px;" src="consulty-assets/work/picture12.png" alt="">
                    <p class="tracking-tight text-white text-xl font-medium mb-16">How Ploxio became interior design giant in just 3 years of operations</p>
                </div>
                <div class="w-full h-px bg-gray-700"></div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 max-w-full">
                <div class="mr-6">
                    <img class="mb-4 object-cover rounded-2xl" style="height:400px;" src="consulty-assets/work/picture11.png" alt="">
                    <p class="tracking-tight text-white text-xl font-medium mb-16">We helped Flarezo to increase their website conversion rate by 310%</p>
                </div>
                <div class="w-full h-px bg-orange-400"></div>
            </div>
        </div>
    </div>
</section>