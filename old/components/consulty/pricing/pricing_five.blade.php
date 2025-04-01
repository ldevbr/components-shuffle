<section class="px-8 md:px-32 py-24" x-data="{ toggle: false }">
    <h1 class="font-heading tracking-tight text-4xl md:text-6xl font-medium text-center mb-6">Choose your plan</h1>
    <p class="tracking-tight text-gray-700 text-lg mb-20 text-center max-w-xl mx-auto">Established fact that a reader will be distracted by the way readable content of a page when looking at its layout.</p>
    <div class="flex justify-center items-center gap-6 flex-wrap mb-12">
        <p class="tracking-tight text-lg font-medium">Monthly billing</p>
        <div class="p-1 w-14 h-8 bg-orange-500 rounded-full" x-on:click="toggle = !toggle">
            <div class="relative">
              <input class="opacity-0 absolute z-10 h-8 w-14 top-0 left-0" type="checkbox">
              <div class="absolute left-0 transform w-6 h-6 bg-white rounded-full transition-all duration-300" :class="{'left-6': toggle}"></div>
            </div>
          </div>
        <p class="tracking-tight text-lg font-medium">Annual billing</p>
        <span class="inline-block rounded-full bg-orange-100 px-4 py-1 font-bold tracking-tight">25% OFF</span>
    </div>
    <div class="flex justify-center">
        <div class="overflow-x-auto">
            <div class="flex gap-6">
                <div class="w-96 flex-shrink-0">
                    <div class="border border-gray-200 rounded-2xl h-full">
                        <div class="p-8 border-b border-gray-100">
                            <p class="tracking-tight text-lg font-semibold mb-2">Free</p>
                            <p class="text-gray-700 tracking-tight mb-32">Get started with the basic features, but grow as fast as others.</p>
                            <h2 class="font-heading tracking-tight text-5xl font-medium mb-2">$0</h2>
                            <p class="tracking-tight text-gray-600 mb-12">No credit card required</p>
                            <a href="#" class="bg-white h-16 w-full border border-gray-200 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 tracking-tight font-bold transition duration-200">Book A Free Call</a>
                        </div>
                        <div class="p-8">
                            <p class="tracking-tight font-semibold mb-7">Free includes:</p>
                            <ul class="flex flex-col gap-4">
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">50 Job Monitor</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">1 Active Project</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Basic Support</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="w-96 flex-shrink-0">
                    <div class="border border-orange-400 rounded-2xl h-full">
                        <div class="p-8 border-b border-gray-100">
                            <p class="tracking-tight text-lg font-semibold mb-2">Professional</p>
                            <p class="text-gray-700 tracking-tight mb-32">Access advanced features for your business growth.</p>
                            <h2 :class="{'hidden': toggle}" class="font-heading tracking-tight text-5xl font-medium mb-2">$99</h2>
                            <h2 :class="{'hidden': !toggle}" class="hidden font-heading tracking-tight text-5xl font-medium mb-2">$199</h2>
                            <p :class="{'hidden': toggle}" class="tracking-tight text-gray-600 mb-12">/month, billing</p>
                            <p :class="{'hidden': !toggle}" class="hidden tracking-tight text-gray-600 mb-12">/annually, billing</p>
                            <a href="#" class="bg-black h-16 w-full rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-orange-600 focus:bg-orange-500 focus:ring-4 focus:ring-orange-200 tracking-tight font-bold text-white transition duration-200">Book A Free Call</a>
                        </div>
                        <div class="p-8">
                            <p class="tracking-tight font-semibold mb-7">All free features, plus:</p>
                            <ul class="flex flex-col gap-4">
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">150 Job Monitor</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">10 Active Project</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Up to 10 Team Members</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">90 Days Message History</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Project Management</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Premium Support</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Access to Consulty Team</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="w-96 flex-shrink-0">
                    <div class="border border-gray-200 rounded-2xl h-full">
                        <div class="p-8 border-b border-gray-100">
                            <p class="tracking-tight text-lg font-semibold mb-2">Organization</p>
                            <p class="text-gray-700 tracking-tight mb-32">Utilize the full features of Consulty and bring results faster.</p>
                            <h2 class="font-heading tracking-tight text-5xl font-medium mb-2">Let’s chat</h2>
                            <p class="tracking-tight text-gray-600 mb-12">custom pricing</p>
                            <a href="#" class="bg-white h-16 w-full border border-gray-200 rounded-full px-5 py-4 inline-flex items-center justify-center hover:bg-gray-100 focus:bg-gray-100 focus:ring-4 focus:ring-gray-200 tracking-tight font-bold transition duration-200">Book A Free Call</a>
                        </div>
                        <div class="p-8">
                            <p class="tracking-tight font-semibold mb-7">All free features, plus:</p>
                            <ul class="flex flex-col gap-4">
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Unlimited Job Monitor</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Unlimited Active Projects</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Up to 100 Team Members</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">90 Days Message History</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Project Management</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Premium Support</span>
                                </li>
                                <li class="flex items-center flex-wrap gap-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd" d="M16.7071 5.29289C17.0976 5.68342 17.0976 6.31658 16.7071 6.70711L8.70711 14.7071C8.31658 15.0976 7.68342 15.0976 7.29289 14.7071L3.29289 10.7071C2.90237 10.3166 2.90237 9.68342 3.29289 9.29289C3.68342 8.90237 4.31658 8.90237 4.70711 9.29289L8 12.5858L15.2929 5.29289C15.6834 4.90237 16.3166 4.90237 16.7071 5.29289Z" fill="#FF825C"></path>
                                    </svg>
                                    <span class="tracking-tight">Access to Consulty Team</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>