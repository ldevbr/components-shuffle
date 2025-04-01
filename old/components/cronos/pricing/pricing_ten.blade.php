<section class="py-20" x-data="{ license: 'lifetime' }">
    <div class="container mx-auto px-4">
        <div class="flex justify-center mb-6">
            <div class="bg-yellow-100 px-2 py-1 text-xs font-bold inline-block">Lorem ispum</div>
        </div>
        <h1 class="font-heading text-center text-4xl lg:text-5xl font-bold mb-4 max-w-5xl mx-auto">Lorem ipsum dolor sit amet consectutar domor at elis</h1>
        <p class="text-gray-600 mb-7 text-center max-w-lg mx-auto">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
        <div class="flex flex-wrap justify-center gap-10 mb-20">
            <div class="flex items-center gap-3">
                <div>
                    <input class="custom-radio-1 opacity-0 absolute z-10 h-4 w-4" id="lifetime" value="lifetime" x-model="license" type="radio">
                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-full">
                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8" fill="none">
                            <circle cx="4" cy="4" r="4" fill="#006251"></circle>
                        </svg>
                    </div>
                </div>
                <label :class="{'text-green-500 font-bold': license == 'lifetime', 'text-gray-600': license != 'lifetime'}" for="lifetime">Lifetime License</label>
                <div class="bg-yellow-500 px-2 py-1 text-xs font-bold">$150</div>
            </div>
            <div class="flex items-center gap-3">
                <div>
                    <input class="custom-radio-1 opacity-0 absolute z-10 h-4 w-4" id="monthly" value="monthly" x-model="license" type="radio">
                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-full">
                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="8" height="8" viewBox="0 0 8 8" fill="none">
                            <circle cx="4" cy="4" r="4" fill="#006251"></circle>
                        </svg>
                    </div>
                </div>
                <label :class="{'text-green-500 font-bold': license == 'monthly', 'text-gray-600': license != 'monthly'}" for="monthly">Monthly License</label>
                <div class="bg-yellow-500 px-2 py-1 text-xs font-bold">$85</div>
            </div>
        </div>
        <div class="bg-gray-50 p-8">
            <div class="flex items-center gap-8">
                <div class="w-full lg:w-1/2">
                    <p class="text-center text-gray-600">Sign up</p>
                    <h2 class="font-heading text-center text-4xl font-bold mb-6">Finish your payment</h2>
                    <form action="">
                        <input class="w-full px-6 py-3 text-sm placeholder-gray-300 mb-6 focus:ring focus:ring-gray-200 transition duration-200 outline-none" type="text" placeholder="E-Mail address">
                        <input class="w-full px-6 py-3 text-sm placeholder-gray-300 mb-6 focus:ring focus:ring-gray-200 transition duration-200 outline-none" type="text" placeholder="Password">
                        <div class="flex items-center gap-4 mb-6">
                            <div>
                                <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="terms" type="checkbox">
                                <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-sm">
                                    <svg class="hidden" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><path fill="none" stroke="white" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 10l3 3l6-6"></path></svg>
                                </div>
                            </div>
                            <label class="text-gray-600 text-sm" for="terms">By signing up, you agree to our Terms, Data Policy and Cookies Policy.</label>
                        </div>
                        <button class="px-6 py-3 block text-center w-full bg-yellow-500 text-sm font-bold hover:bg-yellow-400 focus:ring focus:ring-yellow-200 transition duration-200" type="submit">Get Started</button>
                    </form>
                </div>
                <div class="hidden lg:block">
                    <div class="relative">
                        <div class="absolute inset-0 bg-green-500 w-full opacity-80 h-full z-10"></div>
                        <img class="w-full object-cover" src="https://images.unsplash.com/photo-1502945015378-0e284ca1a5be?ixlib=rb-1.2.1&amp;ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&amp;auto=format&amp;fit=crop&amp;w=750&amp;q=80" alt="">
                        <div class="absolute bottom-0 left-0 ml-8 mb-8 z-10 max-w-md">
                            <h6 class="text-xl text-white font-bold mb-2">Lorem ipsum dolor sit amet consectutar domor at elis</h6>
                            <p class="text-green-100 text-sm">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>