<section x-data="{ inc: 10, show: 10, min: 10, max: 20 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="pt-6 pb-8 bg-gray-500 rounded-xl">
      <div class="px-6">
        <div class="sm:flex mb-6 items-center justify-between">
          <div class="relative w-full h-14 max-w-xs py-4 px-3 mb-5 sm:mb-0 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
            <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-semibold text-gray-100 px-1 bg-gray-500">Search</span>
            <div class="flex items-center">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13.4733 12.5267L10.9999 10.0734C11.96 8.87633 12.4249 7.35692 12.2991 5.82759C12.1733 4.29826 11.4664 2.87525 10.3236 1.85115C9.18085 0.827062 7.68914 0.279732 6.15522 0.321705C4.62129 0.363679 3.16175 0.991766 2.0767 2.07682C0.991644 3.16187 0.363557 4.62142 0.321583 6.15534C0.27961 7.68926 0.82694 9.18097 1.85103 10.3237C2.87512 11.4665 4.29814 12.1735 5.82747 12.2993C7.3568 12.4251 8.87621 11.9601 10.0733 11.0001L12.5266 13.4534C12.5886 13.5159 12.6623 13.5655 12.7436 13.5993C12.8248 13.6332 12.9119 13.6506 12.9999 13.6506C13.0879 13.6506 13.1751 13.6332 13.2563 13.5993C13.3376 13.5655 13.4113 13.5159 13.4733 13.4534C13.5934 13.3291 13.6606 13.163 13.6606 12.9901C13.6606 12.8172 13.5934 12.651 13.4733 12.5267ZM6.33327 11.0001C5.41029 11.0001 4.50804 10.7264 3.74061 10.2136C2.97318 9.7008 2.37504 8.97197 2.02183 8.11925C1.66862 7.26653 1.57621 6.32821 1.75627 5.42297C1.93634 4.51773 2.38079 3.6862 3.03344 3.03356C3.68608 2.38091 4.5176 1.93646 5.42285 1.75639C6.32809 1.57633 7.2664 1.66874 8.11913 2.02195C8.97185 2.37516 9.70068 2.9733 10.2135 3.74073C10.7262 4.50816 10.9999 5.41041 10.9999 6.33339C10.9999 7.57107 10.5083 8.75805 9.6331 9.63322C8.75793 10.5084 7.57095 11.0001 6.33327 11.0001Z" fill="#3D485B"></path>
              </svg>
              <input class="block w-full ml-2 outline-none bg-transparent text-sm text-gray-100 font-medium" id="messagesInput1-1" placeholder="Search products..." type="search">
            </div>
          </div>
          <button class="inline-flex h-14 py-1 px-4 items-center bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11.6668 0.333374H2.3335C1.80306 0.333374 1.29436 0.544088 0.919283 0.91916C0.54421 1.29423 0.333496 1.80294 0.333496 2.33337V3.11337C0.333401 3.38867 0.39014 3.66102 0.500163 3.91337V3.95337C0.594349 4.16735 0.727758 4.36181 0.893496 4.52671L5.00016 8.60671V13C4.99994 13.1133 5.02859 13.2248 5.08341 13.324C5.13823 13.4231 5.21742 13.5067 5.3135 13.5667C5.41959 13.6325 5.54201 13.6671 5.66683 13.6667C5.77119 13.6661 5.87395 13.641 5.96683 13.5934L8.6335 12.26C8.74344 12.2046 8.83589 12.1199 8.90061 12.0152C8.96533 11.9104 8.99979 11.7898 9.00016 11.6667V8.60671L13.0802 4.52671C13.2459 4.36181 13.3793 4.16735 13.4735 3.95337V3.91337C13.5927 3.66299 13.6585 3.39056 13.6668 3.11337V2.33337C13.6668 1.80294 13.4561 1.29423 13.081 0.91916C12.706 0.544088 12.1973 0.333374 11.6668 0.333374ZM7.86016 7.86004C7.79837 7.92233 7.74949 7.99621 7.71632 8.07744C7.68314 8.15866 7.66632 8.24564 7.66683 8.33337V11.2534L6.3335 11.92V8.33337C6.334 8.24564 6.31719 8.15866 6.28401 8.07744C6.25083 7.99621 6.20195 7.92233 6.14016 7.86004L2.60683 4.33337H11.3935L7.86016 7.86004ZM12.3335 3.00004H1.66683V2.33337C1.66683 2.15656 1.73707 1.98699 1.86209 1.86197C1.98712 1.73695 2.15669 1.66671 2.3335 1.66671H11.6668C11.8436 1.66671 12.0132 1.73695 12.1382 1.86197C12.2633 1.98699 12.3335 2.15656 12.3335 2.33337V3.00004Z" fill="#3D485B"></path>
            </svg>
            <span class="ml-1 text-sm text-gray-200 font-semibold">Filters</span>
          </button>
        </div>
        <div class="w-full pb-6 overflow-x-auto">
          <table class="w-full min-w-max">
            <thead>
              <tr class="text-left">
                <th class="p-0">
                  <div class="flex h-11 items-center py-3 px-6 rounded-l-xl bg-gray-600">
                    <input type="checkbox" value="" id="">
                    <span class="ml-3 text-xs text-gray-300 font-semibold">PRODUCT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="flex items-center h-11 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">CREATE AT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="flex items-center h-11 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">STATUS</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="flex items-center h-11 px-6 rounded-r-xl bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">PRICE</span>
                  </div>
                </th>
              </tr>
            </thead>
            <tbody>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-red-500 bg-red-900 rounded-full">OUT OF STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-green-500 bg-green-800 rounded-full">IN STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-red-500 bg-red-900 rounded-full">OUT OF STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-green-500 bg-green-800 rounded-full">IN STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-red-500 bg-red-900 rounded-full">OUT OF STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
               <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Kappa training shoes</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-green-500 bg-green-800 rounded-full">IN STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <input type="checkbox" value="" id="">
                      <img class="w-8 h-8 ml-4 mr-3 rounded-md object-cover" src="trizzle-assets/images/shoe-white-table.png" alt="">
                      <span class="text-sm font-medium text-gray-100">Shoe training</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">25 July 2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <span class="inline-block py-1 px-2 text-xs leading-5 font-medium text-yellow-500 bg-yellow-900 rounded-full">LOW STOCK</span>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm text-gray-100 font-medium">$35.50</span>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="flex flex-wrap items-center px-6 pt-8 border-t border-gray-400">
        <div class="w-full sm:w-auto mb-4 sm:mb-0 mr-auto">
          <div x-data="{ toggle: false }" class="flex items-center gap-2">
            <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
              <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
              <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
            </button>
            <span class="text-sm text-gray-200 font-medium">Dense</span>
          </div>
        </div>
        <div class="w-full sm:w-auto mb-6 sm:mb-0 sm:mr-6">
          <div class="flex items-center justify-end ml-auto">
            <div class="sm:mr-8">
              <span class="text-sm text-gray-400 font-medium">Rows per page</span>
              <select class="text-sm text-gray-200 font-medium bg-transparent outline-none" name="" id="">
                <option value="">1</option>
                <option value="">2</option>
                <option value="">3</option>
              </select>
            </div>
            <span x-text="" class="hidden sm:inline text-sm text-gray-400 font-medium">1-10 of 20</span>
          </div>
        </div>
        <div class="w-full sm:w-auto mb-6 sm:mb-0">
          <div class="flex items-center justify-end">
            <a x-on:click.prevent="inc > min ? inc -= show : min" class="inline-flex items-center justify-center h-8 w-12 p-1 mr-3 text-xs text-gray-400 font-semibold bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">
              <svg width="6" height="8" viewBox="0 0 6 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.52655 3.99988L4.88655 1.63988C5.01072 1.51498 5.08041 1.34601 5.08041 1.16988C5.08041 0.993761 5.01072 0.824793 4.88655 0.699884C4.82457 0.637399 4.75084 0.587802 4.6696 0.553957C4.58836 0.520111 4.50122 0.502686 4.41321 0.502686C4.32521 0.502686 4.23807 0.520111 4.15683 0.553957C4.07559 0.587802 4.00186 0.637399 3.93988 0.699884L1.11321 3.52655C1.05073 3.58853 1.00113 3.66226 0.967287 3.7435C0.933441 3.82474 0.916016 3.91188 0.916016 3.99988C0.916016 4.08789 0.933441 4.17503 0.967287 4.25627C1.00113 4.33751 1.05073 4.41124 1.11321 4.47322L3.93988 7.33322C4.00217 7.39501 4.07605 7.44389 4.15728 7.47707C4.2385 7.51024 4.32548 7.52706 4.41321 7.52655C4.50095 7.52706 4.58793 7.51024 4.66915 7.47707C4.75038 7.44389 4.82425 7.39501 4.88655 7.33322C5.01072 7.20831 5.08041 7.03934 5.08041 6.86322C5.08041 6.68709 5.01072 6.51813 4.88655 6.39322L2.52655 3.99988Z" fill="#919EB0"></path>
              </svg>
            </a>
            <a x-on:click.prevent="inc < max ? inc += show : max" class="inline-flex items-center justify-center h-8 w-12 p-1 text-xs text-blue-50 font-semibold bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">
              <svg width="6" height="10" viewBox="0 0 6 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.36015 4.52661L1.58682 0.759943C1.52484 0.697457 1.45111 0.647861 1.36987 0.614016C1.28863 0.58017 1.20149 0.562744 1.11348 0.562744C1.02548 0.562744 0.938339 0.58017 0.8571 0.614016C0.77586 0.647861 0.702126 0.697457 0.640151 0.759943C0.515983 0.884851 0.446289 1.05382 0.446289 1.22994C0.446289 1.40607 0.515983 1.57503 0.640151 1.69994L3.94015 5.03328L0.640151 8.33328C0.515983 8.45818 0.446289 8.62715 0.446289 8.80328C0.446289 8.9794 0.515983 9.14837 0.640151 9.27328C0.701894 9.33627 0.775524 9.38638 0.856774 9.42071C0.938024 9.45504 1.02528 9.47291 1.11348 9.47328C1.20169 9.47291 1.28894 9.45504 1.37019 9.42071C1.45144 9.38638 1.52507 9.33627 1.58682 9.27328L5.36015 5.50661C5.42782 5.44418 5.48183 5.36841 5.51876 5.28408C5.5557 5.19975 5.57477 5.10868 5.57477 5.01661C5.57477 4.92454 5.5557 4.83347 5.51876 4.74914C5.48183 4.66481 5.42782 4.58904 5.36015 4.52661Z" fill="#F4F6FF"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>