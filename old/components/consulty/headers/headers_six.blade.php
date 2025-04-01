<section class="px-8 md:px-24 pb-12">
    <div x-data="{ mobileNavOpen: false }">
        <nav class="relative">
            <div class="flex items-center justify-between py-4 lg:border-b border-black">
                <div class="flex items-center gap-3">
                    <a href="#" class="inline-block">
                        <img class="h-7" src="consulty-assets/logos/consulty-logo2.svg" alt="">
                    </a>
                    <span class="hidden lg:block px-2 py-1 bg-orange-50 border border-orange-100 rounded-3xl text-orange-500 text-xs font-medium tracking-tight">We are hiring!</span>
                </div>
                <a href="#" class="rounded-full bg-black px-5 py-3 h-14 hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 hidden lg:inline-flex items-center justify-center transition duration-200 text-white text-sm font-semibold tracking-tight">Call us: 784-395-9944</a>
                <a x-on:click.prevent="mobileNavOpen = !mobileNavOpen" href="#" class="lg:hidden">
                    <svg class="navbar-burger text-black" width="51" height="51" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                      <path d="M37 32H19M37 24H19" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
            <ul class="hidden lg:flex items-center gap-2 py-4">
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
        </nav>
        <div :class="{'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
            <div x-on:click.prevent="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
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
                <a href="#" class="rounded-full bg-black px-5 py-3 h-14 hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 inline-flex items-center justify-center transition duration-200 text-white text-sm font-semibold tracking-tight">Call us: 784-395-9944</a>
            </nav>
        </div>
    </div>
    <div class="relative" style="height:700px;">
        <img class="h-full w-full object-cover rounded-2xl" src="consulty-assets/headers/picture3.png" alt="">
        <div class="absolute bottom-0 left-0 w-3/4 lg:w-5/12" style="height:250px;">
            <div class="bg-white p-6 h-full rounded-tr-2xl">
                <div class="flex flex-col items-start justify-end h-full">
                    <h1 class="font-heading tracking-tight text-xl sm:text-3xl md:text-4xl font-semibold mb-6 max-w-xs sm:max-w-sm md:max-w-md">Crafting tailored solutions for business growth</h1>
                    <a href="#" class="rounded-full bg-black px-5 py-3 h-14 hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 inline-flex items-center justify-center gap-2 transition duration-200">
                        <span class="text-white text-sm font-semibold tracking-tight">Book A Free Call</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M14 6.66675H7.33333C4.38781 6.66675 2 9.05456 2 12.0001V13.3334M14 6.66675L10 10.6667M14 6.66675L10 2.66675" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </a>
                </div>
            </div>  
        </div>
        <div class="absolute sm:bottom-6 bottom-3 sm:right-6 right-3">
            <a href="#" class="rounded-full bg-gray-50 h-16 w-16 flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="35" height="35" viewBox="0 0 35 35" fill="none">
                    <path d="M27.7082 20.4167L17.4998 30.625M17.4998 30.625L7.2915 20.4167M17.4998 30.625L17.4998 4.375" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
        <div class="absolute -left-6 top-1/2 transform -translate-y-1/2">
            <img class="h-9" src="consulty-assets/headers/shape2.svg" alt="">
        </div>
        <div class="absolute -right-6 top-24">
            <img class="h-32" src="consulty-assets/headers/shape1.svg" alt="">
        </div>
    </div>
</section>