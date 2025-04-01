<section class="py-32" x-data="{ pricing: ''}" x-init="pricing = $refs.pricing1.textContent">
    <div class="container mx-auto px-4">
        <p class="tracking-tight text-gray-600 font-medium text-center mb-6">Say hello to Shuffle</p>
        <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-6">Pricing &amp; Plans</h1>
        <p class="tracking-tight text-gray-700 text-lg text-center max-w-2xl mx-auto mb-14">Shuffle gives you the blocks &amp; components you need to create a truly professional website, landing page or admin panel for your SaaS.</p>
        <div class="flex justify-center mb-6">
            <div class="rounded-4xl border border-gray-100 p-2 flex flex-wrap items-center">
                <span x-ref="pricing1" x-on:click="pricing = $refs.pricing1.textContent" :class="{'text-white bg-orange-400': $refs.pricing1.textContent == pricing }" class="inline-block rounded-4xl bg-orange-400 py-2 px-5 text-white font-medium tracking-tight">Monthly</span>
                <span x-ref="pricing2" x-on:click="pricing = $refs.pricing2.textContent" :class="{'text-white bg-orange-400': $refs.pricing2.textContent == pricing }" class="inline-block rounded-4xl py-2 px-5 font-medium tracking-tight">Yearly</span>
                <span class="inline-block bg-orange-100 px-3 py-2 rounded-full text-xs font-semibold tracking-tight">SAVE 30%</span>
            </div>
        </div>
        <div class="flex justify-center">
            <div class="overflow-x-auto">
                <div class="flex gap-6">
                    <div class="w-96 flex-shrink-0">
                        <div class="border border-gray-100 rounded-2xl p-8">
                            <p class="tracking-tight text-lg font-semibold mb-2">Basic</p>
                            <p class="tracking-tight text-gray-700 mb-8">Lorem ipsum dolor sit consectetur adipiscing elit of there.</p>
                            <h2 class="font-heading tracking-tight mb-8">
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }" class="text-5xl font-medium">$49</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden text-5xl font-medium">$99</span>
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }">/ month</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden">/ yearly</span>
                            </h2>
                            <div class="w-full h-px bg-gray-100 mb-8"></div>
                            <ul class="flex flex-col gap-4 mb-6">
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">Downloadable Files</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">Commercial Uses</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">5,200+ Digital Assets</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">10 Downloads per Day</span>
                                </li>
                            </ul>
                            <a href="#" class="bg-black mb-3 h-16 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 tracking-tight font-bold text-white transition duration-200">Get Started Now</a>    
                            <p class="tracking-tight text-gray-500 text-sm">No credit card required</p>
                        </div>
                    </div>
                    <div class="w-96 flex-shrink-0">
                        <div class="bg-black rounded-2xl p-8 relative overflow-hidden">
                            <img class="absolute bottom-0 right-0" src="consulty-assets/pricing/shapes1.svg" alt="">
                            <div class="absolute right-3 top-3">
                                <span class="inline-block bg-gray-800 rounded-lg px-3 py-2 text-sm font-semibold text-white">Most Popular</span>
                            </div>
                            <p class="tracking-tight text-lg text-white font-semibold mb-2">Standard</p>
                            <p class="tracking-tight text-gray-200 mb-8">Lorem ipsum dolor sit consectetur adipiscing elit of there.</p>
                            <h2 class="font-heading tracking-tight mb-8 text-white">
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }" class="text-5xl font-medium">$99</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden text-5xl font-medium">$199</span>
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }">/ month</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden">/ yearly</span>
                            </h2>
                            <div class="w-full h-px bg-gray-800 mb-8"></div>
                            <ul class="flex flex-col gap-4 mb-6">
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium text-white">Downloadable Files</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium text-white">Commercial Uses</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium text-white">5,200+ Digital Assets</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium text-white">10 Downloads per Day</span>
                                </li>
                            </ul>
                            <a href="#" class="bg-white h-16 mb-3 border border-gray-200 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 tracking-tight font-bold transition duration-200">Get Started Now</a>
                            <p class="tracking-tight text-gray-500 text-sm">No credit card required</p>
                        </div>
                    </div>
                    <div class="w-96 flex-shrink-0">
                        <div class="border border-gray-100 rounded-2xl p-8">
                            <p class="tracking-tight text-lg font-semibold mb-2">Pro</p>
                            <p class="tracking-tight text-gray-700 mb-8">Lorem ipsum dolor sit consectetur adipiscing elit of there.</p>
                            <h2 class="font-heading tracking-tight mb-8">
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }" class="text-5xl font-medium">$149</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden text-5xl font-medium">$249</span>
                                <span :class="{'hidden': $refs.pricing2.textContent == pricing }">/ month</span>
                                <span :class="{'hidden': $refs.pricing1.textContent == pricing }" class="hidden">/ yearly</span>
                            </h2>
                            <div class="w-full h-px bg-gray-100 mb-8"></div>
                            <ul class="flex flex-col gap-4 mb-6">
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">Downloadable Files</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">Commercial Uses</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">5,200+ Digital Assets</span>
                                </li>
                                <li class="flex items-center gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="19" height="18" viewBox="0 0 19 18" fill="none">
                                        <path d="M4.20508 9.75L7.20508 12.75L14.7051 5.25" stroke="#FF8A0A" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                    <span class="tracking-tight font-medium">10 Downloads per Day</span>
                                </li>
                            </ul>
                            <a href="#" class="bg-black mb-3 h-16 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 tracking-tight font-bold text-white transition duration-200">Get Started Now</a>    
                            <p class="tracking-tight text-gray-500 text-sm">No credit card required</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>