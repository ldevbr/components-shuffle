<div x-show="modal" x-data="{ 
    modal: true,
    search: '',
    filtersMembers(input){ 
      return input.toLowerCase().startsWith(this.search.toLowerCase())
    } 
  }" class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto">
  <div class="relative max-w-xl w-full mx-auto p-6 bg-gray-500 rounded-xl">
    <button x-on:click="modal = false" class="absolute top-0 right-0 m-8 inline-block text-gray-400 hover:text-gray-300">
      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M8.41 6.99994L12.71 2.70994C12.8983 2.52164 13.0041 2.26624 13.0041 1.99994C13.0041 1.73364 12.8983 1.47825 12.71 1.28994C12.5217 1.10164 12.2663 0.99585 12 0.99585C11.7337 0.99585 11.4783 1.10164 11.29 1.28994L7 5.58994L2.71 1.28994C2.5217 1.10164 2.2663 0.99585 2 0.99585C1.7337 0.99585 1.4783 1.10164 1.29 1.28994C1.1017 1.47825 0.995908 1.73364 0.995908 1.99994C0.995908 2.26624 1.1017 2.52164 1.29 2.70994L5.59 6.99994L1.29 11.2899C1.19627 11.3829 1.12188 11.4935 1.07111 11.6154C1.02034 11.7372 0.994202 11.8679 0.994202 11.9999C0.994202 12.132 1.02034 12.2627 1.07111 12.3845C1.12188 12.5064 1.19627 12.617 1.29 12.7099C1.38296 12.8037 1.49356 12.8781 1.61542 12.9288C1.73728 12.9796 1.86799 13.0057 2 13.0057C2.13201 13.0057 2.26272 12.9796 2.38458 12.9288C2.50644 12.8781 2.61704 12.8037 2.71 12.7099L7 8.40994L11.29 12.7099C11.383 12.8037 11.4936 12.8781 11.6154 12.9288C11.7373 12.9796 11.868 13.0057 12 13.0057C12.132 13.0057 12.2627 12.9796 12.3846 12.9288C12.5064 12.8781 12.617 12.8037 12.71 12.7099C12.8037 12.617 12.8781 12.5064 12.9289 12.3845C12.9797 12.2627 13.0058 12.132 13.0058 11.9999C13.0058 11.8679 12.9797 11.7372 12.9289 11.6154C12.8781 11.4935 12.8037 11.3829 12.71 11.2899L8.41 6.99994Z" fill="currentColor"></path>
      </svg>
    </button>
    <h4 class="text-xl text-gray-100 font-semibold mb-6">Add members</h4>
    <div class="flex px-4 h-14 mb-6 items-center border border-gray-400 rounded-lg">
      <span class="flex-shrink-0">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M13.4733 12.5267L10.9999 10.0734C11.96 8.87633 12.4249 7.35692 12.2991 5.82759C12.1733 4.29826 11.4664 2.87525 10.3236 1.85115C9.18085 0.827062 7.68914 0.279732 6.15522 0.321705C4.62129 0.363679 3.16175 0.991766 2.0767 2.07682C0.991644 3.16187 0.363557 4.62142 0.321583 6.15534C0.27961 7.68926 0.82694 9.18097 1.85103 10.3237C2.87512 11.4665 4.29814 12.1735 5.82747 12.2993C7.3568 12.4251 8.87621 11.9601 10.0733 11.0001L12.5266 13.4534C12.5886 13.5159 12.6623 13.5655 12.7436 13.5993C12.8248 13.6332 12.9119 13.6506 12.9999 13.6506C13.0879 13.6506 13.1751 13.6332 13.2563 13.5993C13.3376 13.5655 13.4113 13.5159 13.4733 13.4534C13.5934 13.3291 13.6606 13.163 13.6606 12.9901C13.6606 12.8172 13.5934 12.651 13.4733 12.5267ZM6.33327 11.0001C5.41029 11.0001 4.50804 10.7264 3.74061 10.2136C2.97318 9.7008 2.37504 8.97197 2.02183 8.11925C1.66862 7.26653 1.57621 6.32821 1.75627 5.42297C1.93634 4.51773 2.38079 3.6862 3.03344 3.03356C3.68608 2.38091 4.5176 1.93646 5.42285 1.75639C6.32809 1.57633 7.2664 1.66874 8.11913 2.02195C8.97185 2.37516 9.70068 2.9733 10.2135 3.74073C10.7262 4.50816 10.9999 5.41041 10.9999 6.33339C10.9999 7.57107 10.5083 8.75805 9.6331 9.63322C8.75793 10.5084 7.57095 11.0001 6.33327 11.0001Z" fill="#3D485B"></path>
        </svg>
      </span>
      <input x-model="search" class="flex-1 pl-2 py-2 text-sm font-medium text-gray-400 placeholder-gray-400 bg-transparent outline-none" id="modalInput4-1" type="search" placeholder="Search user...">
    </div>
    <div x-show="filtersMembers('John Doe')" class="pb-6 mb-6 border-b border-gray-600">
      <div class="flex flex-wrap -mb-4 items-center justify-between">
        <div class="px-4 mb-4">
          <a class="flex items-center" href="#">
            <img class="w-10 sm:w-14 h-10 sm:h-14 mr-4 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h4 class="font-semibold leading-6 text-gray-100">John Doe</h4>
              <div class="flex items-center">
                <span class="inline-block w-1.5 h-1.5 mr-1 bg-green-500 rounded-full"></span>
                <span class="text-xs font-semibold text-gray-300">Online</span>
              </div>
            </div>
          </a>
        </div>
        <div class="px-4 mb-4"><a class="inline-flex items-center justify-center h-12 py-2 px-4 sm:px-8 text-sm text-white leading-5 font-semibold bg-gray-600 hover:bg-gray-700 rounded-xl transition duration-200" href="#">Follow</a></div>
      </div>
    </div>
    <div x-show="filtersMembers('Mike Lee')" class="pb-6 mb-6 border-b border-gray-600">
      <div class="flex flex-wrap -mb-4 items-center justify-between">
        <div class="px-4 mb-4">
          <a class="flex items-center" href="#">
            <img class="w-10 sm:w-14 h-10 sm:h-14 mr-4 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h4 class="font-semibold leading-6 text-gray-100">Mike Lee</h4>
              <div class="flex items-center">
                <span class="inline-block w-1.5 h-1.5 mr-1 bg-green-500 rounded-full"></span>
                <span class="text-xs font-semibold text-gray-300">Online</span>
              </div>
            </div>
          </a>
        </div>
        <div class="px-4 mb-4"><a class="inline-flex items-center justify-center h-12 py-2 px-4 sm:px-8 text-sm text-white leading-5 font-semibold bg-gray-600 hover:bg-gray-700 rounded-xl transition duration-200" href="#">Follow</a></div>
      </div>
    </div>
    <div x-show="filtersMembers('Kevin Berg')" class="pb-6 mb-6 border-b border-gray-600">
      <div class="flex flex-wrap -mb-4 items-center justify-between">
        <div class="px-4 mb-4">
          <a class="flex items-center" href="#">
            <img class="w-10 sm:w-14 h-10 sm:h-14 mr-4 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h4 class="font-semibold leading-6 text-gray-100">Kevin Berg</h4>
              <div class="flex items-center">
                <span class="inline-block w-1.5 h-1.5 mr-1 bg-green-500 rounded-full"></span>
                <span class="text-xs font-semibold text-gray-300">Online</span>
              </div>
            </div>
          </a>
        </div>
        <div class="px-4 mb-4"><a class="inline-flex items-center justify-center h-12 py-2 px-4 sm:px-8 text-sm text-white leading-5 font-semibold bg-gray-600 hover:bg-gray-700 rounded-xl transition duration-200" href="#">Follow</a></div>
      </div>
    </div>
    <div x-show="filtersMembers('Austin Lawrence')">
      <div class="flex flex-wrap -mb-4 items-center justify-between">
        <div class="px-4 mb-4">
          <a class="flex items-center" href="#">
            <img class="w-10 sm:w-14 h-10 sm:h-14 mr-4 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
            <div>
              <h4 class="font-semibold leading-6 text-gray-100">Austin Lawrence</h4>
              <div class="flex items-center">
                <span class="inline-block w-1.5 h-1.5 mr-1 bg-green-500 rounded-full"></span>
                <span class="text-xs font-semibold text-gray-300">Online</span>
              </div>
            </div>
          </a>
        </div>
        <div class="px-4 mb-4"><a class="inline-flex items-center justify-center h-12 py-2 px-4 sm:px-8 text-sm text-white leading-5 font-semibold bg-gray-600 hover:bg-gray-700 rounded-xl transition duration-200" href="#">Follow</a></div>
      </div>
    </div>
  </div>
</div>