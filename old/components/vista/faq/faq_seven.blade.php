<section class="bg-darkPink-900 py-28">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white text-4xl text-center font-semibold mb-20">Frequently Asked Questions</h1>
        <div class="max-w-3xl mx-auto">
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-t border-b border-white border-opacity-10">
                <div class="flex items-center gap-2">
                    <div :class="{ 'hidden': accordion }">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white text-lg font-semibold text-left">What is Vista?</p>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center gap-2">
                    <div :class="{ 'hidden': accordion }">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white text-lg font-semibold text-left">How to add company details on my invoice?</p>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center gap-2">
                    <div :class="{ 'hidden': accordion }">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white text-lg font-semibold text-left">What payment methods are accepted?</p>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center gap-2">
                    <div :class="{ 'hidden': accordion }">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div :class="{ 'hidden': !accordion }" class="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white text-lg font-semibold text-left">Can I upgrade or downgrade at any time?</p>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full py-6 border-b border-white border-opacity-10">
                <div class="flex items-center gap-2">
                    <div :class="{ 'hidden': accordion }">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M10 4.16669V15.8334" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <div :class="{ 'hidden': !accordion }" classs="hidden">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <g clip-path="url(#clip0_139_2681)">
                              <path d="M4.1665 10H15.8332" stroke="#F53D6C" style="stroke:#F53D6C;stroke:color(display-p3 0.9608 0.2392 0.4235);stroke-opacity:1;" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </g>
                            <defs>
                              <clipPath id="clip0_139_2681">
                                <rect width="20" height="20" fill="white" style="fill:white;fill-opacity:1;"></rect>
                              </clipPath>
                            </defs>
                        </svg>
                    </div>
                    <p class="text-white text-lg font-semibold text-left">What happens when I cancel my subscription?</p>
                </div>
                <div x-ref="container" :style="accordion ? 'max-height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden max-h-0 duration-500">
                    <p class="text-white text-lg text-left mt-5">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Odio, pariatur! Nobis sint consectetur assumenda corporis.</p>
                </div>
            </button>
        </div>
    </div>
</section>