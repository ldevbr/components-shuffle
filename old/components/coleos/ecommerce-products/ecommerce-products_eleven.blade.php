<section class="py-12 md:py-24 lg:py-32" x-data="{ activeTab: 1 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-lg mx-auto lg:max-w-none">
      <div class="flex items-center justify-between flex-wrap mb-8">
        <div class="w-full lg:w-1/3 p-4">
          <div class="inline-block mb-4 bg-orange-500 rounded-xl px-4 py-1 text-center uppercase text-white text-xs font-bold tracking-widest">New</div>
          <h1 class="text-rhino-700 font-semibold text-4xl mb-2 font-heading">Nike Dark SuperSpeed™ sneakers</h1>
          <p class="text-sm text-rhino-300 font-medium mb-6">Nike Sport</p>
          <div class="flex items-center gap-4 mb-3">
            <div class="rounded-full border border-coolGray-200 w-6 h-6 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M10.2724 16C10.1768 16.0001 10.0821 15.9813 9.99374 15.9447C9.90542 15.9081 9.8252 15.8544 9.75769 15.7867L8.21319 14.2426C8.07669 14.1061 8 13.921 8 13.7279C8 13.5349 8.07669 13.3497 8.2132 13.2132C8.3497 13.0767 8.53485 13 8.7279 13C8.92094 13 9.10609 13.0767 9.24259 13.2132L10.2724 14.2426L15.3021 9.2132C15.4387 9.07669 15.6238 9 15.8168 9C16.0099 9 16.195 9.07669 16.3315 9.21319C16.468 9.3497 16.5447 9.53484 16.5447 9.72789C16.5447 9.92094 16.4681 10.1061 16.3315 10.2426L10.787 15.7867C10.7195 15.8544 10.6393 15.9081 10.551 15.9447C10.4627 15.9813 10.368 16.0001 10.2724 16Z" fill="#7573F9"></path>
              </svg>
            </div>
            <p class="text-rhino-700 text-sm">Lorem ipsum dolor sit amet aliquam</p>
          </div>
          <div class="flex items-center gap-4 mb-3">
            <div class="rounded-full border border-coolGray-200 w-6 h-6 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M10.2724 16C10.1768 16.0001 10.0821 15.9813 9.99374 15.9447C9.90542 15.9081 9.8252 15.8544 9.75769 15.7867L8.21319 14.2426C8.07669 14.1061 8 13.921 8 13.7279C8 13.5349 8.07669 13.3497 8.2132 13.2132C8.3497 13.0767 8.53485 13 8.7279 13C8.92094 13 9.10609 13.0767 9.24259 13.2132L10.2724 14.2426L15.3021 9.2132C15.4387 9.07669 15.6238 9 15.8168 9C16.0099 9 16.195 9.07669 16.3315 9.21319C16.468 9.3497 16.5447 9.53484 16.5447 9.72789C16.5447 9.92094 16.4681 10.1061 16.3315 10.2426L10.787 15.7867C10.7195 15.8544 10.6393 15.9081 10.551 15.9447C10.4627 15.9813 10.368 16.0001 10.2724 16Z" fill="#7573F9"></path>
              </svg>
            </div>
            <p class="text-rhino-700 text-sm">Venenatis nec quam convallis</p>
          </div>
          <div class="flex items-center gap-4">
            <div class="rounded-full border border-coolGray-200 w-6 h-6 flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path d="M10.2724 16C10.1768 16.0001 10.0821 15.9813 9.99374 15.9447C9.90542 15.9081 9.8252 15.8544 9.75769 15.7867L8.21319 14.2426C8.07669 14.1061 8 13.921 8 13.7279C8 13.5349 8.07669 13.3497 8.2132 13.2132C8.3497 13.0767 8.53485 13 8.7279 13C8.92094 13 9.10609 13.0767 9.24259 13.2132L10.2724 14.2426L15.3021 9.2132C15.4387 9.07669 15.6238 9 15.8168 9C16.0099 9 16.195 9.07669 16.3315 9.21319C16.468 9.3497 16.5447 9.53484 16.5447 9.72789C16.5447 9.92094 16.4681 10.1061 16.3315 10.2426L10.787 15.7867C10.7195 15.8544 10.6393 15.9081 10.551 15.9447C10.4627 15.9813 10.368 16.0001 10.2724 16Z" fill="#7573F9"></path>
              </svg>
            </div>
            <p class="text-rhino-700 text-sm">Morbi id dictum urna, a euismod</p>
          </div>
        </div>
        <div class=" w-full lg:w-1/3 p-4">
          <img class="rounded-xl w-full" src="coleos-assets/product-details/product.png" alt="">
        </div>
        <div class="w-full lg:w-1/3 p-4">
          <div class="mb-4">
            <div class="flex flex-wrap gap-4">
              <div>
                <p class="uppercase text-xs font-bold text-rhino-500 mb-3">AMOUNT</p>
                <div class="py-3 px-4 rounded-sm border border-coolGray-200 gap-4 flex items-center" x-data="{ quantity: 1 }">
                    <button x-on:click="quantity > 1 ? quantity-- : quantity" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <path d="M12.6667 7.49988H3.33341C3.1566 7.49988 2.98703 7.57012 2.86201 7.69514C2.73699 7.82016 2.66675 7.98973 2.66675 8.16654C2.66675 8.34336 2.73699 8.51292 2.86201 8.63795C2.98703 8.76297 3.1566 8.83321 3.33341 8.83321H12.6667C12.8436 8.83321 13.0131 8.76297 13.1382 8.63795C13.2632 8.51292 13.3334 8.34336 13.3334 8.16654C13.3334 7.98973 13.2632 7.82016 13.1382 7.69514C13.0131 7.57012 12.8436 7.49988 12.6667 7.49988Z" fill="currentColor"></path>
                        </svg>
                    </button>
                    <span x-text="quantity" class="text-coolGray-700 text-sm">1</span>
                    <button x-on:click="quantity++" class="cursor-pointer text-coolGray-300 hover:text-coolGray-400 transition duration-200">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                            <path d="M12.6667 7.4998H8.66675V3.4998C8.66675 3.32299 8.59651 3.15342 8.47149 3.02839C8.34646 2.90337 8.17689 2.83313 8.00008 2.83313C7.82327 2.83313 7.6537 2.90337 7.52868 3.02839C7.40365 3.15342 7.33341 3.32299 7.33341 3.4998V7.4998H3.33341C3.1566 7.4998 2.98703 7.57003 2.86201 7.69506C2.73699 7.82008 2.66675 7.98965 2.66675 8.16646C2.66675 8.34327 2.73699 8.51284 2.86201 8.63787C2.98703 8.76289 3.1566 8.83313 3.33341 8.83313H7.33341V12.8331C7.33341 13.0099 7.40365 13.1795 7.52868 13.3045C7.6537 13.4296 7.82327 13.4998 8.00008 13.4998C8.17689 13.4998 8.34646 13.4296 8.47149 13.3045C8.59651 13.1795 8.66675 13.0099 8.66675 12.8331V8.83313H12.6667C12.8436 8.83313 13.0131 8.76289 13.1382 8.63787C13.2632 8.51284 13.3334 8.34327 13.3334 8.16646C13.3334 7.98965 13.2632 7.82008 13.1382 7.69506C13.0131 7.57003 12.8436 7.4998 12.6667 7.4998Z" fill="currentColor"></path>
                        </svg>
                    </button>
                </div>
              </div>
              <div>
                <p class="uppercase text-xs font-bold text-rhino-500 mb-3">SIZE</p>
                <select class="rounded-sm border border-coolGray-200 py-3 px-4 text-coolGray-700 text-sm">
                  <option value="">Small</option>
                  <option value="">Medium</option>
                  <option value="">Large</option>
                </select>
              </div>
            </div>
          </div>
          <div class="mb-8 flex flex-wrap gap-4">
            <a class="inline-block flex-1 w-full px-3 py-4 rounded-sm text-center text-white text-sm font-medium bg-purple-500 hover:bg-purple-600 transition duration-200" href="#">Add to cart</a>
            <a class="border border-coolGray-200 rounded-sm text-purple-500 py-3 px-6 flex items-center justify-center hover:bg-purple-500 hover:text-white transition duration-200" href="#">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="17" viewBox="0 0 16 17" fill="none">
                <g clip-path="url(#clip0_1925_4216)">
                  <path d="M14.1942 3.24105C13.8537 2.90039 13.4494 2.63015 13.0045 2.44578C12.5595 2.2614 12.0826 2.1665 11.6009 2.1665C11.1192 2.1665 10.6423 2.2614 10.1973 2.44578C9.75236 2.63015 9.34807 2.90039 9.00757 3.24105L8.3009 3.94772L7.59423 3.24105C6.90644 2.55326 5.97359 2.16686 5.0009 2.16686C4.02821 2.16686 3.09536 2.55326 2.40757 3.24105C1.71977 3.92885 1.33337 4.8617 1.33337 5.83439C1.33337 6.80708 1.71977 7.73993 2.40757 8.42772L3.11423 9.13439L8.3009 14.3211L13.4876 9.13439L14.1942 8.42772C14.5349 8.08722 14.8051 7.68293 14.9895 7.23796C15.1739 6.79298 15.2688 6.31605 15.2688 5.83439C15.2688 5.35273 15.1739 4.87579 14.9895 4.43082C14.8051 3.98584 14.5349 3.58156 14.1942 3.24105V3.24105Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </g>
                <defs><clipPath id="clip0_1925_4216"><rect width="16" height="16" fill="white" transform="translate(0 0.166504)"></rect></clipPath></defs>
              </svg>
            </a>
          </div>
          <div>
            <p class="uppercase text-xs font-bold text-rhino-500 mb-3">Share on social media</p>
            <div class="flex flex-wrap gap-4">
              <a class="border border-coolGray-200 rounded-full w-8 h-8 flex items-center justify-center text-purple-700 hover:text-white hover:bg-purple-700 transition duration-200" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9.08979 13.8181V8.51062H10.9054L11.1778 6.44158H9.08979V5.1208C9.08979 4.52195 9.25864 4.11384 10.1352 4.11384L11.2512 4.11339V2.26277C11.0582 2.23817 10.3957 2.18176 9.62456 2.18176C8.01431 2.18176 6.9119 3.14582 6.9119 4.91588V6.44158H5.09082V8.51062H6.9119V13.8181H9.08979Z" fill="currentColor"></path>
                  <mask id="mask0_2071_3834" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="2" width="7" height="12">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M9.08979 13.8181V8.51062H10.9054L11.1778 6.44158H9.08979V5.1208C9.08979 4.52195 9.25864 4.11384 10.1352 4.11384L11.2512 4.11339V2.26277C11.0582 2.23817 10.3957 2.18176 9.62456 2.18176C8.01431 2.18176 6.9119 3.14582 6.9119 4.91588V6.44158H5.09082V8.51062H6.9119V13.8181H9.08979Z" fill="white"></path>
                  </mask>
                  <g mask="url(#mask0_2071_3834)"></g>
                </svg>
              </a>
              <a class="border border-coolGray-200 rounded-full w-8 h-8 flex items-center justify-center text-purple-700 hover:text-white hover:bg-purple-700 transition duration-200" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5453 4.09728C14.0902 4.29892 13.6019 4.43566 13.0889 4.49671C13.6128 4.18304 14.0137 3.6855 14.2038 3.09447C13.7124 3.38496 13.17 3.59589 12.5921 3.71023C12.1294 3.21655 11.4711 2.90906 10.741 2.90906C9.34035 2.90906 8.20465 4.04475 8.20465 5.44467C8.20465 5.64322 8.22706 5.83714 8.27033 6.02257C6.16273 5.91671 4.29386 4.90696 3.04305 3.37259C2.82441 3.74653 2.70002 4.18225 2.70002 4.64736C2.70002 5.52734 3.14813 6.30379 3.828 6.75805C3.41235 6.74415 3.02142 6.62981 2.67918 6.43974V6.47142C2.67918 7.69983 3.55374 8.72504 4.71338 8.95837C4.50091 9.01554 4.27687 9.04722 4.0451 9.04722C3.88132 9.04722 3.72293 9.031 3.56764 9.00009C3.89057 10.0083 4.82695 10.7415 5.93639 10.7616C5.06877 11.4415 3.97479 11.8455 2.78657 11.8455C2.58184 11.8455 2.38019 11.8332 2.18164 11.8108C3.30421 12.5316 4.63691 12.9519 6.06928 12.9519C10.7349 12.9519 13.2852 9.0874 13.2852 5.73595L13.2767 5.4076C13.775 5.05219 14.2061 4.60564 14.5453 4.09728Z" fill="currentColor"></path>
                  <mask id="mask0_2071_3835" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="2" y="2" width="13" height="11">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M14.5453 4.09728C14.0902 4.29892 13.6019 4.43566 13.0889 4.49671C13.6128 4.18304 14.0137 3.6855 14.2038 3.09447C13.7124 3.38496 13.17 3.59589 12.5921 3.71023C12.1294 3.21655 11.4711 2.90906 10.741 2.90906C9.34035 2.90906 8.20465 4.04475 8.20465 5.44467C8.20465 5.64322 8.22706 5.83714 8.27033 6.02257C6.16273 5.91671 4.29386 4.90696 3.04305 3.37259C2.82441 3.74653 2.70002 4.18225 2.70002 4.64736C2.70002 5.52734 3.14813 6.30379 3.828 6.75805C3.41235 6.74415 3.02142 6.62981 2.67918 6.43974V6.47142C2.67918 7.69983 3.55374 8.72504 4.71338 8.95837C4.50091 9.01554 4.27687 9.04722 4.0451 9.04722C3.88132 9.04722 3.72293 9.031 3.56764 9.00009C3.89057 10.0083 4.82695 10.7415 5.93639 10.7616C5.06877 11.4415 3.97479 11.8455 2.78657 11.8455C2.58184 11.8455 2.38019 11.8332 2.18164 11.8108C3.30421 12.5316 4.63691 12.9519 6.06928 12.9519C10.7349 12.9519 13.2852 9.0874 13.2852 5.73595L13.2767 5.4076C13.775 5.05219 14.2061 4.60564 14.5453 4.09728Z" fill="white"></path>
                  </mask>
                  <g mask="url(#mask0_2071_3835)"></g>
                </svg>
              </a>
              <a class="border border-coolGray-200 rounded-full w-8 h-8 flex items-center justify-center text-purple-700 hover:text-white hover:bg-purple-700 transition duration-200" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 16 16" fill="none">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M5.06713 1.45459H10.9328C12.9249 1.45459 14.5456 3.07525 14.5455 5.06721V10.9329C14.5455 12.9248 12.9249 14.5455 10.9328 14.5455H5.06713C3.07518 14.5455 1.45459 12.9249 1.45459 10.9329V5.06721C1.45459 3.07525 3.07518 1.45459 5.06713 1.45459ZM10.9329 13.384C12.2845 13.384 13.3841 12.2845 13.3841 10.9329H13.384V5.06721C13.384 3.7157 12.2844 2.61608 10.9328 2.61608H5.06713C3.71562 2.61608 2.61608 3.7157 2.61608 5.06721V10.9329C2.61608 12.2845 3.71562 13.3841 5.06713 13.384H10.9329ZM4.57147 8.00012C4.57147 6.10954 6.1095 4.57147 8.00004 4.57147C9.89059 4.57147 11.4286 6.10954 11.4286 8.00012C11.4286 9.89063 9.89059 11.4286 8.00004 11.4286C6.1095 11.4286 4.57147 9.89063 4.57147 8.00012ZM5.75203 8.00004C5.75203 9.23958 6.76054 10.248 8.00005 10.248C9.23955 10.248 10.2481 9.23958 10.2481 8.00004C10.2481 6.76043 9.23963 5.75198 8.00005 5.75198C6.76046 5.75198 5.75203 6.76043 5.75203 8.00004Z" fill="currentColor"></path>
                  <mask id="mask0_2071_3836" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="1" y="1" width="14" height="14">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M5.06713 1.45459H10.9328C12.9249 1.45459 14.5456 3.07525 14.5455 5.06721V10.9329C14.5455 12.9248 12.9249 14.5455 10.9328 14.5455H5.06713C3.07518 14.5455 1.45459 12.9249 1.45459 10.9329V5.06721C1.45459 3.07525 3.07518 1.45459 5.06713 1.45459ZM10.9329 13.384C12.2845 13.384 13.3841 12.2845 13.3841 10.9329H13.384V5.06721C13.384 3.7157 12.2844 2.61608 10.9328 2.61608H5.06713C3.71562 2.61608 2.61608 3.7157 2.61608 5.06721V10.9329C2.61608 12.2845 3.71562 13.3841 5.06713 13.384H10.9329ZM4.57147 8.00012C4.57147 6.10954 6.1095 4.57147 8.00004 4.57147C9.89059 4.57147 11.4286 6.10954 11.4286 8.00012C11.4286 9.89063 9.89059 11.4286 8.00004 11.4286C6.1095 11.4286 4.57147 9.89063 4.57147 8.00012ZM5.75203 8.00004C5.75203 9.23958 6.76054 10.248 8.00005 10.248C9.23955 10.248 10.2481 9.23958 10.2481 8.00004C10.2481 6.76043 9.23963 5.75198 8.00005 5.75198C6.76046 5.75198 5.75203 6.76043 5.75203 8.00004Z" fill="white"></path>
                  </mask>
                  <g mask="url(#mask0_2071_3836)"></g>
                </svg>
              </a>
              <a class="border border-coolGray-200 rounded-full w-8 h-8 flex items-center justify-center text-purple-700 hover:text-white hover:bg-purple-700 transition duration-200" href="#">
                <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 12 12" fill="none">
                  <path d="M10.8 0H1.2C0.54 0 0 0.54 0 1.2V10.8C0 11.46 0.54 12 1.2 12H10.8C11.46 12 12 11.46 12 10.8V1.2C12 0.54 11.46 0 10.8 0ZM3.6 10.2H1.8V4.8H3.6V10.2ZM2.7 3.78C2.1 3.78 1.62 3.3 1.62 2.7C1.62 2.1 2.1 1.62 2.7 1.62C3.3 1.62 3.78 2.1 3.78 2.7C3.78 3.3 3.3 3.78 2.7 3.78ZM10.2 10.2H8.4V7.02C8.4 6.54002 7.98 6.12 7.5 6.12C7.02 6.12 6.6 6.54002 6.6 7.02V10.2H4.8V4.8H6.6V5.52C6.9 5.04 7.56 4.68 8.1 4.68C9.24 4.68 10.2 5.64 10.2 6.78V10.2Z" fill="currentColor"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap w-full mb-8">
        <a class="group" href="#" x-on:click.prevent="activeTab = 1">
          <p class="whitespace-nowrap block mb-4 text-sm px-4 pt-4 font-bold transition duration-200 text-rhino-700 group-hover:text-rhino-700" :class="{'text-rhino-700 group-hover:text-rhino-700': activeTab == 1, 'text-rhino-300 group-hover:text-rhino-700': activeTab != 1}">Description</p>
          <div class="w-full h-px bg-purple-500 group-hover:bg-purple-500 transition duration-200" :class="{'bg-purple-500': activeTab == 1, 'bg-rhino-200': activeTab != 1}"></div>
        </a>
        <a class="group" href="#" x-on:click.prevent="activeTab = 2">
          <p class="whitespace-nowrap block mb-4 text-sm px-4 pt-4 font-bold transition duration-200 text-rhino-300 group-hover:text-rhino-700" :class="{'text-rhino-700 group-hover:text-rhino-700': activeTab == 2, 'text-rhino-300 group-hover:text-rhino-700': activeTab != 2}">Customer Reviews</p>
          <div class="w-full h-px bg-rhino-200 group-hover:bg-purple-500 transition duration-200" :class="{'bg-purple-500': activeTab == 2, 'bg-rhino-200': activeTab != 2}"></div>        
        </a>
        <a class="group" href="#" x-on:click.prevent="activeTab = 3">
          <p class="whitespace-nowrap block mb-4 text-sm px-4 pt-4 font-bold transition duration-200 text-rhino-300 group-hover:text-rhino-700" :class="{'text-rhino-700 group-hover:text-rhino-700': activeTab == 3, 'text-rhino-300 group-hover:text-rhino-700': activeTab != 3}">Shipping &amp; Returns</p>
          <div class="w-full h-px bg-rhino-200 group-hover:bg-purple-500 transition duration-200" :class="{'bg-purple-500': activeTab == 3, 'bg-rhino-200': activeTab != 3}"></div>        
        </a>
        <div class="flex-1">
          <div class="w-full h-full border-b border-rhino-200"></div>
        </div>
      </div>
      <div :class="{'block': activeTab == 1, 'hidden': activeTab != 1}">
        <h2 class="text-rhino-500 font-bold mb-4">Lorem ipsum</h2>
        <p class="text-rhino-500 leading-7">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.</p>
      </div>
      <div :class="{'block': activeTab == 2, 'hidden': activeTab != 2}" class="hidden">
        <h2 class="text-rhino-500 font-bold mb-4">Lorem ipsum dolor sit amet</h2>
        <p class="text-rhino-500 leading-7">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
      </div>
      <div :class="{'block': activeTab == 3, 'hidden': activeTab != 3}" class="hidden">
        <h2 class="text-rhino-500 font-bold mb-4">Lorem ipsum dolor sit</h2>
        <p class="text-rhino-500 leading-7">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
      </div>
    </div>
  </div>
</section>