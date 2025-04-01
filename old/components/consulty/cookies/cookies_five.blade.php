<div class="fixed top-1/2 left-0 transform -translate-y-1/2 z-40 w-full p-6" :class="{'hidden': !open }" x-data="{ open: true }">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-2xl p-10 max-w-sm mx-auto">
            <img class="mx-auto mb-6 h-11" src="consulty-assets/cookies/cookie-icon.svg" alt="">
            <p class="tracking-tight text-center text-lg mb-8">This website uses cookies to ensure you get the best experience on our website.</p>
            <a href="#" x-on:click.prevent="open = false" class="bg-black h-14 w-full mb-4 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 transition duration-200 tracking-tight text-sm font-semibold text-white">Allow Cookie</a>
            <a href="#" x-on:click.prevent="open = false" class="bg-white h-14 w-full border border-gray-200 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200 tracking-tight text-sm font-semibold">Decline</a>
        </div>
    </div>
</div>