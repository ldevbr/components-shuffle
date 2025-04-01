<section class="py-6" x-data="{ tab: 1 }">
    <div class="container mx-auto px-4">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/3 p-4">
                <div class="border border-gray-200 rounded-2xl p-8">
                    <h6 class="text-blue-900 font-semibold mb-2">Social Media Traffic</h6>
                    <p class="text-gray-500 text-sm mb-4">Lorem ipsum dolor sit amet consectutar</p>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/twitch.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">Twitch</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/netflix.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">Netflix</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/twitter.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">Twitter</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/facebook.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">Facebook</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/linkedin.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">LinkedIn</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-between flex-wrap gap-4 py-6 border-b border-gray-200">
                        <div class="flex items-center">
                            <img class="object-cover mr-4" src="sirius-assets/images/brands/shell.svg" alt="">
                            <p class="text-blue-900 text-sm font-medium">Shell</p>
                        </div>
                        <div class="flex items-center">
                            <p class="text-blue-900 text-sm font-medium mr-2">50%</p>
                            <div class="relative bg-blue-50 rounded-2xl h-1 w-16">
                                <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-2/3 p-4">
                <div class="border border-gray-200 rounded-2xl">
                    <div class="pt-8 px-8 mb-8 border-b border-gray-200">
                        <h6 class="text-blue-900 font-semibold mb-2">Agents Stats</h6>
                        <p class="text-gray-500 text-sm mb-4">Lorem ipsum dolor sit amet consectutar</p>
                        <div class="flex flex-wrap gap-2">
                            <a x-on:click.prevent="tab=1" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==1, 'border-transparent text-gray-500': tab!=1}">Active Tab</a>
                            <a x-on:click.prevent="tab=2" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==2, 'border-transparent text-gray-500': tab!=2}">Inactive Tab</a>
                            <a x-on:click.prevent="tab=3" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab==3, 'border-transparent text-gray-500': tab!=3}">Inactive Tab</a>
                        </div>
                    </div>
                    <div class="pb-8 px-4">
                        <div class="overflow-x-auto">
                            <table class="w-full">
                                <thead>
                                    <tr class="whitespace-nowrap">
                                        <th class="bg-gray-50 py-3 px-8 rounded-tl-2xl rounded-bl-2xl text-left">
                                            <div class="inline-flex items-center">
                                                <div class="mr-4">
                                                    <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="remember-me" type="checkbox">
                                                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                            <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <p class="text-gray-500 text-xs font-bold uppercase">Authors</p>
                                            </div>
                                        </th>
                                        <th class="bg-gray-50 py-3 px-8 text-left">
                                            <p class="text-gray-500 text-xs font-bold uppercase">Company</p>
                                        </th>
                                        <th class="bg-gray-50 py-3 px-8 rounded-tr-2xl rounded-br-2xl text-left">
                                            <p class="text-gray-500 text-xs font-bold uppercase">Progress</p>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="whitespace-nowrap text-left">
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <div class="flex items-center gap-4">
                                                <div>
                                                    <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="remember-me" type="checkbox">
                                                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                            <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-sm font-medium">Aa</div>
                                                <div>
                                                    <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                                    <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                                </div>
                                            </div>
                                        </th>
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <p class="text-blue-900 text-sm font-medium mb-1">Facebook</p>
                                            <p class="text-gray-500 text-xs font-normal">Facebook.com</p>
                                        </th>
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <div class="flex items-center justify-between gap-8">
                                                <div class="w-full">
                                                    <p class="mb-2 text-blue-900 text-sm font-medium">50%</p>
                                                    <div class="relative bg-blue-50 rounded-2xl h-1 w-36">
                                                        <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                                                    </div>
                                                </div>
                                                <a href="#" class="inline-block">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                        <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </th>
                                    </tr>
                                    <tr class="whitespace-nowrap text-left">
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <div class="flex items-center gap-4">
                                                <div>
                                                    <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="remember-me" type="checkbox">
                                                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                            <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-sm font-medium">Aa</div>
                                                <div>
                                                    <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                                    <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                                </div>
                                            </div>
                                        </th>
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <p class="text-blue-900 text-sm font-medium mb-1">Facebook</p>
                                            <p class="text-gray-500 text-xs font-normal">Facebook.com</p>
                                        </th>
                                        <th class="px-8 py-6 border-b border-gray-200">
                                            <div class="flex items-center justify-between gap-8">
                                                <div class="w-full">
                                                    <p class="mb-2 text-blue-900 text-sm font-medium">50%</p>
                                                    <div class="relative bg-blue-50 rounded-2xl h-1 w-36">
                                                        <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                                                    </div>
                                                </div>
                                                <a href="#" class="inline-block">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                        <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </th>
                                    </tr>
                                    <tr class="whitespace-nowrap text-left">
                                        <th class="px-8 py-6">
                                            <div class="flex items-center gap-4">
                                                <div>
                                                    <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="remember-me" type="checkbox">
                                                    <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                        <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                            <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                        </svg>
                                                    </div>
                                                </div>
                                                <div class="w-12 h-12 rounded-2xl bg-blue-50 flex items-center justify-center text-blue-500 text-sm font-medium">Aa</div>
                                                <div>
                                                    <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                                    <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                                </div>
                                            </div>
                                        </th>
                                        <th class="px-8 py-6">
                                            <p class="text-blue-900 text-sm font-medium mb-1">Facebook</p>
                                            <p class="text-gray-500 text-xs font-normal">Facebook.com</p>
                                        </th>
                                        <th class="px-8 py-6">
                                            <div class="flex items-center justify-between gap-8">
                                                <div class="w-full">
                                                    <p class="mb-2 text-blue-900 text-sm font-medium">50%</p>
                                                    <div class="relative bg-blue-50 rounded-2xl h-1 w-36">
                                                        <div class="absolute top-0 bottom-0 rounded-2xl bg-blue-500 w-1/2"></div>
                                                    </div>
                                                </div>
                                                <a href="#" class="inline-block">
                                                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                        <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                                    </svg>
                                                </a>
                                            </div>
                                        </th>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="px-8 pb-8">
                        <a href="#" class="w-full py-3 px-4 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 text-blue-900 text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200">
                            <svg class="mr-3" width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M2.5 8.2381H4.34615L6.65385 3L10.3462 13L12.6538 8.2381H14.5" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                            <span>Show all activities</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>