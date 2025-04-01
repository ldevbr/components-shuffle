<section>
        <div x-data="{ modal: true }" x-show="modal" class="fixed z-50 bottom-0 left-0 w-full">
            <div class="py-6 bg-teal-900">
                <div class="container mx-auto px-4">
                    <div class="flex flex-wrap items-center -mx-4">
                        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
                            <h5 class="text-lg font-medium text-white">Privacy Settings</h5>
                            <p class="text-white opacity-80">This site uses third-party website tracking technologies to provide and continually improve our services.</p>
                        </div>
                        <div class="w-full md:w-1/2 px-4">
                            <div class="flex flex-wrap md:justify-end -mb-3">
                                <div class="w-auto mb-3 mr-4">
                                    <a x-on:click.prevent="modal = false" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-white hover:text-teal-900 border border-white hover:bg-white rounded-full transition duration-200">Deny</a>
                                </div>
                                <div class="w-auto mb-3">
                                    <a x-on:click.prevent="modal = false" href="#" class="inline-flex py-4 px-6 items-center justify-center text-lg font-medium text-black border border-lime-500 hover:border-white bg-lime-500 hover:bg-white rounded-full transition duration-200">Accept All</a>
                                </div>
                            </div>
                        </div>
                    </div>
               </div>
            </div>
        </div>
    </section>