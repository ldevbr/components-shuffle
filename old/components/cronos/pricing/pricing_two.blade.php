<section class="py-20" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 px-2 py-1 text-xs font-bold inline-block">Lorem ipsum</div>
        </div>
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold max-w-md lg:max-w-xl mx-auto mb-4">Lorem ipsum dolor sit amet consectutar</h1>
        <p class="text-gray-600 text-center max-w-xl mx-auto mb-6">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
        <div class="flex flex-wrap justify-center mb-12">
            <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab1.textContent, 'text-gray-500': tab != $refs.tab1.textContent}" href="#">Monthly</a>
            <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="w-full md:w-auto py-4 text-center px-14 font-bold text-sm hover:underline" :class="{'border-b-2 border-green-500': tab == $refs.tab2.textContent, 'text-gray-500': tab != $refs.tab2.textContent}" href="#">Yearly</a>
        </div>
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-gray-50 p-6">
                    <p class="text-center text-xl font-bold mb-4">Starter</p>
                    <h2 :class="{'hidden': tab == $refs.tab2.textContent}" class="font-heading text-green-500 text-center text-5xl font-bold mb-6">$34,99</h2>
                    <h2 :class="{'hidden': tab == $refs.tab1.textContent}" class="font-heading text-green-500 text-center text-5xl font-bold mb-6">$419,99</h2>
                    <ul class="mb-6">
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">Complete documentation</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">Working materials in Figma</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">100GB cloud storage</p>
                        </li>
                        <li class="flex gap-2 items-center">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">500 team members</p>
                        </li>
                    </ul>
                    <a class="px-6 py-3 block text-center w-full sm:w-auto bg-green-500 text-white text-sm font-bold hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Start Now</a>
                </div>
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-green-500 p-6">
                    <p class="text-center text-green-300 text-xl font-bold mb-4">Starter</p>
                    <h2 :class="{'hidden': tab == $refs.tab2.textContent}" class="font-heading text-white text-center text-5xl font-bold mb-6">$65,99</h2>
                    <h2 :class="{'hidden': tab == $refs.tab1.textContent}" class="font-heading text-white text-center text-5xl font-bold mb-6">$699,99</h2>
                    <ul class="mb-6">
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-50">Complete documentation</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-50">Working materials in Figma</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-50">100GB cloud storage</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-50">500 team members</p>
                        </li>
                        <li class="flex gap-2 items-center">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#99C0B9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-50">Premium Support</p>
                        </li>
                    </ul>
                    <a class="px-6 py-3 block text-center w-full sm:w-auto bg-white text-sm font-bold hover:bg-gray-100 focus:ring focus:ring-gray-200 transition duration-200" href="#">Start Now</a>
                </div>
            </div>
            <div class="w-full lg:w-1/3 p-4">
                <div class="bg-gray-50 p-6">
                    <p class="text-center text-xl font-bold mb-4">Premium</p>
                    <h2 :class="{'hidden': tab == $refs.tab2.textContent}" class="font-heading text-green-500 text-center text-5xl font-bold mb-6">$99,99</h2>
                    <h2 :class="{'hidden': tab == $refs.tab1.textContent}" class="font-heading text-green-500 text-center text-5xl font-bold mb-6">$1199,99</h2>
                    <ul class="mb-6">
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">Complete documentation</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">Working materials in Figma</p>
                        </li>
                        <li class="flex gap-2 items-center mb-3">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">100GB cloud storage</p>
                        </li>
                        <li class="flex gap-2 items-center">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                    <path d="M12 21C16.9706 21 21 16.9706 21 12C21 7.02944 16.9706 3 12 3C7.02944 3 3 7.02944 3 12C3 16.9706 7.02944 21 12 21Z" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    <path d="M8 11.5L11 14.5L17 8.5" stroke="#006251" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </span>
                            <p class="text-gray-500">500 team members</p>
                        </li>
                    </ul>
                    <a class="px-6 py-3 block text-center w-full sm:w-auto bg-green-500 text-white text-sm font-bold hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Start Now</a>
                </div>
            </div>
        </div>
    </div>
</section>