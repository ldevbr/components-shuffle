<section class="py-24 md:py-36">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap xl:items-center -m-8">
            <div class="w-full md:w-1/2 p-8">
                <img class="w-full h-full object-cover rounded-3xl" style="height: 924px;" src="fily-assets/faq/pic2.jpg" alt="">
            </div>
            <div class="w-full md:w-1/2 p-8">
                <div class="max-w-xl mx-auto">
                    <h2 class="mb-10 font-heading text-4xl md:text-5xl font-bold">Frequently asked questions</h2>
                    <p class="pb-10 mb-10 text-xl text-gray-500 font-medium leading-relaxed border-b border-gray-100">Aliquam ornare ante eget mi ullamcorper, euismod luctus nulla tincidunt. Ut sem justo, porta eget massa vitae, vehicula convallis velit.</p>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">How can I get started with FilyTreck?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform" :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">Are my data and information secure in FilyTreck?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform" :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">Is there a free trial available for new users?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform" :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">What types of support and assistance do you provide for users?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform" :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">Can I use FilyTreck on different devices?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform" :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                    <div x-data="{ accordion: true }" x-on:click="accordion = !accordion" class="mb-11 block cursor-pointer">
                        <div class="flex flex-wrap items-center justify-between -m-2">
                            <div class="flex-1 p-2">
                                <h3 :class="{'text-gray-500': accordion}" class="font-heading text-xl text-gray-500 font-bold transition duration-200">How can I import or export my tasks and data?</h3>                  
                            </div>
                            <div class="w-auto p-2">
                                <span class="inline-block transform text-gray-500 rotate-180 " :class="{'text-gray-500 rotate-180': accordion, 'rotate-0': !accordion }">
                                    <svg width="14" height="8" viewBox="0 0 14 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M7.00003 0.499967C7.26264 0.49951 7.52275 0.550956 7.76541 0.65135C8.00808 0.751745 8.22851 0.899107 8.41403 1.08497L13.707 6.37897L12.293 7.79297L7.00003 2.49997L1.70703 7.79297L0.293031 6.37897L5.58603 1.08597C5.77148 0.899927 5.99187 0.75238 6.23453 0.651813C6.4772 0.551246 6.73735 0.499641 7.00003 0.499967Z" fill="currentColor"></path>
                                    </svg> 
                                </span>
                            </div>
                        </div>
                        <div x-ref="container" :style="!accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="mt-2 font-medium">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>