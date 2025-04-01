<section class="p-6" x-data="{ activeSlide: 1 }">
    <div class="container mx-auto px-4">
        <div class="pt-8 rounded-2xl border border-gray-200">
            <div class="px-8">
                <div class="flex justify-between items-center flex-wrap mb-8 gap-4">
                    <span class="inline-block py-1 px-3 bg-blue-100 rounded-md text-xs font-bold text-blue-500 uppercase">Announcements</span>
                    <div class="flex gap-3">
                        <button x-on:click="activeSlide=1" class="rounded-full bg-blue-200 w-1.5 h-1.5" :class="{'w-6 bg-blue-500': activeSlide == 1, 'w-1.5 bg-blue-200': activeSlide != 1}"></button>
                        <button x-on:click="activeSlide=2" class="rounded-full bg-blue-200 w-1.5 h-1.5" :class="{'w-6 bg-blue-500': activeSlide == 2, 'w-1.5 bg-blue-200': activeSlide != 2}"></button>
                        <button x-on:click="activeSlide=3" class="rounded-full bg-blue-200 w-1.5 h-1.5" :class="{'w-6 bg-blue-500': activeSlide == 3, 'w-1.5 bg-blue-200': activeSlide != 3}"></button>
                        <button x-on:click="activeSlide=4" class="rounded-full bg-blue-200 w-1.5 h-1.5" :class="{'w-6 bg-blue-500': activeSlide == 4, 'w-1.5 bg-blue-200': activeSlide != 4}"></button>
                    </div>
                </div>
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                        <div class="flex-shrink-0 px-4 w-full">
                            <h6 class="font-semibold text-blue-900 mb-4">Leave it all at that place! 😎</h6>
                            <p class="text-gray-500 text-sm mb-8">My wealth and treasures? If you want it, you can have it! Search for it! I left it all at that place!.</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h6 class="font-semibold text-blue-900 mb-4">The Ultimate Legacy Awaits!</h6>
                            <p class="text-gray-500 text-sm mb-8">My journey and secrets? They’re yours to uncover! Seek them out! I’ve left everything at that one special place!</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h6 class="font-semibold text-blue-900 mb-4">Find It, If You Dare!</h6>
                            <p class="text-gray-500 text-sm mb-8">The riches, the glory? They belong to whoever dares! It’s all hidden where my story ends—search and make it yours!</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h6 class="font-semibold text-blue-900 mb-4">It’s Yours for the Taking!</h6>
                            <p class="text-gray-500 text-sm mb-8">My fortune and fame? They’re out there, waiting for you! Look for the mark—I left everything behind for the bold and brave!</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="p-8 bg-blue-100 rounded-bl-2xl rounded-br-2xl flex justify-between items-center flex-wrap gap-4">
                <p class="text-blue-900 text-sm">Due date: 15 May, 2021</p>
                <a href="#" class="inline-flex items-center justify-center w-full sm:w-auto px-6 py-2 rounded-2xl text-white text-sm font-medium shadow-sm bg-blue-500 hover:bg-blue-600 focus:ring focus:ring-blue-300 transition duration-200">
                    <span class="mr-2">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M4.50012 1.5H11.5001C11.6327 1.5 11.7599 1.55268 11.8537 1.64645C11.9474 1.74021 12.0001 1.86739 12.0001 2V4.83333C12.0001 4.94152 11.965 5.04679 11.9001 5.13333L10.6001 6.86667C10.5352 6.95321 10.5001 7.05848 10.5001 7.16667V14C10.5001 14.1326 10.4474 14.2598 10.3537 14.3536C10.2599 14.4473 10.1327 14.5 10.0001 14.5H6.00012C5.86751 14.5 5.74034 14.4473 5.64657 14.3536C5.5528 14.2598 5.50012 14.1326 5.50012 14V7.16667C5.50012 7.05848 5.46503 6.95321 5.40012 6.86667L4.10012 5.13333C4.03521 5.04679 4.00012 4.94152 4.00012 4.83333V2C4.00012 1.86739 4.0528 1.74021 4.14657 1.64645C4.24034 1.55268 4.36751 1.5 4.50012 1.5V1.5Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M8.00012 7.5V9.5" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M4.00012 4H12.0001" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                    <span>View details</span>
                </a>
            </div>
        </div>
    </div>
</section>