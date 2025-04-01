<section class="py-24 md:py-36" style="background: url('fily-assets/gradients/gradient-features.jpg'); background-size: cover;" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-white text-center font-bold">Features</h2>
        <p class="mb-20 text-xl text-white font-medium text-center">Explore the powerful features that make FilyTreck stand out in the realm of task management.</p>
        <div class="flex flex-wrap -m-2.5">
            <div class="w-full md:w-1/2 lg:w-2/3 p-2.5">
                <div class="py-20 px-10 md:px-16 h-full bg-white bg-opacity-20 border border-white rounded-3xl">
                    <h3 class="font-heading mb-6 text-3xl text-white font-bold">Everything in one app</h3>
                    <p class="mb-10 text-xl font-medium text-white leading-relaxed max-w-lg">Streamlining Your Tasks, Time, and Goals. Experience the ultimate convenience of having all your task management.</p>
                    <ul>
                        <li class="mb-5 flex items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Effortless Task Management</span>
                        </li>
                        <li class="mb-5 flex items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Intuitive Time Management</span>
                        </li>
                        <li class="mb-5 flex items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Comprehensive Goal Setting</span>
                        </li>
                        <li class="mb-5 flex items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Single Platform Convenience</span>
                        </li>
                        <li :class="{'hidden': !showContent}" class="mb-5 flex hidden items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">AI Assistant</span>
                        </li>
                        <li :class="{'hidden': !showContent}" class="mb-5 flex hidden items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Multi-language Support</span>
                        </li>
                        <li :class="{'hidden': !showContent}" class="flex hidden items-center">
                            <img class="mr-3" src="../../fily-assets/features/icon.svg" alt="">
                            <span class="text-lg font-medium text-white">Social Media Integration</span>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="w-full md:w-1/2 lg:w-1/3 p-2.5">
                <div class="flex flex-col h-full">
                    <div class="py-12 px-10 mb-5 flex-1 bg-white bg-opacity-20 border border-white rounded-3xl">
                        <h3 class="mb-7 font-heading text-2xl text-white font-bold">Increase in the productivity</h3>
                        <p class="text-white font-medium leading-relaxed">Experience a substantial boost in productivity with our streamlined approach, optimizing your workflow and time management.</p>
                    </div>
                    <div class="py-12 px-10 flex-1 bg-white bg-opacity-20 border border-white rounded-3xl">
                        <h3 class="mb-7 font-heading text-2xl text-white font-bold">Take charge of your time</h3>
                        <p class="text-white font-medium leading-relaxed">Effortless Time Management for Optimal Productivity. Discover effective strategies and tools to manage your time efficiently.</p>
                    </div>
                </div>
            </div>
        </div>
        <div :class="{'hidden': showContent}" class="flex justify-center mt-20">
            <a href="#" x-on:click.prevent="showContent = true" class="inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-pink-500 hover:bg-pink-600 focus:bg-ping-600 rounded-full focus:ring-4 focus:ring-pink-200 transition duration-200">See all features</a>
        </div>
    </div>
</section>