<section class="py-12 lg:py-24 bg-teal-900">
        <div class="container mx-auto px-4">
            <div class="max-w-lg mx-auto lg:max-w-none">
                <div class="flex flex-wrap -mx-4">
                    <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
                        <div class="max-w-lg">
                            <p class="text-2xl font-medium text-white mb-20">Our commitment to green energy is paving the way for a cleaner, healthier planet. </p>
                            <div>
                                <div x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" :class="{'text-white mb-8': accordion, 'text-gray-500 mb-0': !accordion }" class="cursor-pointer text-gray-500">
                                    <div class="relative"> 
                                        <div class="inline-block relative">
                                            <h4 class="text-5xl">EV charging</h4>
                                            <div x-ref="container" :style="accordion ? 'width: ' + $refs.container.scrollWidth + 'px' : 'opacity: 0'" class="relative transition duration-250">
                                                <div class="absolute bottom-0 left-0 -mb-6 transform translate-y-1/2 w-full border-b-2 border-white border-opacity-25"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        <p class="text-lg text-white opacity-80 mb-12">Solar panels convert sunlight into electricity. Photovoltaic (PV) cells on these panels capture the energy from the sun and convert it into electrical power.</p>
                                        <a href="#" class="absolute bottom-0 left-0 inline-block text-lg font-medium text-white hover:text-lime-500">Learn more</a>
                                    </div>
                                </div>
                                <div x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" :class="{'text-white mb-8': accordion, 'text-gray-500 mb-0': !accordion }" class="cursor-pointer text-gray-500">
                                    <div class="relative"> 
                                        <div class="inline-block relative">
                                            <h4 class="text-5xl">Solar Energy</h4>
                                            <div x-ref="container" :style="accordion ? 'width: ' + $refs.container.scrollWidth + 'px' : 'opacity: 0'" class="relative transition duration-250">
                                                <div class="absolute bottom-0 left-0 -mb-6 transform translate-y-1/2 w-full border-b-2 border-white border-opacity-25"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        <p class="text-lg text-white opacity-80 mb-12">Solar panels convert sunlight into electricity. Photovoltaic (PV) cells on these panels capture the energy from the sun and convert it into electrical power.</p>
                                        <a href="#" class="absolute bottom-0 left-0 inline-block text-lg font-medium text-white hover:text-lime-500">Learn more</a>
                                    </div>
                                </div>
                                <div x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" :class="{'text-white mb-8': accordion, 'text-gray-500 mb-0': !accordion }" class="cursor-pointer text-gray-500">
                                    <div class="relative"> 
                                        <div class="inline-block relative">
                                            <h4 class="text-5xl">Wind Energy</h4>
                                            <div x-ref="container" :style="accordion ? 'width: ' + $refs.container.scrollWidth + 'px' : 'opacity: 0'" class="relative transition duration-250">
                                                <div class="absolute bottom-0 left-0 -mb-6 transform translate-y-1/2 w-full border-b-2 border-white border-opacity-25"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        <p class="text-lg text-white opacity-80 mb-12">Solar panels convert sunlight into electricity. Photovoltaic (PV) cells on these panels capture the energy from the sun and convert it into electrical power.</p>
                                        <a href="#" class="absolute bottom-0 left-0 inline-block text-lg font-medium text-white hover:text-lime-500">Learn more</a>
                                    </div>
                                </div>
                                <div x-data="{ accordion: false }" x-on:click.prevent="accordion = !accordion" :class="{'text-white mb-8': accordion, 'text-gray-500 mb-0': !accordion }" class="cursor-pointer text-gray-500">
                                    <div class="relative"> 
                                        <div class="inline-block relative">
                                            <h4 class="text-5xl">Hydropower</h4>
                                            <div x-ref="container" :style="accordion ? 'width: ' + $refs.container.scrollWidth + 'px' : 'opacity: 0'" class="relative transition duration-250">
                                                <div class="absolute bottom-0 left-0 -mb-6 transform translate-y-1/2 w-full border-b-2 border-white border-opacity-25"></div>
                                            </div>
                                        </div>
                                    </div>
                                    <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="relative overflow-hidden h-0 pr-5 mt-12 duration-500">
                                        <p class="text-lg text-white opacity-80 mb-12">Solar panels convert sunlight into electricity. Photovoltaic (PV) cells on these panels capture the energy from the sun and convert it into electrical power.</p>
                                        <a href="#" class="absolute bottom-0 left-0 inline-block text-lg font-medium text-white hover:text-lime-500">Learn more</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 px-4">
                        <img class="block w-full lg:max-w-md lg:ml-auto" src="flow-assets/features/image-right.png" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>