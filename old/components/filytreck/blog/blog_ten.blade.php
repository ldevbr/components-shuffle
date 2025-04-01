<section class="py-24 md:py-40 bg-gray-50 overflow-hidden" x-data="{ showContent: false, slideWidth: 0, activeSlide: 0, slideCount: 2 }">
    <div class="container mx-auto px-4">
        <h2 class="mb-24 font-heading text-4xl md:text-5xl font-bold">Recent happenings and updates</h2>
        <div class="relative">
            <a href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1, activeSlide < slideCount ? slideWidth += $refs['slide' + activeSlide].offsetWidth : slideCount, activeSlide == slideCount ? (slideWidth = 0, activeSlide = 0) : null" class="absolute top-6 right-6 md:top-1/2 md:right-0 xl:right-36 md:-transform-y-1/2 z-10 inline-flex justify-center items-center text-center h-12 px-6 font-semibold text-white hover:text-white focus:text-white bg-white hover:bg-gray-100 focus:bg-gray-100 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M8.68464 2.28591C8.59426 2.3789 8.52252 2.48953 8.47357 2.61142C8.42461 2.73332 8.39941 2.86406 8.39941 2.99611C8.39941 3.12816 8.42461 3.2589 8.47357 3.38079C8.52252 3.50269 8.59426 3.61332 8.68464 3.70631L11.8571 6.99723L2.21429 6.99724C1.95854 6.99724 1.71327 7.10262 1.53243 7.29021C1.35159 7.4778 1.25 7.73223 1.25 7.99752C1.25 8.26281 1.35159 8.51723 1.53243 8.70482C1.71327 8.89241 1.95854 8.9978 2.21429 8.9978L11.8571 8.9978L8.68464 12.2887C8.59426 12.3817 8.52252 12.4923 8.47357 12.6142C8.42461 12.7361 8.39941 12.8669 8.39941 12.9989C8.39941 13.131 8.42461 13.2617 8.47357 13.3836C8.52252 13.5055 8.59426 13.6161 8.68464 13.7091C8.86531 13.8954 9.10971 14 9.36446 14C9.61922 14 9.86362 13.8954 10.0443 13.7091L14.1811 9.40791C14.5432 9.03446 14.7478 8.52724 14.75 7.99752C14.7453 7.47126 14.5409 6.96812 14.1811 6.59712L10.0443 2.29591C9.86489 2.10827 9.62121 2.0019 9.36645 2.00002C9.1117 1.99815 8.86658 2.10093 8.68464 2.28591Z" fill="#060918"></path>
                </svg>
            </a>
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-36">
                <div x-ref="slide1" class="flex-shrink-0 max-w-full p-36">
                    <div class="flex flex-wrap justify-center -m-6 lg:-m-12">
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/people2.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">2023 Remote Work: A Comprehensive Guide</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="flex flex-col h-full relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/woman.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">Mastering the Art of Project Management Success</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">Picture yourself at the helm, steering a team to a triumphant product launch - on time, within budget, and delighting clients. Project management is the conduit from vision to achievement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 max-w-full p-36">
                    <div class="flex flex-wrap justify-center -m-6 lg:-m-12">
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/people2.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">Efficient Work Management Tools for Businesses</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="flex flex-col h-full relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/woman.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">Tools for Businesses</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">Picture yourself at the helm, steering a team to a triumphant product launch - on time, within budget, and delighting clients. Project management is the conduit from vision to achievement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div x-ref="slide3" :class="{'hidden': !showContent}" class="hidden flex-shrink-0 max-w-full p-36">
                    <div class="flex flex-wrap justify-center -m-6 lg:-m-12">
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/people2.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">Keys to Success</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                                </div>
                            </div>
                        </div>
                        <div class="max-w-lg w-full md:w-1/2 p-6 lg:p-12">
                            <div class="flex flex-col h-full relative bg-white overflow-hidden rounded-3xl">
                                <div class="group relative overflow-hidden" style="height: 308px">
                                    <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/woman.jpg" alt="">
                                </div>
                                <div class="pt-10 px-10 pb-12">
                                    <a href="#" class="hover:underline">
                                        <h3 class="mb-4 font-heading text-2xl font-bold leading-tight">The Ultimate Software Solution for Businesses</h3>
                                    </a>
                                    <p class="text-gray-500 font-medium">Picture yourself at the helm, steering a team to a triumphant product launch - on time, within budget, and delighting clients. Project management is the conduit from vision to achievement.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <a href="#" x-on:click.prevent="showContent = true, slideCount = 3" :class="{'hidden': showContent}" class="relative inline-flex justify-center items-center text-center h-18 mt-24 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">View all news</a>
    </div>
</section>