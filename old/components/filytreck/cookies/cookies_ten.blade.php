<div :class="{'hidden': !open}" class="fixed bottom-0 left-0 z-40 w-full h-full p-6" x-data="{ open: true }">
    <div class="p-14 h-full bg-white max-w-xl ml-auto overflow-y-auto rounded-3xl">
        <h3 class="mb-6 font-heading text-xl font-bold">About you privacy</h3>
        <p class="mb-10 text-lg text-gray-500 font-light">Vestibulum sit amet nisi volutpat, sagittis metus et, posuere magna. Sed venenatis metus turpis, eget malesuada nulla posuere facilisis volutpat.</p>
        <a href="#" x-on:click.prevent="open = false" class="mb-14 inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">Allow cookies</a>
        <h3 class="mb-6 font-heading text-xl font-bold">Manage Consent Preferences</h3>
        <div class="mb-2 px-4 py-4 bg-gray-50 rounded-xl">
            <div class="flex flex-wrap items-center justify-between -m-2">
                <div class="w-auto p-2">
                    <p class="text-sm font-medium">Stricly Necessary Cookies</p>
                </div>
                <div class="w-auto p-2">
                    <p class="text-sm text-green-500 font-medium">Always active</p>
                </div>
            </div>
        </div>
        <div class="mb-2 px-4 py-3 border border-gray-100 rounded-xl">
            <div class="flex flex-wrap items-center justify-between -m-2">
                <div class="w-auto p-2">
                    <p class="text-sm font-medium">Funcional Cookies</p>
                </div>
                <div class="w-auto p-2">
                    <div :class="{'bg-green-50': toggle, 'bg-gray-50': !toggle}" class="w-10 bg-gray-50 border border-gray-100 rounded-full cursor-pointer transition-all duration-200" x-on:click="toggle = !toggle" x-data="{ toggle: false }">
                        <div class="p-0.5">
                            <div :class="{'left-full -translate-x-full bg-green-500': toggle, 'bg-gray-500': !toggle}" class="relative w-4 h-4 left-0 transform bg-gray-500 rounded-full transition-all duration-200"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-2 px-4 py-3 border border-gray-100 rounded-xl">
            <div class="flex flex-wrap items-center justify-between -m-2">
                <div class="w-auto p-2">
                    <p class="text-sm font-medium">Performance Cookies</p>
                </div>
                <div class="w-auto p-2">
                    <div :class="{'bg-green-50': toggle, 'bg-gray-50': !toggle}" class="w-10 bg-gray-50 border border-gray-100 rounded-full cursor-pointer transition-all duration-200" x-on:click="toggle = !toggle" x-data="{ toggle: false }">
                        <div class="p-0.5">
                            <div :class="{'left-full -translate-x-full bg-green-500': toggle, 'bg-gray-500': !toggle}" class="relative w-4 h-4 left-0 transform bg-gray-500 rounded-full transition-all duration-200"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-10 px-4 py-3 border border-gray-100 rounded-xl">
            <div class="flex flex-wrap items-center justify-between -m-2">
                <div class="w-auto p-2">
                    <p class="text-sm font-medium">Personalised ads and content</p>
                </div>
                <div class="w-auto p-2">
                    <div :class="{'bg-green-50': toggle, 'bg-gray-50': !toggle}" class="w-10 bg-gray-50 border border-gray-100 rounded-full cursor-pointer transition-all duration-200" x-on:click="toggle = !toggle" x-data="{ toggle: false }">
                        <div class="p-0.5">
                            <div :class="{'left-full -translate-x-full bg-green-500': toggle, 'bg-gray-500': !toggle}" class="relative w-4 h-4 left-0 transform bg-gray-500 rounded-full transition-all duration-200"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="#" class="inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-white hover:text-white focus:text-white bg-black hover:bg-gray-800 focus:bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">Reject all</a>
            <a href="#" class="inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-black hover:text-black focus:text-black bg-transparent hover:bg-gray-50 focus:bg-gray-50 border border-gray-200 rounded-full focus:ring-4 focus:ring-gray-200 focus:ring-opacity-50 transition duration-200">Submit my choices</a>
        </div>
    </div>
</div>