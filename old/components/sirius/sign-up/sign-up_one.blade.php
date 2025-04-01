<section class="relative py-8" x-data="{ activeSlide: 1 }">
    <div class="flex flex-wrap -m-4">
        <div class="w-full lg:w-1/2 p-4">
            <div class="lg:py-20 px-4">
                <div class="max-w-md mx-auto">
                    <a class="inline-block mb-12" href="#">
                        <img class="h-6" src="sirius-assets/images/logos/sirius-logo.svg" alt="">
                    </a>
                    <h2 class="mb-8 text-blue-900 text-3xl font-semibold">Pleased to meet you! 👋</h2>
                    <p class="mb-8 text-gray-500 text-sm">Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat nostrud amet.</p>
                    <form>
                        <label class="block text-gray-500 text-sm mb-2" for="username">Username</label>
                        <input class="w-full rounded-2xl border border-gray-200 px-6 py-3 mb-6 focus:ring-2 focus:ring-gray-200 transition duration-200 outline-none" type="text" id="username" placeholder="Super Mario">
                        <label class="block text-gray-500 text-sm mb-2" for="email">Email Address</label>
                        <input class="w-full rounded-2xl border border-gray-200 px-6 py-3 mb-6 focus:ring-2 focus:ring-gray-200 transition duration-200 outline-none" type="text" id="email" placeholder="supermario@example.com">
                        <label class="block text-gray-500 text-sm mb-2" for="password">Password</label>
                        <input class="w-full rounded-2xl border border-gray-200 px-6 py-3 mb-6 focus:ring-2 focus:ring-gray-200 transition duration-200 outline-none" type="password" id="password" placeholder="*******">
                        <div class="flex items-center mb-8">
                            <div class="mr-4">
                                <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="remember-me" type="checkbox">
                                <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                    <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                        <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </div>
                            </div>
                            <label class="text-gray-500 text-sm" for="remember-me">Remember me</label>
                        </div>
                        <button type="submit" class="w-full mb-4 text-center px-6 py-3 h-full rounded-2xl text-white text-sm font-medium shadow-sm bg-blue-500 hover:bg-blue-600 focus:ring focus:ring-blue-300 transition duration-200">Sign up</button>
                        <p class="text-center text-gray-500 text-sm">
                            <span>Already have an account?</span>
                            <a href="#" class="font-medium text-blue-500 hover:text-blue-600 transition duration-200">Login 🚀</a>
                        </p>
                    </form>
                </div>
                <div class="lg:hidden mt-8 bg-blue-900 py-16 px-8 max-w-md mx-auto text-center">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                            <div class="flex-shrink-0 px-4 w-full">
                                <h5 class="mb-4 text-xl font-semibold text-white">Stay up to date with your audience</h5>
                                <p class="mb-10 text-sm text-opacity-80 text-white">Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.</p>
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <h5 class="mb-4 text-xl font-semibold text-white">Engage with Your Community</h5>
                                <p class="mb-10 text-sm text-opacity-80 text-white">Stay connected by understanding your audience's needs and preferences. Open communication fosters loyalty and strengthens relationships.</p>
                            </div>
                            <div class="flex-shrink-0 px-4 w-full">
                                <h5 class="mb-4 text-xl font-semibold text-white">Build Trust Through Communication</h5>
                                <p class="mb-10 text-sm text-opacity-80 text-white">Consistent and transparent messaging builds credibility, helping your audience feel valued and understood.</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex justify-center">
                        <button x-on:click="activeSlide=1" class="rounded-full w-2 h-2 mr-3" :class="{'bg-red-500': activeSlide==1,'bg-gray-500': activeSlide!=1}"></button>
                        <button x-on:click="activeSlide=2" class="rounded-full w-2 h-2 mr-3" :class="{'bg-red-500': activeSlide==2,'bg-gray-500': activeSlide!=2}"></button>
                        <button x-on:click="activeSlide=3" class="rounded-full w-2 h-2" :class="{'bg-red-500': activeSlide==3,'bg-gray-500': activeSlide!=3}"></button>
                    </div>
                </div>
            </div>
        </div>
        <div class="hidden lg:block absolute top-0 bottom-0 right-0 w-1/2 bg-blue-900">
            <img class="object-cover w-full object-bottom" style=" max-height: 750px;" src="sirius-assets/images/background.png" alt="">
            <div class="relative -mt-20 max-w-md mx-auto text-center">
                <div class="overflow-hidden">
                    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100 + '%)'" class="flex -mx-4 transition-transform duration-500" style="transform: translateX(-0%)">
                        <div class="flex-shrink-0 px-4 w-full">
                            <h5 class="mb-4 text-xl font-semibold text-white">Stay up to date with your audience</h5>
                            <p class="mb-10 text-sm text-opacity-80 text-white">Amet minim mollit non deserunt ullamco est sit aliqua dolor do amet sint. Velit officia consequat duis enim velit mollit. Exercitation veniam consequat sunt nostrud amet.</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h5 class="mb-4 text-xl font-semibold text-white">Engage with Your Community</h5>
                            <p class="mb-10 text-sm text-opacity-80 text-white">Stay connected by understanding your audience's needs and preferences. Open communication fosters loyalty and strengthens relationships.</p>
                        </div>
                        <div class="flex-shrink-0 px-4 w-full">
                            <h5 class="mb-4 text-xl font-semibold text-white">Build Trust Through Communication</h5>
                            <p class="mb-10 text-sm text-opacity-80 text-white">Consistent and transparent messaging builds credibility, helping your audience feel valued and understood.</p>
                        </div>
                    </div>
                </div>
                <div class="flex justify-center">
                    <button x-on:click="activeSlide=1" class="rounded-full w-2 h-2 mr-3" :class="{'bg-red-500': activeSlide==1,'bg-gray-500': activeSlide!=1}"></button>
                    <button x-on:click="activeSlide=2" class="rounded-full w-2 h-2 mr-3" :class="{'bg-red-500': activeSlide==2,'bg-gray-500': activeSlide!=2}"></button>
                    <button x-on:click="activeSlide=3" class="rounded-full w-2 h-2" :class="{'bg-red-500': activeSlide==3,'bg-gray-500': activeSlide!=3}"></button>
                </div>
            </div>
        </div>
    </div>
</section>