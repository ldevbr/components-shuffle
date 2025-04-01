<div class="fixed top-0 left-0 z-30 w-full" :class="{'hidden': !open }" x-data="{ open: true }">
    <div class="w-full py-6 px-8 md:px-24 bg-black relative flex items-center justify-between gap-4" style="background-image: url('consulty-assets/alerts/shapes-background2.png')">
        <div class="flex-1">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <p class="tracking-tight text-white text-sm font-medium">
                    <span>A quick announcement goes here.</span>
                    <a href="#" class="underline">Add your quick alert here</a>
                </p>
                <a href="#" class="bg-white h-11 border border-gray-200 rounded-full px-4 py-2 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200 tracking-tight text-sm font-semibold">Explore Offer</a>
            </div> 
        </div>
        <a href="#" x-on:click.prevent="open = false">
            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 22 22" fill="none">
                <path d="M5.5 16.5L16.5 5.5M5.5 5.5L16.5 16.5" stroke="white" stroke-width="1.33333" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </a>
    </div>
</div>