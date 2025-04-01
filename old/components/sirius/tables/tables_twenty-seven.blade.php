<section class="py-6" x-data="{ tab: '', pricing: '' }" x-init="tab = $refs.tab1.textContent, pricing = $refs.pricing1.textContent">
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
                                        <div class="mr-6">
                                            <input class="custom-checkbox-1 opacity-0 absolute z-10 h-4 w-4" id="checkbox-1" type="checkbox">
                                            <div class="bg-white text-white border border-gray-200 w-4 h-4 flex justify-center items-center rounded-md">
                                                <svg class="hidden" xmlns="http://www.w3.org/2000/svg" width="10" height="10" viewBox="0 0 12 12" fill="none">
                                                    <path d="M10.125 3.37523L4.875 8.625L2.25 6.00023" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </svg>
                                            </div>
                                        </div>
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">ID</p>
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
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">User</p>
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
                                        <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Type</p>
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
                                    <p class="text-gray-500 font-bold text-xs mr-2 uppercase">Actions</p>
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">#1000</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Monthly subscription</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Paid</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <g clip-path="url(#clip0_1627_1945)">
                                                  <path d="M4.5 10.1249H2.25C2.15054 10.1249 2.05516 10.0854 1.98484 10.0151C1.91451 9.94478 1.875 9.8494 1.875 9.74994V7.65527C1.875 7.60603 1.8847 7.55726 1.90355 7.51177C1.92239 7.46627 1.95001 7.42493 1.98484 7.39011L7.60984 1.76511C7.68016 1.69478 7.77554 1.65527 7.875 1.65527C7.97446 1.65527 8.06984 1.69478 8.14017 1.76511L10.2348 3.85978C10.3052 3.9301 10.3447 4.02549 10.3447 4.12494C10.3447 4.2244 10.3052 4.31978 10.2348 4.39011L4.5 10.1249Z" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M5.375 4L8 6.625" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M10.1251 10.1251H4.50007L1.89893 7.52393" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                                <defs>
                                                  <clipPath id="clip0_1627_1945">
                                                    <rect width="12" height="12" fill="white"></rect>
                                                  </clipPath>
                                                </defs>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M10.125 3.37524L4.875 8.62501L2.25 6.00024" stroke="#4CA899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M11 4L1 4.00001" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 1H8" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M9 5V10.7C9 10.7796 8.96488 10.8559 8.90237 10.9121C8.83986 10.9684 8.75507 11 8.66667 11H3.33333C3.24493 11 3.16014 10.9684 3.09763 10.9121C3.03512 10.8559 3 10.7796 3 10.7V5" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">#1000</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Monthly subscription</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Paid</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <g clip-path="url(#clip0_1627_1945)">
                                                  <path d="M4.5 10.1249H2.25C2.15054 10.1249 2.05516 10.0854 1.98484 10.0151C1.91451 9.94478 1.875 9.8494 1.875 9.74994V7.65527C1.875 7.60603 1.8847 7.55726 1.90355 7.51177C1.92239 7.46627 1.95001 7.42493 1.98484 7.39011L7.60984 1.76511C7.68016 1.69478 7.77554 1.65527 7.875 1.65527C7.97446 1.65527 8.06984 1.69478 8.14017 1.76511L10.2348 3.85978C10.3052 3.9301 10.3447 4.02549 10.3447 4.12494C10.3447 4.2244 10.3052 4.31978 10.2348 4.39011L4.5 10.1249Z" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M5.375 4L8 6.625" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M10.1251 10.1251H4.50007L1.89893 7.52393" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                                <defs>
                                                  <clipPath id="clip0_1627_1945">
                                                    <rect width="12" height="12" fill="white"></rect>
                                                  </clipPath>
                                                </defs>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M10.125 3.37524L4.875 8.62501L2.25 6.00024" stroke="#4CA899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M11 4L1 4.00001" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 1H8" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M9 5V10.7C9 10.7796 8.96488 10.8559 8.90237 10.9121C8.83986 10.9684 8.75507 11 8.66667 11H3.33333C3.24493 11 3.16014 10.9684 3.09763 10.9121C3.03512 10.8559 3 10.7796 3 10.7V5" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">#1000</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex items-center">
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <p class="text-blue-900 text-sm font-medium">Monthly subscription</p>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Paid</span>
                                </th>
                                <th class="px-8 py-6 border-b border-gray-200">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <g clip-path="url(#clip0_1627_1945)">
                                                  <path d="M4.5 10.1249H2.25C2.15054 10.1249 2.05516 10.0854 1.98484 10.0151C1.91451 9.94478 1.875 9.8494 1.875 9.74994V7.65527C1.875 7.60603 1.8847 7.55726 1.90355 7.51177C1.92239 7.46627 1.95001 7.42493 1.98484 7.39011L7.60984 1.76511C7.68016 1.69478 7.77554 1.65527 7.875 1.65527C7.97446 1.65527 8.06984 1.69478 8.14017 1.76511L10.2348 3.85978C10.3052 3.9301 10.3447 4.02549 10.3447 4.12494C10.3447 4.2244 10.3052 4.31978 10.2348 4.39011L4.5 10.1249Z" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M5.375 4L8 6.625" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M10.1251 10.1251H4.50007L1.89893 7.52393" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                                <defs>
                                                  <clipPath id="clip0_1627_1945">
                                                    <rect width="12" height="12" fill="white"></rect>
                                                  </clipPath>
                                                </defs>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M10.125 3.37524L4.875 8.62501L2.25 6.00024" stroke="#4CA899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M11 4L1 4.00001" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 1H8" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M9 5V10.7C9 10.7796 8.96488 10.8559 8.90237 10.9121C8.83986 10.9684 8.75507 11 8.66667 11H3.33333C3.24493 11 3.16014 10.9684 3.09763 10.9121C3.03512 10.8559 3 10.7796 3 10.7V5" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </th>
                            </tr>
                            <tr class="whitespace-nowrap text-left">
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">#1000</p>
                                </th>
                                <th class="px-8 py-6">
                                    <div class="flex items-center">
                                        <span class="inline-flex flex-shrink-0 items-center justify-center mr-4 font-normal rounded-2xl bg-blue-50 text-blue-500 w-12 h-12">Aa</span>
                                        <div>
                                            <p class="text-blue-900 text-sm font-medium mb-1">Ashton Cox</p>
                                            <p class="text-gray-500 text-xs font-normal">ashton.cox@gmail.com</p>
                                        </div>
                                    </div>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">23 May, 2021</p>
                                </th>
                                <th class="px-8 py-6">
                                    <p class="text-blue-900 text-sm font-medium">Monthly subscription</p>
                                </th>
                                <th class="px-8 py-6">
                                    <span class="px-3 py-1 rounded-md bg-green-50 text-green-500 text-xs font-bold uppercase">Paid</span>
                                </th>
                                <th class="px-8 py-6">
                                    <div class="flex justify-end gap-2">
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <g clip-path="url(#clip0_1627_1945)">
                                                  <path d="M4.5 10.1249H2.25C2.15054 10.1249 2.05516 10.0854 1.98484 10.0151C1.91451 9.94478 1.875 9.8494 1.875 9.74994V7.65527C1.875 7.60603 1.8847 7.55726 1.90355 7.51177C1.92239 7.46627 1.95001 7.42493 1.98484 7.39011L7.60984 1.76511C7.68016 1.69478 7.77554 1.65527 7.875 1.65527C7.97446 1.65527 8.06984 1.69478 8.14017 1.76511L10.2348 3.85978C10.3052 3.9301 10.3447 4.02549 10.3447 4.12494C10.3447 4.2244 10.3052 4.31978 10.2348 4.39011L4.5 10.1249Z" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M5.375 4L8 6.625" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                  <path d="M10.1251 10.1251H4.50007L1.89893 7.52393" stroke="#7A899B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                </g>
                                                <defs>
                                                  <clipPath id="clip0_1627_1945">
                                                    <rect width="12" height="12" fill="white"></rect>
                                                  </clipPath>
                                                </defs>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M10.125 3.37524L4.875 8.62501L2.25 6.00024" stroke="#4CA899" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                            </svg>
                                        </a>
                                        <a href="#" class="w-10 h-10 flex-shrink-0 rounded-2xl border border-gray-200 inline-flex items-center justify-center bg-white hover:bg-gray-50 transition duration-200 focus:ring focus:ring-gray-200">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                                                <path d="M11 4L1 4.00001" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M4 1H8" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                <path d="M9 5V10.7C9 10.7796 8.96488 10.8559 8.90237 10.9121C8.83986 10.9684 8.75507 11 8.66667 11H3.33333C3.24493 11 3.16014 10.9684 3.09763 10.9121C3.03512 10.8559 3 10.7796 3 10.7V5" stroke="#E7430F" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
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