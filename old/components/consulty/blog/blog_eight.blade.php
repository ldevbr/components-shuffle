<section class="px-8 md:px-24 py-32 bg-gray-50" x-data="{ showContent: false }">
    <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-14">Latest from our blog</h1>
    <div class="flex flex-wrap -m-4 mb-16">
        <div class="w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture8.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">AUGUST 16, 2023</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">Essential Tools and Strategies for Efficient Workflows</a>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture9.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">AUGUST 16, 2023</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">Harnessing Data Analytics SaaS for Business Insights and Optimization</a>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture10.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">AUGUST 16, 2023</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">Trends and Predictions in the Software-as-a-Service Industry</a>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture8.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">AUGUST 16, 2024</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">Maximizing Productivity: Key Tools and Techniques for Streamlined Workflows</a>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture9.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">JUN 09, 2024</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">The Future of SaaS: Emerging Trends and Forecasts in the Industry Landscape</a>
                </div>
            </div>
        </div>
        <div :class="{'hidden': !showContent }" class="hidden w-full lg:w-1/3 p-4">
            <div class="bg-white rounded-2xl h-full">
                <img class="rounded-tl-2xl rounded-tr-2xl w-full object-cover h-56" src="consulty-assets/blog/picture10.png" alt="">
                <div class="pt-6 px-8 pb-16">
                    <p class="tracking-tight text-orange-400 text-sm font-semibold mb-4">JUN 12, 2024</p>
                    <a href="#" class="tracking-tight text-2xl font-semibold max-w-sm hover:underline inline-block">Unlocking Business Potential: Leveraging Data Analytics SaaS for Strategic Insights</a>
                </div>
            </div>
        </div>
    </div>
    <div class="flex justify-center">
        <a href="#" class="inline-flex items-center gap-2 group" :class="{'hidden': showContent }" x-on:click.prevent="showContent = true">
            <span class="tracking-tight font-medium text-black group-hover:text-opacity-80 transition duration-200">Read all blog posts</span>
            <div class="text-black group-hover:text-opacity-80 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M6 3.33341L10.6667 8.00008L6 12.6667" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </div>
        </a>
    </div>
</section>