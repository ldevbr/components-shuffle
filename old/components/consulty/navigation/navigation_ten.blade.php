<div x-data="{ mobileNavOpen: false }">
    <nav class="relative p-4">
        <div class="flex items-center justify-between lg:pb-4 lg:border-b border-black lg:mb-4">
            <div class="flex items-center gap-3">
                <a href="#" class="inline-block">
                    <img class="h-7" src="consulty-assets/logos/consulty-logo2.svg" alt="">
                </a>
                <span class="hidden lg:block px-2 py-1 bg-orange-50 border border-orange-100 rounded-3xl text-orange-500 text-xs font-medium tracking-tight">We are hiring!</span>
            </div>
            <a href="#" class="bg-black h-11 rounded-full px-4 py-2 hidden lg:inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 transition duration-200 tracking-tight text-white text-sm font-semibold">Call us: 784-395-9944</a>
            <a x-on:click.prevent="mobileNavOpen = !mobileNavOpen" href="#" class="lg:hidden">
                <svg class="navbar-burger text-black" width="51" height="51" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                  <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
        <ul class="hidden lg:flex items-center gap-2">
            <li>
                <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 group transition duration-200 rounded-full">
                    <div class="flex items-center gap-2">
                        <span class=" group-hover:text-black text-sm font-medium tracking-tight">Products</span>
                        <div class=" group-hover:text-black transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </li>
            <li>
                <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 hover:text-black transition duration-200  text-sm font-medium tracking-tight rounded-full">Case Studies</a>
            </li>
            <li>
                <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 hover:text-black transition duration-200  text-sm font-medium tracking-tight rounded-full">Support</a>
            </li>
            <li>
                <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 group transition duration-200 rounded-full">
                    <div class="flex items-center gap-2">
                        <span class="group-hover:text-black text-sm font-medium tracking-tight">Resources</span>
                        <div class="group-hover:text-black transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </div>
                </a>
            </li>
        </ul>
    </nav>
    <div :class="{'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
        <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
        <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
            <div class="flex items-center justify-between">
                <a href="#" class="inline-block">
                    <img class="h-7" src="consulty-assets/logos/consulty-logo2.svg" alt="">
                </a>
                <a x-on:click.prevent="mobileNavOpen = !mobileNavOpen" href="#">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
            <ul class="flex flex-col gap-12 py-12">
                <li>
                    <a href="#" class="inline-block py-2 px-3 hover:bg-gray-50 transition duration-200 rounded-full">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium tracking-tight">Products</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                </li>
                <li>
                    <a href="#" class="inline-block py-2 px-3 hover:bg-gray-50 transition duration-200 text-sm font-medium tracking-tight rounded-full">Case Studies</a>
                </li>
                <li>
                    <a href="#" class="inline-block py-2 px-3 hover:bg-gray-50 transition duration-200 text-sm font-medium tracking-tight rounded-full">Support</a>
                </li>
                <li>
                    <a href="#" class="inline-block py-2 px-3 hover:bg-gray-50 transition duration-200 rounded-full">
                        <div class="flex items-center gap-2">
                            <span class="text-sm font-medium tracking-tight">Resources</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                </li>
            </ul>
            <div class="flex flex-col gap-4">
                <a href="#" class="bg-black h-11 rounded-full px-4 py-2 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 transition duration-200 tracking-tight text-white text-sm font-semibold">Call us: 784-395-9944</a>
            </div>
        </nav>
    </div>
</div>