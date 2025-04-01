<section class="bg-gray-50 md:pb-24 lg:pb-80" x-data="{ activeTab: 2 }">
  <div class="relative pt-12 lg:pt-20 pb-28 md:pb-64 bg-white">
    <img class="h-24 lg:hidden ml-auto -mt-10 mb-10" src="zeus-assets/icons/dots/yellow-dot-right.svg" alt="">
    <div class="relative px-4 text-center">
      <div class="md:w-2/12 px-4">
        <img class="hidden lg:block lg:absolute top-0 left-0" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
      </div>
      <div class="relative w-full lg:w-9/12 mx-auto">
        <div class="max-w-4xl mx-auto mb-10 lg:mb-20">
          <h2 class="mb-10 text-4xl font-semibold font-heading">The latest version of this excellent product is waiting to deploy.</h2>
          <p class="max-w-3xl mx-auto mb-6 lg:mb-12 text-xl text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
          <a class="inline-block w-full md:w-auto mb-2 mr-4 py-4 px-14 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded" href="#">Try Demo</a>
        </div>
        <div class="max-w-max mx-auto flex items-center py-1 bg-gray-200 rounded">
          <button class="px-6 md:px-10 lg:px-20 py-3 text-sm bg-white rounded" :class="{'bg-white': activeTab == 1, 'text-gray-500': activeTab != 1}" x-on:click="activeTab = 1">Inactive</button>
          <button class="px-6 md:px-10 lg:px-20 py-3 text-sm text-gray-500 rounded" :class="{'bg-white': activeTab == 2, 'text-gray-500': activeTab != 2}" x-on:click="activeTab = 2">Active</button>
          <button class="px-6 md:px-10 lg:px-20 py-3 text-sm text-gray-500 rounded" :class="{'bg-white': activeTab == 3, 'text-gray-500': activeTab != 3}" x-on:click="activeTab = 3">Inactive</button>
        </div>
      </div>
      <div class="md:w-2/12 px-4">
        <img class="hidden lg:block lg:absolute top-0 right-0 mt-20" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
      </div>
    </div>
    <div class="lg:absolute inset-x-0 mt-12 lg:mt-16 max-w-6xl px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full md:w-1/3 px-4 mb-4 md:mb-0">
          <div class="p-8 bg-white shadow-md rounded-lg">
            <span class="flex items-center justify-center mb-12 w-16 h-16 rounded-full bg-teal-500">
              <svg width="18" height="20" viewBox="0 0 18 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path fill-rule="evenodd" clip-rule="evenodd" d="M11.7379 0.761809H5.08493C3.00493 0.753809 1.29993 2.41181 1.25093 4.49081V15.2038C1.20493 17.3168 2.87993 19.0678 4.99293 19.1148C5.02393 19.1148 5.05393 19.1158 5.08493 19.1148H13.0739C15.1679 19.0298 16.8179 17.2998 16.8029 15.2038V6.03781L11.7379 0.761809Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.4756 0.75V3.659C11.4756 5.079 12.6236 6.23 14.0436 6.234H16.7986" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M11.2887 13.3585H5.88867" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M9.2437 9.60599H5.8877" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <h3 class="mb-6 text-2xl font-semibold font-heading">Spectacular team plan</h3>
            <p class="mb-8 text-gray-500">Fairly assigning daily tasks to your employees</p>
            <a class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500" href="#">
              <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.7 6.7487L0.75 6.7487" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.7002 11.7497L17.6372 6.7487L9.7002 1.7477V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </a>
          </div>
        </div>
        <div class="w-full md:w-1/3 px-4 mb-4 md:mb-0">
          <div class="p-8 bg-white shadow-md rounded-lg">
            <span class="flex items-center justify-center mb-12 w-16 h-16 rounded-full bg-red-500">
              <svg width="21" height="21" viewBox="0 0 21 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.38948 7.984H4.45648C2.42148 7.984 0.771484 9.634 0.771484 11.669L0.771484 16.544C0.771484 18.578 2.42148 20.228 4.45648 20.228H15.5865C17.6215 20.228 19.2715 18.578 19.2715 16.544V11.659C19.2715 9.63 17.6265 7.984 15.5975 7.984L14.6545 7.984" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M10.0215 1.19051V13.2315" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M7.10645 4.1188L10.0214 1.1908L12.9374 4.1188" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <h3 class="mb-6 text-2xl font-semibold font-heading">Sharable showcase</h3>
            <p class="mb-8 text-gray-500">Team members will be up to date on the project</p>
            <a class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-blue-100 hover:bg-blue-200 text-gray-500" href="#">
              <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.7 6.7487L0.75 6.7487" stroke="#45C1FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.7002 11.7497L17.6372 6.7487L9.7002 1.7477V11.7497Z" stroke="#45C1FF" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </a>
          </div>
        </div>
        <div class="w-full md:w-1/3 px-4">
          <div class="p-8 bg-white shadow-md rounded-lg">
            <span class="flex items-center justify-center mb-12 w-16 h-16 rounded-full bg-yellow-400">
              <svg width="22" height="20" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M16.9024 6.85114L12.4591 10.4642C11.6196 11.1302 10.4384 11.1302 9.59895 10.4642L5.11816 6.85114" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M15.9089 19C18.9502 19.0084 21 16.5095 21 13.4384V6.57001C21 3.49883 18.9502 1 15.9089 1H6.09114C3.04979 1 1 3.49883 1 6.57001V13.4384C1 16.5095 3.04979 19.0084 6.09114 19H15.9089Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <h3 class="mb-6 text-2xl font-semibold font-heading">Generate new messages</h3>
            <p class="mb-8 text-gray-500">More interesting writings for your customers</p>
            <a class="ml-auto flex items-center justify-center w-14 h-14 rounded-full bg-gray-100 hover:bg-gray-200 text-gray-500" href="#">
              <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M9.7 6.7487L0.75 6.7487" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path fill-rule="evenodd" clip-rule="evenodd" d="M9.7002 11.7497L17.6372 6.7487L9.7002 1.7477V11.7497Z" stroke="#838EA4" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>