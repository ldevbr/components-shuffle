<section class="bg-darkGreen-900 pt-24 pb-40">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white text-5xl font-bold mb-6">FAQ</h1>
        <div class="flex flex-wrap gap-3 mb-16">
            <p class="text-white">Still have more questions?</p>
            <a href="#" class="inline-flex items-center gap-2 text-green-500 hover:text-green-600 transition duration-200">
                <span class="font-bold">Talk to us</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
        <div class="flex flex-wrap -mx-4">
            <div class="w-full lg:w-1/2 px-4">
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-t border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">What is Vista?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Do you facilitate any regular events or offer rooms for?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Is there a particular subject I should focus on learning?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 lg:border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Can I make it a fun group study session by inviting?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
            </div>
            <div class="w-full lg:w-1/2 px-4">
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-t border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">What is Vista?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Do you facilitate any regular events or offer rooms for?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Is there a particular subject I should focus on learning?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
                <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-white text-lg font-semibold text-left">Can I make it a fun group study session by inviting?</p>
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19.5 8.25L12 15.75L4.5 8.25" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                    <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                        <p class="text-white text-lg text-left mt-5 max-w-2xl">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                    </div>
                </button>
            </div>
        </div>
    </div>
</section>