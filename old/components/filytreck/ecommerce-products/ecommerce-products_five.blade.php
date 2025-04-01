<section class="py-24 md:py-36 bg-black" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold text-white">Categories</h2>
        <p class="mb-20 text-xl font-medium leading-relaxed text-white">Aliquam ornare ante eget mi ullamcorper, euismod luctus nulla tincidunt</p>
        <div class="py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-blue-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/clock-medium-white.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Time tracker</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <div class="py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-pink-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/notebook-medium.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Timesheets &amp; reports</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <div class="py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-orange-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/stopwatch-medium.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Real-time active timers</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent}" class="hidden py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-green-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/file-invoice-dollar-medium.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Communication &amp; Collaboration</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent}" class="hidden py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-orange-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/stopwatch-medium.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Goal Setting &amp; Progress Tracking</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent}" class="hidden py-16 border-b border-gray-500">
            <div class="flex flex-wrap -m-6">
                <div class="w-full md:w-auto p-6">
                    <div class="flex items-center justify-center w-24 h-24 bg-pink-500 rounded-3xl">
                        <img class="h-10" src="fily-assets/categories/notebook-medium.svg" alt="">
                    </div>
                </div>
                <div class="w-full md:flex-1 p-6">
                    <h3 class="font-heading text-3xl md:text-4xl font-medium text-white">Employee Engagement</h3>
                    <p class="text-xl font-medium leading-relaxed text-gray-500">Class aptent taciti sociosqu ad litora torquent per conubia nostra, per inceptos himenaeos.</p>
                </div>
            </div>
        </div>
        <a href="#" x-on:click.prevent="showContent = true" :class="{'hidden': showContent}" class="inline-flex justify-center items-center text-center h-18 mt-24 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-black hover:bg-gray-800 focus:bg-gray-800 border border-gray-300 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">Show more</a>
    </div>
</section>