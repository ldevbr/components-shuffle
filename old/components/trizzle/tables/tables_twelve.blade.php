<section x-data="{ inc: 10, show: 10, min: 10, max: 20 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="pt-6 pb-8 bg-gray-500 rounded-xl">
      <div class="px-6">
        <div class="mb-6">
          <h4 class="text-lg text-gray-100 font-semibold mb-6">Mailing</h4>
          <div class="md:flex items-center">
            <div class="relative inline-flex items-center h-14 w-full max-w-xxs py-4 px-3 mb-5 md:mb-0 mr-6 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
              <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-semibold text-gray-100 px-1 bg-gray-500">Search</span>
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M13.4733 12.5267L10.9999 10.0734C11.96 8.87633 12.4249 7.35692 12.2991 5.82759C12.1733 4.29826 11.4664 2.87525 10.3236 1.85115C9.18085 0.827062 7.68914 0.279732 6.15522 0.321705C4.62129 0.363679 3.16175 0.991766 2.0767 2.07682C0.991644 3.16187 0.363557 4.62142 0.321583 6.15534C0.27961 7.68926 0.82694 9.18097 1.85103 10.3237C2.87512 11.4665 4.29814 12.1735 5.82747 12.2993C7.3568 12.4251 8.87621 11.9601 10.0733 11.0001L12.5266 13.4534C12.5886 13.5159 12.6623 13.5655 12.7436 13.5993C12.8248 13.6332 12.9119 13.6506 12.9999 13.6506C13.0879 13.6506 13.1751 13.6332 13.2563 13.5993C13.3376 13.5655 13.4113 13.5159 13.4733 13.4534C13.5934 13.3291 13.6606 13.163 13.6606 12.9901C13.6606 12.8172 13.5934 12.651 13.4733 12.5267ZM6.33327 11.0001C5.41029 11.0001 4.50804 10.7264 3.74061 10.2136C2.97318 9.7008 2.37504 8.97197 2.02183 8.11925C1.66862 7.26653 1.57621 6.32821 1.75627 5.42297C1.93634 4.51773 2.38079 3.6862 3.03344 3.03356C3.68608 2.38091 4.5176 1.93646 5.42285 1.75639C6.32809 1.57633 7.2664 1.66874 8.11913 2.02195C8.97185 2.37516 9.70068 2.9733 10.2135 3.74073C10.7262 4.50816 10.9999 5.41041 10.9999 6.33339C10.9999 7.57107 10.5083 8.75805 9.6331 9.63322C8.75793 10.5084 7.57095 11.0001 6.33327 11.0001Z" fill="#3D485B"></path>
              </svg>
              <input class="block w-full ml-2 outline-none bg-transparent text-sm text-gray-100 font-medium" id="messagesInput1-1" placeholder="Search user..." type="search">
            </div>
            <a class="inline-block px-5 py-4 leading-6 text-white font-semibold bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-100" href="#">Create message</a>
          </div>
        </div>
        <div class="w-full pb-6 overflow-x-auto">
          <table class="w-full min-w-max">
            <thead>
              <tr class="text-left">
                <th class="p-0">
                  <div class="h-12 py-3 px-6 rounded-l-xl bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">NAME</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="h-12 py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">SCHEDULE</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="h-12 py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">MODIFIED</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="h-12 py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">SENT</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="h-12 py-3 px-6 bg-gray-600">
                    <span class="text-xs text-gray-300 font-semibold">SENDING</span>
                  </div>
                </th>
                <th class="p-0">
                  <div class="h-12 py-3 px-6 rounded-r-xl bg-gray-600"></div>
                </th>
              </tr>
            </thead>
            <tbody>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 10 }">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
              <tr :class="{ 'hidden': inc != 20 }" class="hidden">
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <div class="flex h-full items-center">
                      <div class="flex items-center justify-center w-8 h-8 mr-3 bg-gray-400 rounded-full">
                        <svg width="14" height="12" viewBox="0 0 14 12" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M11.6668 0.666504H2.3335C1.80306 0.666504 1.29436 0.877218 0.919283 1.25229C0.54421 1.62736 0.333496 2.13607 0.333496 2.6665V9.33317C0.333496 9.8636 0.54421 10.3723 0.919283 10.7474C1.29436 11.1225 1.80306 11.3332 2.3335 11.3332H11.6668C12.1973 11.3332 12.706 11.1225 13.081 10.7474C13.4561 10.3723 13.6668 9.8636 13.6668 9.33317V2.6665C13.6668 2.13607 13.4561 1.62736 13.081 1.25229C12.706 0.877218 12.1973 0.666504 11.6668 0.666504ZM2.3335 1.99984H11.6668C11.8436 1.99984 12.0132 2.07008 12.1382 2.1951C12.2633 2.32012 12.3335 2.48969 12.3335 2.6665L7.00016 5.91984L1.66683 2.6665C1.66683 2.48969 1.73707 2.32012 1.86209 2.1951C1.98712 2.07008 2.15668 1.99984 2.3335 1.99984ZM12.3335 9.33317C12.3335 9.50998 12.2633 9.67955 12.1382 9.80458C12.0132 9.9296 11.8436 9.99984 11.6668 9.99984H2.3335C2.15668 9.99984 1.98712 9.9296 1.86209 9.80458C1.73707 9.67955 1.66683 9.50998 1.66683 9.33317V4.1865L6.6535 7.23317C6.75484 7.29168 6.8698 7.32249 6.98683 7.32249C7.10385 7.32249 7.21882 7.29168 7.32016 7.23317L12.3335 4.1865V9.33317Z" fill="#C0C8D2"></path>
                        </svg>
                      </div>
                      <span class="text-sm font-medium text-gray-100">Mailing Naming 1</span>
                    </div>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">Every 3rd day of the month</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">06/08/2022</span>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 px-6">
                    <span class="text-sm font-medium text-gray-100">6.5K</span>
                  </div>
                </td>
                <td class="p-0">
                  <div x-data="{ toggle: false }" class="flex items-center h-16 px-6">
                    <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
                      <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                      <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                    </button>
                  </div>
                </td>
                <td class="p-0">
                  <div class="flex items-center h-16 pl-6">
                    <a class="inline-block text-gray-300 hover:text-gray-200" href="#">
                      <svg width="18" height="4" viewBox="0 0 18 4" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M9 0C8.60444 0 8.21776 0.117298 7.88886 0.337061C7.55996 0.556824 7.30362 0.869181 7.15224 1.23463C7.00087 1.60009 6.96126 2.00222 7.03843 2.39018C7.1156 2.77814 7.30608 3.13451 7.58579 3.41421C7.86549 3.69392 8.22186 3.8844 8.60982 3.96157C8.99778 4.03874 9.39992 3.99913 9.76537 3.84776C10.1308 3.69638 10.4432 3.44004 10.6629 3.11114C10.8827 2.78224 11 2.39556 11 2C11 1.46957 10.7893 0.96086 10.4142 0.585787C10.0391 0.210714 9.53043 0 9 0ZM2 0C1.60444 0 1.21776 0.117298 0.88886 0.337061C0.559962 0.556824 0.303617 0.869181 0.152242 1.23463C0.000866562 1.60009 -0.0387401 2.00222 0.0384303 2.39018C0.115601 2.77814 0.306082 3.13451 0.585787 3.41421C0.865492 3.69392 1.22186 3.8844 1.60982 3.96157C1.99778 4.03874 2.39992 3.99913 2.76537 3.84776C3.13082 3.69638 3.44318 3.44004 3.66294 3.11114C3.8827 2.78224 4 2.39556 4 2C4 1.46957 3.78929 0.96086 3.41421 0.585787C3.03914 0.210714 2.53043 0 2 0ZM16 0C15.6044 0 15.2178 0.117298 14.8889 0.337061C14.56 0.556824 14.3036 0.869181 14.1522 1.23463C14.0009 1.60009 13.9613 2.00222 14.0384 2.39018C14.1156 2.77814 14.3061 3.13451 14.5858 3.41421C14.8655 3.69392 15.2219 3.8844 15.6098 3.96157C15.9978 4.03874 16.3999 3.99913 16.7654 3.84776C17.1308 3.69638 17.4432 3.44004 17.6629 3.11114C17.8827 2.78224 18 2.39556 18 2C18 1.46957 17.7893 0.96086 17.4142 0.585787C17.0391 0.210714 16.5304 0 16 0Z" fill="currentColor"></path>
                      </svg>
                    </a>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="flex flex-wrap items-center justify-between px-6 pt-8 border-t border-gray-400">
        <div class="w-full sm:w-auto mb-6 sm:mb-0">
          <div class="flex items-center justify-between">
            <p class="text-sm font-medium text-gray-400">
              <span>Showing</span>
              <span x-text="inc > show ? inc - show : 1" class="px-px text-gray-200">1</span>
              <span>to</span>
              <span x-text="inc" class="px-px text-gray-200">10</span>
              <span x-text="'of ' + max + ' results'">of 20 results</span>
            </p>
          </div>
        </div>
        <div class="w-full sm:w-auto mb-6 sm:mb-0">
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-auto p-1.5"><a x-on:click.prevent="inc > min ? inc -= show : min" class="inline-flex items-center h-9 py-1 px-4 text-xs text-gray-400 font-semibold bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Previous</a></div>
            <div class="w-auto p-1.5"><a x-on:click.prevent="inc < max ? inc += show : max" class="inline-flex items-center h-9 py-1 px-4 text-xs text-blue-50 font-semibold bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Next</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>