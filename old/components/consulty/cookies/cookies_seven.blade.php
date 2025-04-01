<div class="fixed bottom-0 left-0 z-40 w-full p-6" :class="{'hidden': !open }" x-data="{ open: true }">
    <div class="container mx-auto px-4">
        <div class="bg-black rounded-2xl px-8 py-6 flex items-center justify-between gap-4 flex-wrap">
            <p class="tracking-tight text-white max-w-xl">Our website use cookies. By continuing navigating, we assume your permission to deploy cookies as detailed in our Privacy Policy.</p>
            <div class="flex flex-wrap items-center gap-4">
                <a x-on:click.prevent="open = false" href="#" class="bg-white h-14 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200 tracking-tight text-sm font-semibold">Accept Cookies</a>
                <a x-on:click.prevent="open = false" href="#" class="text-gray-600 hover:text-white transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</div>