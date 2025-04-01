<section x-data="{ activeSlide: 1, slideCount: 3 }" class="bg-darkGreen-900 pt-32 pb-56">
    <div class="container mx-auto px-4">
        <h1 class="font-heading text-white text-center mb-4 text-4xl md:text-5xl font-bold">Meet our team</h1>
        <p class="text-white text-opacity-70 mb-20 text-center">Meet our diverse and world-class problem solvers. We come from all corners of the globe.</p>
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <div class="lg:pt-20">
                    <div class="flex flex-col justify-between gap-12 h-full">
                        <div class="overflow-hidden">
                            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                                <div class="inline-block w-full whitespace-normal">
                                    <p class="text-white text-4xl font-semibold mb-4">Milena Graz</p>
                                    <p class="text-white text-opacity-70 mb-4">Founder &amp; CMO</p>
                                    <div class="flex gap-4">
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/twitter-x-logo.svg" alt="">
                                        </a>
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/linkedin-logo.svg" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="inline-block w-full whitespace-normal">
                                    <p class="text-white text-4xl font-semibold mb-4">Mike Nelson</p>
                                    <p class="text-white text-opacity-70 mb-4">Head of Technology</p>
                                    <div class="flex gap-4">
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/twitter-x-logo.svg" alt="">
                                        </a>
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/linkedin-logo.svg" alt="">
                                        </a>
                                    </div>
                                </div>
                                <div class="inline-block w-full whitespace-normal">
                                    <p class="text-white text-4xl font-semibold mb-4">Jannick Cole</p>
                                    <p class="text-white text-opacity-70 mb-4">Community Manager</p>
                                    <div class="flex gap-4">
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/twitter-x-logo.svg" alt="">
                                        </a>
                                        <a href="#" class="inline-block">
                                            <img class="h-5" src="vista-assets/images/logos/linkedin-logo.svg" alt="">
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-6">
                            <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="rounded-full w-10 h-10 flex items-center justify-center text-white hover:text-opacity-100 text-opacity-40 border border-white border-opacity-40 hover:bg-opacity-100 hover:text-black transition duration-200 bg-white bg-opacity-5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <g>
                                      <path d="M13.125 16.25L6.875 10L13.125 3.75" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </g>
                                </svg>
                            </button>
                            <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="rounded-full w-10 h-10 flex items-center justify-center text-white hover:text-opacity-100 text-opacity-40 border border-white border-opacity-40 hover:bg-opacity-100 hover:text-black transition duration-200 bg-white bg-opacity-5">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                    <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-2/3 p-4">
                <div class="max-w-2xl lg:ml-auto">
                    <div class="overflow-hidden">
                        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                            <div class="inline-block w-full whitespace-normal">
                                <div class="flex flex-wrap -m-4">
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="rounded-2xl pt-16 bg-gradient-to-t from-green-400 via-green-500 to-darkGreen-900 h-full overflow-hidden flex flex-col justify-end">
                                            <img class="mx-auto h-80 object-cover" src="vista-assets/images/team/team2.png" alt="">
                                        </div>
                                    </div>
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="bg-greenSecondary-900 rounded-2xl px-10 py-20 h-full">
                                            <p class="text-white max-w-xs mx-auto">
                                                <span class="text-lg font-semibold">Milena</span>
                                                <span>is the visionary behind Vista, bringing with them a wealth of experience in accounting and finance. With a passion for innovation and a keen eye for market trends, they embarked on the journey of creating Vista with the mission to make bookkeeping simple.</span>
                                            </p>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <div class="flex flex-wrap -m-4">
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="rounded-2xl pt-16 bg-gradient-to-t from-green-400 via-green-500 to-darkGreen-900 h-full overflow-hidden flex flex-col justify-end">
                                            <img class="mx-auto h-80 object-cover" src="vista-assets/images/team/team3.png" alt="">
                                        </div>
                                    </div>
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="bg-greenSecondary-900 rounded-2xl px-10 py-20 h-full">
                                            <p class="text-white max-w-xs mx-auto">
                                                <span class="text-lg font-semibold">Mike</span>
                                                <span>is the driving force behind Aurora, drawing from her extensive background in software development and user experience design. Fueled by a desire to revolutionize project management, she founded Aurora with a commitment to streamlining workflows and enhancing collaboration among teams.</span>
                                            </p>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                            <div class="inline-block w-full whitespace-normal">
                                <div class="flex flex-wrap -m-4">
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="rounded-2xl pt-16 bg-gradient-to-t from-green-400 via-green-500 to-darkGreen-900 h-full overflow-hidden flex flex-col justify-end">
                                            <img class="mx-auto h-80 object-cover" src="vista-assets/images/team/team4.png" alt="">
                                        </div>
                                    </div>
                                    <div class="w-full lg:w-1/2 p-4">
                                        <div class="bg-greenSecondary-900 rounded-2xl px-10 py-20 h-full">
                                            <p class="text-white max-w-xs mx-auto">
                                                <span class="text-lg font-semibold">Jannick</span>
                                                <span>spearheads Stellar, leveraging his expertise in data analytics and machine learning. Motivated by a mission to empower businesses with actionable insights, he established Stellar to provide cutting-edge solutions for harnessing the power of data effectively.</span>
                                            </p>
                                        </div> 
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>