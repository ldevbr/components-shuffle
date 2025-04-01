<div x-data="{ modal: true }" :class="{'hidden': !modal}" class="fixed bottom-0 z-50 left-0 p-6 md:p-16">
    <div class="container mx-auto px-4">
        <div class="max-w-sm py-6 px-10 mx-auto w-full bg-white border rounded-2xl">
            <p class="mb-8">By clicking “Accept Cookies”, you agree to the storing of cookies on your device to enhance site navigation, analyze site usage, and assist in our marketing efforts.</p>
            <a x-on:click.prevent="modal = false" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-teal-900 border border-teal-900 hover:border-lime-500 bg-teal-900 hover:bg-lime-500 rounded-full transition duration-200">Accept All</a>
        </div>
    </div>
</div>