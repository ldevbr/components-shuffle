<div x-data="{ modal: true }" :class="{'hidden': !modal}" class="fixed z-50 bottom-0 left-0 p-6 md:p-16">
    <div class="container mx-auto px-4">
        <div class="max-w-sm py-6 px-10 mx-auto w-full bg-white border rounded-2xl">
            <h5 class="text-lg font-medium mb-2">Privacy Settings</h5>
            <p class="text-gray-700 mb-8">By clicking “Accept Cookies”, you agree to the storing of cookies on your device to enhance site navigation, analyze site usage, and assist in our marketing efforts.</p>
            <div class="flex flex-wrap -mb-3">
                <div class="w-auto mb-3 mr-4">
                    <a x-on:click.prevent="modal = false" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-teal-900 border border-teal-900 hover:border-lime-500 bg-teal-900 hover:bg-lime-500 rounded-full transition duration-200">Accept All</a>
                </div>
                <div class="w-auto mb-3">
                    <a href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-black hover:text-white border border-teal-900 hover:bg-teal-900 rounded-full transition duration-200">Settings</a>
                </div>
            </div>
        </div>
    </div>
</div>