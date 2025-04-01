<section class="py-24 md:py-36 bg-gray-50" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-center">Categories</h2>
        <p class="mb-24 text-xl text-gray-500 font-medium leading-relaxed text-center">Aliquam ornare ante eget mi ullamcorper, euismod luctus nulla tincidunt</p>
        <div class="flex flex-wrap -m-5">
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-blue-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/clock.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Time tracker</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-pink-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/notebook.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Timesheets &amp; reports</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-orange-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/stopwatch.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Real-time active timers</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-green-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/file-invoice-dollar.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Online invoicing</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-purple-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/list-check.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Task comments</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full">
                                <img class="h-6" src="fily-assets/categories/user.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Client profitability</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-green-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/file-invoice-dollar.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Online meeting</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-purple-50 rounded-full">
                                <img class="h-6" src="fily-assets/categories/list-check.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Jobs</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-5">
                <div class="p-8 bg-white rounded-3xl">
                    <div class="flex flex-wrap items-center -m-3">
                        <div class="w-auto p-3">
                            <div class="flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full">
                                <img class="h-6" src="fily-assets/categories/user.svg" alt="">
                            </div>
                        </div>
                        <div class="flex-1 p-3">
                            <h3 class="font-heading text-2xl font-bold">Support</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div :class="{'hidden': showContent}" class="flex justify-center mt-18">
            <a href="#" x-on:click.prevent="showContent = true" class="inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-black hover:bg-gray-800 focus:bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">Show more</a>
        </div>
    </div>
</section>