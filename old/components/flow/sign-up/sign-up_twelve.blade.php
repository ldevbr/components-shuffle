<section class="py-12 bg-orange-50">
        <div class="container px-4 mx-auto">
            <div class="flex flex-wrap items-center -mx-4">
                <div class="w-full md:w-1/3 lg:w-1/2 px-4 order-last md:order-first">
                    <img class="block w-full max-w-sm md:max-w-sm mx-auto" src="flow-assets/sign-in/circle-complet-side.png" alt="">
                </div>
                <div class="w-full md:w-2/3 lg:w-1/2 px-4 mb-12 md:mb-0">
                    <div class="max-w-sm mx-auto md:mr-0">
                        <form action="">
                            <h3 class="text-4xl text-center font-medium mb-10">Create your account</h3>
                            <label for="" class="block pl-4 mb-1 text-sm font-medium">Full name</label>
                            <input type="text" class="w-full px-4 py-3 mb-6 outline-none ring-offset-0 focus:ring-2 focus:ring-lime-500 shadow rounded-full">
                            <label for="" class="block pl-4 mb-1 text-sm font-medium">Email</label>
                            <input type="email" class="w-full px-4 py-3 mb-6 outline-none ring-offset-0 focus:ring-2 focus:ring-lime-500 shadow rounded-full">
                            <label for="" class="block pl-4 mb-1 text-sm font-medium">Password</label>
                            <div class="relative mb-6" x-data="{ visible: false }">
                                <input type="password" :type="visible ? 'text': 'password'" class="relative w-full px-4 py-3 outline-none ring-offset-0 focus:ring-2 focus:ring-lime-500 shadow rounded-full">
                                <a href="#" x-on:click.prevent="visible = !visible" class="absolute top-1/2 right-0 transform -translate-y-1/2 mr-4">
                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M1.75 10C1.75 10 4.75 4 10 4C15.25 4 18.25 10 18.25 10C18.25 10 15.25 16 10 16C4.75 16 1.75 10 1.75 10Z" stroke="#646A69" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M10 12.25C11.2426 12.25 12.25 11.2426 12.25 10C12.25 8.75736 11.2426 7.75 10 7.75C8.75736 7.75 7.75 8.75736 7.75 10C7.75 11.2426 8.75736 12.25 10 12.25Z" stroke="#646A69" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </a>
                            </div>
                            <div class="text-right mb-10">
                                <a href="#" class="inline-block text-sm underline font-medium">Forgot password?</a>
                            </div>
                            <a href="#" class="inline-flex w-full py-3 px-6 items-center justify-center text-lg font-medium text-white hover:text-teal-900 border border-teal-900 hover:border-lime-500 bg-teal-900 hover:bg-lime-500 rounded-full transition duration-200">Create account</a>
                            <span class="block text-center py-4 mx-auto text-gray-700">or</span>
                            <a href="#" class="inline-flex w-full py-3 px-6 items-center justify-center text-lg font-medium text-black hover:text-white border border-teal-900 hover:bg-black rounded-full transition duration-200">
                                <img src="flow-assets/sign-in/google-icon.svg" alt="">
                                <span class="ml-4">Continue with Google</span>
                            </a>
                        </form>
                        <div class="mt-12 md:mt-20 text-center">
                            <p>
                                <span>Already have an account?</span>
                                <a href="#" class="inline-block font-medium underline hover:text-lime-600">Login</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>