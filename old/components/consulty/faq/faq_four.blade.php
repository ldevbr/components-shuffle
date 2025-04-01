<section class="px-8 md:px-24 py-32">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="flex flex-col justify-between gap-4 h-full">
                <div>
                    <h1 class="font-heading tracking-tight text-5xl font-medium mb-6 max-w-sm">Frequently Asked Questions</h1>
                    <p class="tracking-tight">Get to know our most common questions &amp; answers.</p>
                </div>
                <div>
                    <p class="tracking-tight text-xl font-medium mb-4">Still have more questions?</p>
                    <a href="#" class="bg-black h-14 rounded-full px-5 py-3 inline-flex items-center justify-center gap-2 hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                            <path d="M13.3333 1.66663H6.66663C3.33329 1.66663 1.66663 3.33329 1.66663 6.66663V17.5C1.66663 17.9583 2.04163 18.3333 2.49996 18.3333H13.3333C16.6666 18.3333 18.3333 16.6666 18.3333 13.3333V6.66663C18.3333 3.33329 16.6666 1.66663 13.3333 1.66663ZM11.6666 12.7083H5.83329C5.49163 12.7083 5.20829 12.425 5.20829 12.0833C5.20829 11.7416 5.49163 11.4583 5.83329 11.4583H11.6666C12.0083 11.4583 12.2916 11.7416 12.2916 12.0833C12.2916 12.425 12.0083 12.7083 11.6666 12.7083ZM14.1666 8.54163H5.83329C5.49163 8.54163 5.20829 8.25829 5.20829 7.91663C5.20829 7.57496 5.49163 7.29163 5.83329 7.29163H14.1666C14.5083 7.29163 14.7916 7.57496 14.7916 7.91663C14.7916 8.25829 14.5083 8.54163 14.1666 8.54163Z" fill="white"></path>
                        </svg>
                        <span class="tracking-tight text-sm font-semibold text-white">Talk to us</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="w-full lg:w-1/2 p-4">
            <p class="tracking-tight text-gray-500 font-medium mb-6">General</p>
            <div class="border border-gray-100 rounded-lg mb-8">
                <div class="bg-white px-7 py-5 border-b border-gray-100 rounded-tr-lg rounded-tl-lg cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How Consulty can help us grow?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Do you offer discounts for NGO?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How can I book a free call?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 rounded-br-lg rounded-bl-lg" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Can I cancel the booking if needed?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
            </div>
            <p class="tracking-tight text-gray-500 font-medium mb-6">Payment</p>
            <div class="border border-gray-100 rounded-lg mb-8">
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer rounded-tr-lg rounded-tl-lg" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How Consulty can help us grow?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Do you offer discounts for NGO?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How can I book a free call?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 rounded-br-lg rounded-bl-lg" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Can I cancel the booking if needed?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
            </div>
            <p class="tracking-tight text-gray-500 font-medium mb-6">Account</p>
            <div class="border border-gray-100 rounded-lg mb-8">
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer rounded-tr-lg rounded-tl-lg" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How Consulty can help us grow?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Do you offer discounts for NGO?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 border-b border-gray-100 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">How can I book a free call?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
                <div class="bg-white px-7 py-5 rounded-br-lg rounded-bl-lg" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                    <div class="flex items-center justify-between gap-4">
                        <p class="tracking-tight text-lg font-semibold">Can I cancel the booking if needed?</p>
                        <div class="w-6 h-6 transition duration-200 transform rotate-180" :class="{'rotate-0': accordion, 'rotate-180': !accordion }">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M19 15L12 8L5 15" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="overflow-hidden transition-all h-0 duration-500" x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''">
                        <p class="tracking-tight text-gray-700 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Volutpat, tempor condimentum commodo tincidunt sit dictumst. Eu placerat to a arcu at sem vitae eros, purus nonprofit.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>