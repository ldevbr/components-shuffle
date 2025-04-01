<section class="relative bg-darkBlue-900 overflow-hidden" x-data="{ mobileNavOpen: false }">
    <div class="container mx-auto px-4">
        <nav class="relative z-50 py-5 border-b border-white border-opacity-10">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between">
                    <a href="#">
                        <img src="vista-assets/images/logos/vista-logo.svg" alt="">
                    </a>
                    <div class="hidden lg:flex gap-2 p-1 rounded-full bg-white bg-opacity-10">
                        <a href="#" class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200">Home</a>
                        <a href="#" class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200">Features</a>
                        <a href="#" class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200">Pricing</a>
                        <a href="#" class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200">About</a>
                        <a href="#" class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200">Contact</a>
                    </div>
                    <a href="#" class="hidden lg:flex items-center gap-2 text-white hover:text-blue-800 transition duration-200">
                        <span class="text-sm font-medium">Sign in</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </a>
                    <button class="lg:hidden" x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="51" height="51" viewBox="0 0 56 56" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="56" height="56" rx="28" fill="white"></rect>
                            <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        <div class="pt-24 pb-14">
            <img class="absolute right-0 top-0" src="vista-assets/images/hero/illustration-blue1.png" alt="">
            <div class="relative z-50">
                <p class="mb-6 uppercase text-blue-400 text-xs tracking-widest">For Business Owners</p>
                <h1 class="font-heading text-white text-4xl sm:text-5xl md:text-7xl font-semibold max-w-5xl mb-6">Bookkeeping tools tailored for business owners</h1>
                <p class="text-white max-w-lg text-lg mb-12">Uncover the simplicity of effective financial management designed exclusively for business owners.</p>
                <a href="#" class="bg-gradient-to-t from-darkBlue-900 via-blue-700 to-blue-200 rounded-full p-px text-white group inline-block">
                    </a><a href="#" class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-blue hover:shadow-none focus:shadow-none">
                        <div class="absolute inset-0 bg-gradient-to-b from-blue-400 to-blue-500 rounded-full"></div>
                        <div class="relative z-50 flex items-center py-2 px-4 bg-blue-500 group-hover:bg-blue-600 group-focus:bg-blue-600 rounded-full transition duration-200">
                            <p class="text-white">Get started for free</p>
                        </div>
                    </a>
                
            </div>
        </div>
    </div>
    <div :class="{ 'hidden': !mobileNavOpen, 'block': mobileNavOpen }" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50">
        <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-black opacity-20"></div>
        <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
            <div class="flex items-center justify-between">
                <a href="#" class="inline-block">
                    <img src="vista-assets/images/logos/vista-logo-dark.svg" alt="">
                </a>
                <button x-on:click="mobileNavOpen = !mobileNavOpen">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </button>
            </div>
            <ul class="flex flex-col gap-12 py-12 my-12">
                <li>
                    <a href="#" class="text-sm font-medium">Home</a>
                </li>
                <li>
                    <a href="#" class="text-sm font-medium">Features</a>
                </li>
                <li>
                    <a href="#" class="text-sm font-medium">Pricing</a>
                </li>
                <li>
                    <a href="#" class="text-sm font-medium">About</a>
                </li>
                <li>
                    <a href="#" class="text-sm font-medium">Contact</a>
                </li>
            </ul>
            <div class="text-center">
                <a href="#" class="inline-flex items-center gap-2 text-black hover:text-opacity-80 transition duration-200">
                    <span class="text-sm font-medium">Sign in</span>
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                        <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
        </nav>
    </div>
</section>