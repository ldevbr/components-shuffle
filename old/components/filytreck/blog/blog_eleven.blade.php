<section class="py-24 md:py-40 bg-gray-50" x-data="{ showContent: false }">
    <div class="container mx-auto px-4">
        <h2 class="mb-24 font-heading text-4xl md:text-5xl font-bold text-center">Recent happenings and updates</h2>
        <div class="flex flex-wrap -m-6">
            <div class="w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/people2.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">2023 Remote Work: A Comprehensive Guide</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/woman.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">Mastering the Art of Project Management Success</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
            <div class="w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/work.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">Optimal Work Management Software for Firms</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/people2.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">Work Software Essentials</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/woman.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">Project Management Mastery</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
            <div :class="{'hidden': !showContent}" class="hidden w-full md:w-1/3 p-6">
                <div class="relative h-full bg-white overflow-hidden rounded-3xl">
                    <div class="group relative overflow-hidden" style="height: 308px">
                        <img class="absolute w-full h-full object-cover transform group-hover:scale-105 transition duration-200" src="fily-assets/blog/work.jpg" alt="">
                    </div>
                    <div class="pt-10 px-10 pb-12">
                        <a href="#" class="hover:underline">
                            <h3 class="mb-4 font-heading text-xl font-medium leading-tight">2024 Remote Work Guide</h3>
                        </a>
                        <p class="text-gray-500 font-medium">I have embraced remote work for well over six years, and possibly much longer by the time you come across this—well before the global pandemic pushed professionals to transition their offices to their homes.</p>
                    </div>
                </div>
            </div>
        </div>
        <div :class="{'hidden': showContent}" class="flex justify-center mt-18">
            <a x-on:click.prevent="showContent = true" href="#" class="inline-flex justify-center items-center text-center h-18 py-8 px-10 font-semibold text-white hover:text-white focus:text-white bg-blue-500 hover:bg-blue-600 focus:bg-blue-600 rounded-full focus:ring-4 focus:ring-blue-200 transition duration-200">View all news</a>
        </div>
    </div>
</section>