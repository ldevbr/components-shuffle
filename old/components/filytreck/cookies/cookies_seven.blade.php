<div :class="{'hidden': !open}" class="fixed bottom-0 left-0 z-40 w-full p-6" x-data="{ open: true }">
    <div class="py-8 px-12 bg-white ml-auto max-w-8xl rounded-3xl">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full md:flex-1 p-4">
                <h2 class="font-heading text-xl font-medium">We use third-party cookies to personalize content, ads, and analyze site traffic.</h2>
            </div>
            <div class="w-full md:w-auto p-2">
                <div class="flex flex-wrap gap-4">
                    <a href="#" x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-white hover:text-white focus:text-white bg-black hover:bg-gray-800 focus:bg-gray-800 rounded-full focus:ring-4 focus:ring-gray-200 transition duration-200">Allow cookies</a>
                    <a href="#" x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-black hover:text-black focus:text-black bg-transparent hover:bg-gray-50 focus:bg-gray-50 border border-gray-100 rounded-full focus:ring-4 focus:ring-gray-200 focus:ring-opacity-50 transition duration-200">Decline</a>
                </div>
            </div>
        </div>
    </div>
</div>