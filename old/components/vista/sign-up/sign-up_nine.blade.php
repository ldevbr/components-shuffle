<section class="bg-darkGreen-900 py-60 relative" x-data="{ activeSlide: 1 }">
    <div class="absolute top-6 left-6">
        <a href="#" class="inline-flex items-center gap-2 text-white hover:text-opacity-70 transition duration-200">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-semibold text-sm">Back to Home</span>
        </a>    
    </div>
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="pr-4 lg:pr-16 py-10 lg:border-r border-gray-800">
                    <img class="h-12 mb-10" src="vista-assets/images/sign-up/logo-green.png" alt="">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                            <div class="inline-block w-full whitespace-normal">
                                <p class="text-white mb-10 max-w-sm">“Now more than ever, cash is king. Vista meets this need by providing access to a new, non-dilutive financing option with the ability to attract and retain customers through flexible payment options.”</p>
                                <p class="text-white font-semibold mb-1">James Dean</p>
                                <p class="text-white text-opacity-50 mb-10">Founder, Lume</p>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <p class="text-white mb-10 max-w-sm">“In today's fast-paced market, agility is paramount. Enter SwiftCapital, offering a dynamic solution to financial needs without sacrificing equity. Empower your business with the freedom to innovate and grow, while keeping control firmly in your hands.”</p>
                                <p class="text-white font-semibold mb-1">Sarah Thompson</p>
                                <p class="text-white text-opacity-50 mb-10">CEO, LuminateTech</p>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <p class="text-white mb-10 max-w-sm">“In an era of uncertainty, stability is priceless. Introducing FundGuard, the answer to your capital concerns. With our innovative approach, you can secure the funds you need without compromising ownership.”</p>
                                <p class="text-white font-semibold mb-1">Alex Chen</p>
                                <p class="text-white text-opacity-50 mb-10">Co-Founder, NovaTech Solutions</p>
                            </div>
                        </div>
                    </div>
                    <div class="flex gap-1">
                        <button x-on:click="activeSlide=1" class="rounded-sm bg-white" :class="activeSlide==1 ? 'w-5' : 'w-2 bg-opacity-30'" style="height:2px"></button>
                        <button x-on:click="activeSlide=2" class="rounded-sm bg-white" :class="activeSlide==2 ? 'w-5' : 'w-2 bg-opacity-30'" style="height:2px"></button>
                        <button x-on:click="activeSlide=3" class="rounded-sm bg-white" :class="activeSlide==3 ? 'w-5' : 'w-2 bg-opacity-30'" style="height:2px"></button>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-col justify-center h-full max-w-md py-10 pl-4 lg:pl-16">
                    <h1 class="font-heading text-white text-4xl font-bold mb-8">Welcome back</h1>
                    <form action="">
                        <label for="email" class="block text-sm mb-2 text-white font-medium">Email</label>
                        <input type="email" class="px-4 py-3 mb-6 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full" placeholder="john@email.com">
                        <button type="submit" class="group relative inline-block w-full mb-8 p-0.5 font-semibold overflow-hidden rounded-full shadow-green hover:shadow-none focus:shadow-none">
                            <div class="absolute inset-0 bg-gradient-to-b from-green-400 to-green-500 rounded-full"></div>
                            <div class="relative z-50 flex justify-center items-center py-2 px-4 bg-green-500 group-hover:bg-green-600 group-focus:bg-green-600 rounded-full transition duration-200">
                                <p class="text-white text-center">Log in</p>
                            </div>
                        </button>
                        <p class="text-center text-white text-sm">
                            <span class="text-opacity-70">Don’t have an account?</span>
                            <a href="#" class="text-white font-semibold hover:text-opacity-70 transition duration-200">Sign up</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>