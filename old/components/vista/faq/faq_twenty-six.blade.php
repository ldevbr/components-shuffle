<section class="bg-darkGreen-900 py-28">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white text-5xl text-center font-bold mb-6">FAQ</h1>
        <div class="flex flex-wrap justify-center gap-3 mb-16">
            <p class="text-white">Still have more questions?</p>
            <a href="#" class="inline-flex items-center gap-2 text-green-500 hover:text-green-600 transition duration-200">
                <span class="font-bold">Talk to us</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
        <div class="max-w-5xl mx-auto">
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-t border-b border-white border-opacity-10">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-white text-lg font-semibold text-left">What is Vista?</p>
                    <div class="rounded-full bg-greenSecondary-900 border border-white border-opacity-10 p-2 w-10 h-10 flex items-center justify-center">
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-white text-lg font-semibold text-left">How to add company details on my invoice?</p>
                    <div class="rounded-full bg-greenSecondary-900 border border-white border-opacity-10 p-2 w-10 h-10 flex items-center justify-center">
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-white text-lg font-semibold text-left">What payment methods are accepted?</p>
                    <div class="rounded-full bg-greenSecondary-900 border border-white border-opacity-10 p-2 w-10 h-10 flex items-center justify-center">
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-white text-lg font-semibold text-left">Can I upgrade or downgrade at any time?</p>
                    <div class="rounded-full bg-greenSecondary-900 border border-white border-opacity-10 p-2 w-10 h-10 flex items-center justify-center">
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center justify-between gap-4">
                    <p class="text-white text-lg font-semibold text-left">What happens when I cancel my subscription?</p>
                    <div class="rounded-full bg-greenSecondary-900 border border-white border-opacity-10 p-2 w-10 h-10 flex items-center justify-center">
                        <span :class="{ 'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                <path d="M16.25 6.875L10 13.125L3.75 6.875" stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                    </div>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
        </div>
    </div>
</section>