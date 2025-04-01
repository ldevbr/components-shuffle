<div class="mt-12 mb-8 fixed top-0 left-0 w-full z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
    <div class="container mx-auto px-4">
        <div class="max-w-3xl mx-auto">
            <div class="p-12 bg-green-50">
                <div class="mb-6">
                    <h6 class="text-xl text-green-800 font-bold mb-4">Cookie Policy</h6>
                    <p class="text-green-700">We use cookies to personalise content, to provide social media features and to analyse our traffic. We also share information about your use of our site with our social media, advertising and analytics partners. If you want to change your cookie setting, please see the ‘how to reject cookies' section of our . Otherwise, if you agree to our use of cookies, please continue to use our website.</p>
                </div>
                <div class="flex flex-wrap gap-4">
                    <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-green-500 text-white text-sm font-bold hover:bg-green-600 focus:ring focus:ring-green-300 transition duration-200" href="#">Yes, I accept</a>
                    <a x-on:click.prevent="open = false" class="px-6 py-3 block text-center w-full sm:w-auto bg-green-200 text-white text-sm font-bold hover:bg-green-500 focus:ring focus:ring-green-300 transition duration-200" href="#">View More Informations</a>
                </div>
            </div>
        </div>
    </div>
</div>