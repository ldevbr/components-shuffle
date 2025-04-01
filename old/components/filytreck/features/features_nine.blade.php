<section class="py-24 md:py-36" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-10 font-heading text-4xl md:text-5xl text-center font-bold">Features</h2>
        <p class="mb-20 text-xl text-gray-500 font-medium text-center">Explore the powerful features that make FilyTreck stand out in the realm of task management.</p>
        <div class="flex flex-wrap divide-y md:divide-y-0 md:divide-x divide-gray-100 -m-10">
            <div class="w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-orange-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/app.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold leading-snug">Everything in one app</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">Streamlining Your Tasks, Time, and Goals. Experience the ultimate convenience of having all your task management.</p>
            </div>
            <div class="w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-blue-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/chat-arrow.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold">Increase in the productivity</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">Experience a substantial boost in productivity with our streamlined approach, optimizing your workflow and time management.</p>
            </div>
            <div class="w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-purple-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/comments.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold leading-snug">Efficient contact with the client</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">Facilitate seamless communication and effortless engagement with clients through our efficient features.</p>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-orange-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/app.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold leading-snug">Task Manager</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">Organize and prioritize tasks for maximum productivity.</p>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-blue-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/chat-arrow.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold">Secure Payments</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">Handle transactions securely within the app.</p>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-10">
                <div class="flex flex-wrap items-center -m-2.5 mb-8">
                    <div class="w-auto p-2.5">
                        <div class="flex items-center justify-center w-14 h-14 bg-purple-500 rounded-xl">
                            <img class="h-6" src="fily-assets/features/comments.svg" alt="">
                        </div>
                    </div>
                    <div class="flex-1 p-2.5">
                        <h3 class="font-heading text-xl font-bold leading-snug">Analytics Snapshot</h3>
                    </div>
                </div>
                <p class="text-gray-500 font-medium leading-relaxed">View project insights and performance metrics at a glance.</p>
            </div>
        </div>
        <div :class="{'hidden': showContent}" class="flex justify-center mt-14">
            <a href="#" x-on:click.prevent="showContent = true" class="inline-flex justify-center items-center text-center h-18 p-8 px-10 font-semibold bg-white hover:bg-gray-50 focus:bg-ping-600 rounded-full border border-gray-100 focus:ring-4 focus:ring-gray-100 transition duration-200">See all features</a>
        </div>
    </div>
</section>