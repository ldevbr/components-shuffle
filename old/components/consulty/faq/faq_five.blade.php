<section class="py-32">
    <div class="container mx-auto px-4">
        <h1 class="font-heading tracking-tight text-center text-4xl md:text-6xl font-medium mb-12">Questions &amp; answers</h1>
        <div class="bg-gray-50 rounded-2xl p-8 md:p-16 mb-12">
            <div class="pb-8 border-b border-gray-100 mb-8 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">How does the free trial work?</p>
                    <div :class="{'hidden': !accordion}" class="hidden bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div :class="{'hidden': accordion}" class="bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                    <p class="tracking-tight text-gray-700 max-w-3xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                </div>
            </div>
            <div class="pb-8 border-b border-gray-100 mb-8 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">How is different from traditional software?</p>
                    <div :class="{'hidden': !accordion}" class="hidden bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div :class="{'hidden': accordion}" class="bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                    <p class="tracking-tight text-gray-700 max-w-3xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                </div>
            </div>
            <div class="pb-8 border-b border-gray-100 mb-8 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">Is my data safe with SaaS?</p>
                    <div :class="{'hidden': !accordion}" class="hidden bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div :class="{'hidden': accordion}" class="bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                    <p class="tracking-tight text-gray-700 max-w-3xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                </div>
            </div>
            <div class="pb-8 border-b border-gray-100 mb-8 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">How does billing work for Consulty?</p>
                    <div :class="{'hidden': !accordion}" class="hidden bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div :class="{'hidden': accordion}" class="bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                    <p class="tracking-tight text-gray-700 max-w-3xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                </div>
            </div>
            <div class="cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex items-center justify-between gap-4">
                    <p class="tracking-tight text-xl font-semibold">Do you recommend pay as you go or pre pay?</p>
                    <div :class="{'hidden': !accordion}" class="hidden bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M12 8H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                    <div :class="{'hidden': accordion}" class="bg-white hover:bg-orange-400 text-black hover:text-white transition duration-200 focus:bg-orange-400 focus:ring-4 focus:ring-orange-200 w-8 h-8 flex items-center justify-center rounded-full">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M8 4V8M8 8V12M8 8H12M8 8L4 8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </div>
                <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                    <p class="tracking-tight text-gray-700 max-w-3xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                </div>
            </div>
        </div>
        <p class="tracking-tight text-center font-medium">
            <span>Don’t find the answer? We can help.</span>
            <a href="#" class="text-orange-400 hover:text-orange-500 transition duration-200">Click here to contact</a>
        </p>
    </div>
</section>