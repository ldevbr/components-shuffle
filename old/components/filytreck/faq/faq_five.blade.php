<section class="py-24 md:py-36 bg-black" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-24 font-heading text-4xl md:text-5xl font-bold text-center text-white">Frequently asked questions</h2>
        <div class="flex flex-wrap -m-2.5">
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">How can I get started with FilyTreck?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">To get started with FilyTreck, simply create an account and log in to begin using the app.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">Is there a free trial available for new users?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Yes, we offer a free trial for new users to explore our app's features.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">Can I use FilyTreck on different devices?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Yes, FilyTreck is compatible with multiple devices.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">How can I import or export my tasks and data?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">You can easily import and export your tasks and data using the built-in tools in our app.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">What types of support and assistance do you provide for users?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">We provide various forms of support, including a comprehensive knowledge base, and email support.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">Are my data and information secure in FilyTreck?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Rest assured, your data is secure in [App Name]. We employ strict security measures to protect your information.</p>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">What are the key features of FilyTreck ?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">This FAQ provides a brief overview of the main functionalities and capabilities offered by FilyTreck, highlighting its core features to help users understand its potential benefits for their workflow.</p>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/2 p-2.5">
                <div class="p-12 h-full bg-white bg-opacity-5 rounded-3xl">
                    <div class="flex flex-col justify-between h-full">
                        <h3 class="mb-16 font-heading text-2xl font-bold text-white">What support options are available for FilyTreck ?</h3>
                        <p class="text-gray-500 font-medium leading-relaxed">Learn about the various support channels and assistance avenues provided to users of FilyTreck, ensuring that they receive timely help and guidance whenever needed to maximize their experience and productivity.</p>
                    </div>
                </div>
            </div>
        </div>
        <div :class="{'hidden': showContent}" class="flex justify-center mt-16">
            <a href="#" x-on:click.prevent="showContent = true" class="inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">Show more</a>
        </div>
    </div>
</section>