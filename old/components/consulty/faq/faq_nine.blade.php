<section class="p-8 md:p-24">
    <div class="bg-gray-50 rounded-2xl px-8 md:px-24 pt-32 pb-96 lg:pb-32 relative">
        <img class="absolute bottom-0 left-0 rounded-bl-2xl" src="consulty-assets/faq/shapes.svg" alt="">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium mb-4">Questions?</h1>
                <p class="tracking-tight">Get to know our most common questions &amp; answers.</p>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="rounded-2xl border border-gray-100 mb-2 py-5 px-6 cursor-pointer transition-all" x-data="{ accordion: false }" x-on:click="accordion = !accordion" :class="{'bg-white shadow-md': accordion}">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How Consulty can help us grow?</p>
                        <div class="hidden w-6 h-6" :class="{'hidden': !accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                <path d="M20.3301 12H4.33008" stroke="#171A1F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="w-6 h-6" :class="{'hidden': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                <path d="M13.1699 6.875V13.125M13.1699 13.125V19.375M13.1699 13.125H19.4199M13.1699 13.125L6.91992 13.125" stroke="#0F172A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-100 mb-2 py-5 px-6 cursor-pointer transition-all" x-data="{ accordion: false }" x-on:click="accordion = !accordion" :class="{'bg-white shadow-md': accordion}">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Do you offer discounts for NGO?</p>
                        <div class="hidden w-6 h-6" :class="{'hidden': !accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                <path d="M20.3301 12H4.33008" stroke="#171A1F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="w-6 h-6" :class="{'hidden': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                <path d="M13.1699 6.875V13.125M13.1699 13.125V19.375M13.1699 13.125H19.4199M13.1699 13.125L6.91992 13.125" stroke="#0F172A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-100 mb-2 py-5 px-6 cursor-pointer transition-all" x-data="{ accordion: false }" x-on:click="accordion = !accordion" :class="{'bg-white shadow-md': accordion}">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How can I book a free call?</p>
                        <div class="hidden w-6 h-6" :class="{'hidden': !accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                <path d="M20.3301 12H4.33008" stroke="#171A1F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="w-6 h-6" :class="{'hidden': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                <path d="M13.1699 6.875V13.125M13.1699 13.125V19.375M13.1699 13.125H19.4199M13.1699 13.125L6.91992 13.125" stroke="#0F172A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="rounded-2xl border border-gray-100 mb-8 py-5 px-6 cursor-pointer transition-all" x-data="{ accordion: false }" x-on:click="accordion = !accordion" :class="{'bg-white shadow-md': accordion}">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Can I cancel the booking if needed?</p>
                        <div class="hidden w-6 h-6" :class="{'hidden': !accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="24" viewBox="0 0 25 24" fill="none">
                                <path d="M20.3301 12H4.33008" stroke="#171A1F" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                        <div class="w-6 h-6" :class="{'hidden': accordion}">
                            <svg xmlns="http://www.w3.org/2000/svg" width="26" height="26" viewBox="0 0 26 26" fill="none">
                                <path d="M13.1699 6.875V13.125M13.1699 13.125V19.375M13.1699 13.125H19.4199M13.1699 13.125L6.91992 13.125" stroke="#0F172A" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <p class="tracking-tight font-medium">
                    <span>Still have more questions?</span>
                    <a href="#" class="text-orange-400 hover:text-orange-500 transition duration-200">Contact us now</a>
                </p>
            </div>
        </div>
    </div>
</section>