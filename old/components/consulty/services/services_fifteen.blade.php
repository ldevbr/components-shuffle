<section class="px-8 md:px-24 py-32" x-data="{ showContent: false }">
    <a href="#" class="group">
        <div class="py-8 border-b border-t border-black border-opacity-10">
            <h2 class="tracking-tight font-heading text-4xl md:text-6xl font-medium text-black group-hover:text-opacity-70 transition duration-200">Project management</h2>
        </div>
    </a>
    <a href="#" class="group">
        <div class="flex justify-between items-center py-8 relative border-b border-black border-opacity-10">
            <h2 class="tracking-tight font-heading text-4xl md:text-6xl font-medium text-black group-hover:text-opacity-70 transition duration-200">Consultation</h2>
            <span class="text-black group-hover:text-opacity-70 transition duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 32 32" fill="none">
                    <path d="M25 8V21C25 21.2652 24.8947 21.5196 24.7071 21.7071C24.5196 21.8946 24.2652 22 24 22C23.7348 22 23.4804 21.8946 23.2929 21.7071C23.1054 21.5196 23 21.2652 23 21V10.4137L8.70751 24.7075C8.51987 24.8951 8.26537 25.0006 8.00001 25.0006C7.73464 25.0006 7.48015 24.8951 7.29251 24.7075C7.10487 24.5199 6.99945 24.2654 6.99945 24C6.99945 23.7346 7.10487 23.4801 7.29251 23.2925L21.5863 9H11C10.7348 9 10.4804 8.89464 10.2929 8.70711C10.1054 8.51957 10 8.26522 10 8C10 7.73478 10.1054 7.48043 10.2929 7.29289C10.4804 7.10536 10.7348 7 11 7H24C24.2652 7 24.5196 7.10536 24.7071 7.29289C24.8947 7.48043 25 7.73478 25 8Z" fill="currentColor"></path>
                </svg>
            </span>
            <div class="absolute right-4 -top-8">
                <img class="hidden lg:block rounded-2xl object-cover" style="height:220px;" src="consulty-assets/services/picture7.png" alt="">
            </div>
        </div>
    </a>
    <a href="#" class="group">
        <div class="py-8 border-b border-black border-opacity-10">
            <h2 class="tracking-tight font-heading text-4xl md:text-6xl font-medium text-black group-hover:text-opacity-70 transition duration-200">Landscape design</h2>
        </div>
    </a>
    <a href="#" :class="{'hidden': !showContent}" class="group hidden">
        <div class="py-8 border-b border-black border-opacity-10">
            <h2 class="tracking-tight font-heading text-4xl md:text-6xl font-medium text-black group-hover:text-opacity-70 transition duration-200">Web design</h2>
        </div>
    </a>
    <a href="#" :class="{'hidden': !showContent}" class="group hidden">
        <div class="py-8 border-b border-black border-opacity-10">
            <h2 class="tracking-tight font-heading text-4xl md:text-6xl font-medium text-black group-hover:text-opacity-70 transition duration-200">UX Experience</h2>
        </div>
    </a>
    <div class="flex justify-end mt-8">
        <a href="#" class="group inline-block" :class="{'hidden': showContent }" x-on:click.prevent="showContent = true">
            <div class="flex items-center gap-2">
                <span class="text-black group-hover:text-opacity-70 transition duration-200 tracking-tight font-semibold">View All Sevices</span>
                <div class="text-black group-hover:text-opacity-70 transition duration-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                        <path d="M6 3.83317L10.6667 8.49984L6 13.1665" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </div>
            </div>
        </a>
    </div>
</section>