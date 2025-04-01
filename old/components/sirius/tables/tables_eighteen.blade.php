<section class="py-6" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
    <div class="container mx-auto px-4">
        <div class="border border-gray-200 rounded-2xl">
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
            <div class="border-b border-gray-200 px-8 mb-4 flex">
                <a x-on:click.prevent="tab = $refs.tab1.textContent" x-ref="tab1" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab == $refs.tab1.textContent, 'border-transparent text-gray-500': tab != $refs.tab1.textContent}">Invoices</a>
                <a x-on:click.prevent="tab = $refs.tab2.textContent" x-ref="tab2" href="#" class="p-4 text-sm font-semibold border-b-2" :class="{'border-blue-500 text-blue-900': tab == $refs.tab2.textContent, 'border-transparent text-gray-500': tab != $refs.tab2.textContent}">Activity</a>
            </div>
            <div class="px-4">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                            <tr class="whitespace-nowrap">
                                <th class="bg-gray-50 py-4 px-8 rounded-tl-2xl rounded-bl-2xl text-left">
                                    <div class="flex items-center">
                                        <div class="mr-4">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Invoice ID</p>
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
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Date</p>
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
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Description</p>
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
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Status</p>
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
                                <th class="bg-gray-50 py-4 px-8 rounded-tr-2xl rounded-br-2xl text-right">
                                    <div class="flex items-center">
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Amount</p>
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
                                        <p class="text-blue-900 text-sm font-medium">QW654PXG01</p>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Order CQ-FDS506104555</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Completed</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">$2500.00</p>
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
                                        <p class="text-blue-900 text-sm font-medium">QW654PXG01</p>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Order CQ-FDS506104555</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Completed</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">$2500.00</p>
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
                                        <p class="text-blue-900 text-sm font-medium">QW654PXG01</p>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Order CQ-FDS506104555</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Completed</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">$2500.00</p>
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
                                        <p class="text-blue-900 text-sm font-medium">QW654PXG01</p>
                                    </div>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">Order CQ-FDS506104555</p>
                                </th>
                                <th class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Completed</span>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">$2500.00</p>
                                </th>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</section>