<div class="fixed bottom-0 left-0 p-10 z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
    <div class="max-w-3xl p-12 bg-green-500">
        <div class="flex flex-wrap items-center -m-4">
            <div class="w-full md:w-8/12 p-4">
                <h6 class="text-yellow-500 text-xl font-bold mb-4">Cookie Policy</h6>
                <p class="text-green-100 mb-6 max-w-sm">We use cookies to personalise content, to provide social media features and to analyse our traffic.</p>
            </div>
            <div class="w-full md:w-4/12 p-4">
                <div class="flex flex-wrap gap-4">
                    <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-yellow-500 text-sm font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Allow</a>
                    <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-green-600 text-white text-sm font-bold hover:bg-green-700 focus:ring focus:ring-green-400 transition duration-200" href="#">Decline</a>
                </div>
            </div>
        </div>
    </div>
</div>