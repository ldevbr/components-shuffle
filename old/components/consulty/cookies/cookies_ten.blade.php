<div class="fixed bottom-0 left-0 z-40 w-full p-6" :class="{'hidden': !open }" x-data="{ open: true }">
    <div class="bg-black p-6 rounded-2xl max-w-sm">
        <img class="mb-4 h-11" src="consulty-assets/cookies/cookie-icon.svg" alt="">
        <p class="text-white tracking-tight text-2xl font-semibold mb-2">Cookie Alert</p>
        <p class="tracking-tight text-white mb-8">
            <span>We use cookies to improve your browsing experience. Learn about</span>
            <span class="underline">Privacy policy.</span>
        </p>
        <div class="flex flex-wrap gap-2">
            <a x-on:click.prevent="open = false" href="#" class="px-5 py-4 hover:text-opacity-50 focus:text-opacity-50 transition duration-200 tracking-tight text-sm font-semibold text-white">Decline</a>
            <a x-on:click.prevent="open = false" href="#" class="bg-white h-14 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200 tracking-tight text-sm font-semibold">Allow Cookie</a>
        </div>
    </div>
</div>