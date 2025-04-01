<section class="py-6" x-data="{ pricing: '' }" x-init="pricing = $refs.pricing1.textContent">
    <div class="container mx-auto px-4">
        <div class="border border-gray-200 rounded-2xl mb-8">
            <div class="pt-8 px-8 mb-8">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h6 class="text-blue-900 font-semibold mb-1">Recent transactions</h6>
                        <p class="text-gray-500 text-sm">Lorem ipsum dolor sit amet consectutar</p>
                    </div>
                    <a href="#" class="inline-flex items-center justify-center px-6 py-3 h-full rounded-2xl text-white text-sm font-medium shadow-sm bg-blue-500 hover:bg-blue-600 focus:ring focus:ring-blue-300 transition duration-200">
                        <span class="mr-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                                <path d="M14 6L13.9995 2.00053L10 2" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M8.99817 7.00171L13.4982 2.50171" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                <path d="M12 9V13.4444C12 13.5918 11.9415 13.7331 11.8373 13.8373C11.7331 13.9415 11.5918 14 11.4444 14H2.55556C2.40821 14 2.26691 13.9415 2.16272 13.8373C2.05853 13.7331 2 13.5918 2 13.4444V4.55556C2 4.40821 2.05853 4.26691 2.16272 4.16272C2.26691 4.05853 2.40821 4 2.55556 4H7" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <span>Export</span>
                    </a>
                </div>
            </div>
            <div class="px-4">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th class="bg-gray-50 py-4 px-8 rounded-tl-2xl rounded-bl-2xl text-left">
                                    <div class="flex items-center">
                                        <div class="mr-6">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Person</p>
                                        <button>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M6 4.5V1" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M8 3L6 1L4 3" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6 7.5V10.75" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 9L6 11L8 9" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="bg-gray-50 py-4 px-8 text-left">
                                    <div class="flex items-center">
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Company</p>
                                        <button>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M6 4.5V1" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M8 3L6 1L4 3" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6 7.5V10.75" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 9L6 11L8 9" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="bg-gray-50 py-4 px-8 text-left">
                                    <div class="flex items-center">
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Team</p>
                                        <button>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M6 4.5V1" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M8 3L6 1L4 3" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6 7.5V10.75" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 9L6 11L8 9" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                                <th class="bg-gray-50 py-4 px-8 rounded-tr-2xl rounded-br-2xl text-left">
                                    <div class="flex items-center">
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Tags</p>
                                        <button>
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M6 4.5V1" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M8 3L6 1L4 3" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M6 7.5V10.75" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 9L6 11L8 9" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
                                                <path d="M13.5 11.5C14.3284 11.5 15 10.8284 15 10C15 9.17157 14.3284 8.5 13.5 8.5C12.6716 8.5 12 9.17157 12 10C12 10.8284 12.6716 11.5 13.5 11.5Z" fill="#7A899B"></path>
                                                <path d="M6.5 11.5C7.32843 11.5 8 10.8284 8 10C8 9.17157 7.32843 8.5 6.5 8.5C5.67157 8.5 5 9.17157 5 10C5 10.8284 5.67157 11.5 6.5 11.5Z" fill="#7A899B"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">Facebook</p>
                                </th>
                                <th class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Growth</span>
                                </th>
                                <th class="px-8 py-6">
                                    <div class="flex justify-between">
                                        <div class="flex gap-2 mr-8">
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Marketing</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Design</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">Development</span>
                                            <span class="inline-block px-3 py-1 rounded-md border border-gray-200 text-blue-900 text-xs font-bold uppercase">+3</span>
                                        </div>
                                        <a href="#" class="inline-block">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 20 20" fill="none">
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
        </div>
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <p class="text-gray-500 text-sm font-medium">Show</p>
                <select class="px-6 py-2 rounded-2xl border border-gray-200">
                    <option selected="">10</option>
                    <option value="1">25</option>
                    <option value="2">50</option>
                    <option value="3">100</option>
                </select>
                <p class="text-gray-500 text-sm font-medium">of 1200</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M10.125 6H1.875" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M5.25 2.625L1.875 6L5.25 9.375" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
                <a x-ref="pricing1" x-on:click.prevent="pricing = $refs.pricing1.textContent" href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border inline-flex items-center justify-center text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200" :class="{'bg-blue-50 text-blue-500 border-transparent': pricing == $refs.pricing1.textContent, 'border-gray-200 bg-white hover:bg-gray-50 text-blue-900': pricing != $refs.pricing1.textContent}">1</a>
                <a href="#" class="w-10 h-10 flex-shrink-0 inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M8.5 7.5C9.32843 7.5 10 6.82843 10 6C10 5.17157 9.32843 4.5 8.5 4.5C7.67157 4.5 7 5.17157 7 6C7 6.82843 7.67157 7.5 8.5 7.5Z" fill="#7A899B"></path>
                        <path d="M4.9375 6C4.9375 6.79391 4.29391 7.4375 3.5 7.4375C2.70609 7.4375 2.0625 6.79391 2.0625 6C2.0625 5.20609 2.70609 4.5625 3.5 4.5625C4.29391 4.5625 4.9375 5.20609 4.9375 6Z" fill="#7A899B" stroke="#7A899B" stroke-width="0.125"></path>
                    </svg>
                </a>
                <a x-ref="pricing2" x-on:click.prevent="pricing = $refs.pricing2.textContent" href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border inline-flex items-center justify-center text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200" :class="{'bg-blue-50 text-blue-500 border-transparent': pricing == $refs.pricing2.textContent, 'border-gray-200 bg-white hover:bg-gray-50 text-blue-900': pricing != $refs.pricing2.textContent}">12</a>
                <a x-ref="pricing3" x-on:click.prevent="pricing = $refs.pricing3.textContent" href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border inline-flex items-center justify-center text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200" :class="{'bg-blue-50 text-blue-500 border-transparent': pricing == $refs.pricing3.textContent, 'border-gray-200 bg-white hover:bg-gray-50 text-blue-900': pricing != $refs.pricing3.textContent}">13</a>
                <a x-ref="pricing4" x-on:click.prevent="pricing = $refs.pricing4.textContent" href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border inline-flex items-center justify-center text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200" :class="{'bg-blue-50 text-blue-500 border-transparent': pricing == $refs.pricing4.textContent, 'border-gray-200 bg-white hover:bg-gray-50 text-blue-900': pricing != $refs.pricing4.textContent}">14</a>
                <a href="#" class="w-10 h-10 flex-shrink-0 inline-flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M8.5 7.5C9.32843 7.5 10 6.82843 10 6C10 5.17157 9.32843 4.5 8.5 4.5C7.67157 4.5 7 5.17157 7 6C7 6.82843 7.67157 7.5 8.5 7.5Z" fill="#7A899B"></path>
                        <path d="M4.9375 6C4.9375 6.79391 4.29391 7.4375 3.5 7.4375C2.70609 7.4375 2.0625 6.79391 2.0625 6C2.0625 5.20609 2.70609 4.5625 3.5 4.5625C4.29391 4.5625 4.9375 5.20609 4.9375 6Z" fill="#7A899B" stroke="#7A899B" stroke-width="0.125"></path>
                    </svg>
                </a>
                <a x-ref="pricing5" x-on:click.prevent="pricing = $refs.pricing5.textContent" href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border inline-flex items-center justify-center text-sm font-medium transition duration-200 focus:ring focus:ring-gray-200" :class="{'bg-blue-50 text-blue-500 border-transparent': pricing == $refs.pricing5.textContent, 'border-gray-200 bg-white hover:bg-gray-50 text-blue-900': pricing != $refs.pricing5.textContent}">31</a>
                <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                    <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                        <path d="M1.875 6H10.125" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M6.75 2.625L10.125 6L6.75 9.375" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </a>
            </div>
        </div>
    </div>
</section>