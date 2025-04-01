<div x-data="{ modal: true }" :class="{'hidden': !modal}" class="fixed z-50 bottom-0 w-full p-6 md:p-16">
    <div class="container mx-auto px-4">
        <div class="py-6 px-10 mx-auto w-full bg-lime-500 rounded-2xl">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full lg:w-2/3 px-4 mb-8 lg:mb-0">
                    <p>By clicking “Accept Cookies”, you agree to the storing of cookies on your device to enhance site navigation, analyze site usage, and assist in our marketing efforts.</p>
                </div>
                <div class="w-full lg:w-1/3 px-4 md:text-right">
                    <a x-on:click.prevent="modal = false" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white border border-teal-900 hover:border-black bg-teal-900 hover:bg-black rounded-full transition duration-200">Accept All</a>
                </div>
            </div>
        </div>
    </div>
</div>