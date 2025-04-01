<div class="pb-6 fixed bottom-0 left-0 right-0 z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
    <div class="container mx-auto px-4 mb-8">
        <div class="p-8 md:p-12 bg-green-500">
            <h6 class="text-yellow-500 text-xl font-bold mb-4">Cookie Policy</h6>
            <p class="text-green-100 mb-6">We use cookies to personalise content, to provide social media features and to analyse our traffic. We also share information about your use of our site with our social media, advertising and analytics partners. If you want to change your cookie setting, please see the ‘how to reject cookies' section of our . Otherwise, if you agree to our use of cookies, please continue to use our website.</p>
            <div class="flex flex-wrap gap-4">
                <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-yellow-500 text-sm font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" href="#">Allow</a>
                <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-green-600 text-white text-sm font-bold hover:bg-green-700 focus:ring focus:ring-green-400 transition duration-200" href="#">Decline</a>
            </div>
        </div>
    </div>
</div>