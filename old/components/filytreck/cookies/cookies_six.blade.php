<div :class="{'hidden': !open}" class="fixed bottom-0 left-0 z-40 w-full p-6" x-data="{ open: true }">
    <div class="py-8 px-12 bg-gray-900 ml-auto max-w-2xl rounded-3xl">
        <div class="flex flex-wrap items-center -m-2">
            <div class="w-full md:flex-1 p-2">
                <h2 class="font-heading text-xl text-white font-medium">We use third-party cookies to personalize content, ads, and analyze site traffic.</h2>
            </div>
            <div class="w-full md:w-auto p-2">
                <a href="#" x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center h-12 p-5 px-6 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">It’s okay</a>
            </div>
        </div>
    </div>
</div>