<section class="px-8 md:px-20 pb-24 bg-center bg-no-repeat bg-cover relative overflow-hidden" style="background-image: url('consulty-assets/headers/picture4.png')">
    <div x-data="{ mobileNavOpen: false }">
        <nav class="relative p-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <a href="#" class="inline-block">
                        <img class="h-7" src="consulty-assets/logos/consulty-logo.svg" alt="">
                    </a>
                    <span class="hidden xl:block px-2 py-1 bg-orange-50 border border-orange-100 rounded-3xl text-orange-500 text-xs font-medium tracking-tight">We are hiring!</span>
                </div>
                <ul class="hidden xl:flex items-center gap-2">
                    <li>
                        <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 group transition duration-200 rounded-full">
                            <div class="flex items-center gap-2">
                                <span class="text-white group-hover:text-black text-sm font-medium tracking-tight">Products</span>
                                <div class="text-white group-hover:text-black transition duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                        <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </li>
                    <li>
                        <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 hover:text-black transition duration-200 text-white text-sm font-medium tracking-tight rounded-full">Case Studies</a>
                    </li>
                    <li>
                        <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 hover:text-black transition duration-200 text-white text-sm font-medium tracking-tight rounded-full">Support</a>
                    </li>
                    <li>
                        <a href="#" class="inline-block py-2 px-3 hover:bg-gray-100 group transition duration-200 rounded-full">
                            <div class="flex items-center gap-2">
                                <span class="text-white group-hover:text-black text-sm font-medium tracking-tight">Resources</span>
                                <div class="text-white group-hover:text-black transition duration-200">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="17" height="16" viewBox="0 0 17 16" fill="none">
                                        <path d="M12.848 6L8.18132 10.6667L3.51465 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                        </a>
                    </li>
                </ul>
                <a href="#" class="rounded-full border border-gray-200 bg-white px-5 py-3 h-14 hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 hidden xl:inline-flex items-center justify-center gap-2 transition duration-200">
                    <span class="text-sm font-semibold tracking-tight">Get A Free Consultation</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
                <a x-on:click.prevent="mobileNavOpen = !mobileNavOpen" href="#" class="xl:hidden">
                    <svg class="navbar-burger text-white" width="51" height="51" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <rect width="56" height="56" rx="28" fill="currentColor"></rect>
                      <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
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
                <div class="flex flex-col gap-4">
                    <a href="#" class="rounded-full bg-black px-5 py-3 h-14 hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 inline-flex items-center justify-center gap-2 transition duration-200">
                        <span class="text-white text-sm font-semibold tracking-tight">Get A Free Consultation</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </a>
                </div>
            </nav>
        </div>
    </div>
    <div class="pt-40">
        <div class="relative max-w-xs sm:max-w-sm lg:max-w-lg xl:max-w-5xl">
            <h1 class="font-heading tracking-tight text-white text-4xl sm:text-5xl lg:text-7xl xl:text-9xl font-medium">Shaping Future</h1>
            <div class="absolute right-6 sm:right-0 lg:-right-20 xl:-right-32 -top-3 lg:-top-6">
                <img class="h-9 lg:h-18 xl:h-32 transform rotate-12" src="consulty-assets/headers/shape3.svg" alt="">
            </div>
        </div>
        <div class="pl-16 sm:pl-32 lg:pl-56 mb-32">
            <h1 class="font-heading tracking-tight text-white text-4xl sm:text-5xl lg:text-7xl xl:text-9xl font-medium mb-6">Business Growth</h1>
            <p class="text-white text-xl mb-8 max-w-xl">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. </p>
            <a href="#" class="rounded-full border border-gray-200 bg-white px-6 py-4 h-16 hover:bg-gray-50 focus:ring-4 focus:ring-gray-200 inline-flex items-center justify-center gap-2 transition duration-200">
                <span class="text-sm font-semibold tracking-tight">Book A Free Call</span>
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                    <path d="M14 6.66666H7.33333C4.38781 6.66666 2 9.05447 2 12V13.3333M14 6.66666L10 10.6667M14 6.66666L10 2.66666" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </a>
        </div>
        <div class="flex justify-end">
            <a href="#" class="group inline-block">
                <div class="flex items-center flex-wrap gap-1">
                    <span class="text-white text-sm group-hover:text-opacity-80 transition duration-200">SCROLL DOWN</span>
                    <div class="text-white group-hover:text-opacity-80 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M6.35147 8.75137C6.8201 8.28275 7.5799 8.28275 8.04853 8.75137L12 12.7028L15.9515 8.75137C16.4201 8.28275 17.1799 8.28275 17.6485 8.75137C18.1172 9.22 18.1172 9.9798 17.6485 10.4484L12.8485 15.2484C12.3799 15.7171 11.6201 15.7171 11.1515 15.2484L6.35147 10.4484C5.88284 9.9798 5.88284 9.22 6.35147 8.75137Z" fill="currentColor"></path>
                        </svg>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="absolute bottom-0 right-48">
        <img class="h-48 transform translate-y-6" style="height:180px;" src="consulty-assets/headers/shape4.svg" alt="">
    </div>
</section>