<section class="py-6" x-data="{ tab: 1 }">
    <div class="container mx-auto px-4">
        <div class="p-8 border border-gray-200 rounded-2xl">
            <div class="mb-8">
                <div class="flex items-center justify-between mb-4">
                    <h6 class="text-blue-900 font-semibold">Audience</h6>
                    <div class="border border-gray-200 p-1 rounded-2xl">
                        <button x-on:click="tab=1" class="rounded-xl py-1 px-3" :class="{'bg-blue-50 text-blue-500': tab==1, 'bg-white text-gray-500': tab!=1}">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M6 7.5C7.65685 7.5 9 6.15685 9 4.5C9 2.84315 7.65685 1.5 6 1.5C4.34315 1.5 3 2.84315 3 4.5C3 6.15685 4.34315 7.5 6 7.5Z" stroke="currentColor" stroke-width="2" stroke-miterlimit="10"></path>
                              <path d="M1.45264 10.1246C1.91368 9.32654 2.57661 8.6639 3.37483 8.20321C4.17305 7.74251 5.07845 7.49999 6.00008 7.5C6.92171 7.50001 7.8271 7.74255 8.62531 8.20326C9.42353 8.66397 10.0864 9.32663 10.5475 10.1247" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                        <button x-on:click="tab=2" class="rounded-xl py-1 px-3" :class="{'bg-blue-50 text-blue-500': tab==2, 'bg-white text-gray-500': tab!=2}">
                            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M10.5455 3H1.45455C1.20351 3 1 3.16281 1 3.36364V10.6364C1 10.8372 1.20351 11 1.45455 11H10.5455C10.7965 11 11 10.8372 11 10.6364V3.36364C11 3.16281 10.7965 3 10.5455 3Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M8.25 1.125V2.125" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M3.75 1.125V2.125" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                </div>
                <p class="text-gray-500">Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium, totam rem aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta sunt explicabo. Nemo enim ipsam voluptatem quia voluptas.</p>
            </div>
            <div class="chart mb-10" data-type="donut" style="min-height: 243px;"></div>
            <div class="flex flex-wrap -m-4">
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center justify-between py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <span class="inline-block mr-3 bg-blue-500 w-4 h-4 rounded-sm"></span>
                            <p class="text-blue-900 text-sm">Junior developers</p>
                        </div>
                        <p class="text-blue-900 text-sm font-medium">35%</p>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center justify-between py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <span class="inline-block mr-3 bg-red-500 w-4 h-4 rounded-sm"></span>
                            <p class="text-blue-900 text-sm">Designers</p>
                        </div>
                        <p class="text-blue-900 text-sm font-medium">5%</p>
                    </div>
                </div>
                <div class="w-full lg:w-1/2 p-4">
                    <div class="flex items-center justify-between py-4 border-b border-gray-200">
                        <div class="flex items-center">
                            <span class="inline-block mr-3 bg-purple-500 w-4 h-4 rounded-sm"></span>
                            <p class="text-blue-900 text-sm">Senior developers</p>
                        </div>
                        <p class="text-blue-900 text-sm font-medium">60%</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>