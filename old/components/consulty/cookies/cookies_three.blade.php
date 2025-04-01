<div class="fixed bottom-0 left-0 z-40 w-full p-6" :class="{'hidden': !open }" x-data="{ open: true }">
    <div class="bg-white rounded-2xl p-6 max-w-sm">
        <p class="text-lg tracking-tight mb-8 max-w-xs">We use cookies to improve your browsing experience. Learn about our Privacy policy here.</p>
        <div class="flex flex-wrap gap-2">
            <a href="#" x-on:click.prevent="open = false" class="bg-white h-14 border border-gray-200 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 transition duration-200 tracking-tight text-sm font-semibold">Decline</a>
            <a href="#" x-on:click.prevent="open = false" class="bg-black h-14 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 transition duration-200 tracking-tight text-sm font-semibold text-white">Allow Cookie</a>
        </div>
    </div>
</div>