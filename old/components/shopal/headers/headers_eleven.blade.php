<section x-data="{ mobileNavOpen: false }">
  <nav class="relative z-50">
    <div class="flex h-20 py-3 px-6 items-center bg-black">
      <a class="inline-block text-2xl font-bold mr-8" href="#">
        <img src="shopal-assets/logos/shopal-logo-white.svg" alt="">
      </a>
      <div class="hidden md:inline-flex h-10 px-4 py-2 items-center border-2 border-white rounded-md">
        <input class="text-white text-sm font-bold placeholder-white outline-none bg-transparent" type="search" placeholder="Search now...">
        <button class="inline-block" type="submit">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11 20C15.9706 20 20 15.9706 20 11C20 6.02944 15.9706 2 11 2C6.02944 2 2 6.02944 2 11C2 15.9706 6.02944 20 11 20Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M18.9299 20.6898C19.4599 22.2898 20.6699 22.4498 21.5999 21.0498C22.4499 19.7698 21.8899 18.7198 20.3499 18.7198C19.2099 18.7098 18.5699 19.5998 18.9299 20.6898Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
      <div class="hidden md:block w-auto ml-auto">
        <a class="group inline-flex mr-8 items-center" href="#">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.0332 4.65H15.6998L12.8832 1.83333C12.6582 1.60833 12.2915 1.60833 12.0582 1.83333C11.8332 2.05833 11.8332 2.425 12.0582 2.65833L14.0498 4.65H5.94984L7.9415 2.65833C8.1665 2.43333 8.1665 2.06666 7.9415 1.83333C7.7165 1.60833 7.34984 1.60833 7.1165 1.83333L4.30817 4.65H3.97484C3.22484 4.65 1.6665 4.65 1.6665 6.78333C1.6665 7.59166 1.83317 8.125 2.18317 8.475C2.38317 8.68333 2.62484 8.79166 2.88317 8.85C3.12484 8.90833 3.38317 8.91666 3.63317 8.91666H16.3665C16.6248 8.91666 16.8665 8.9 17.0998 8.85C17.7998 8.68333 18.3332 8.18333 18.3332 6.78333C18.3332 4.65 16.7748 4.65 16.0332 4.65Z" fill="#AFFF0F"></path>
            <path d="M15.875 10H4.05838C3.54171 10 3.15005 10.4583 3.23338 10.9667L3.93338 15.25C4.16671 16.6833 4.79171 18.3333 7.56671 18.3333H12.2417C15.05 18.3333 15.55 16.925 15.85 15.35L16.6917 10.9917C16.7917 10.475 16.4 10 15.875 10ZM8.84171 15.375C8.84171 15.7 8.58338 15.9583 8.26671 15.9583C7.94171 15.9583 7.68338 15.7 7.68338 15.375V12.625C7.68338 12.3083 7.94171 12.0417 8.26671 12.0417C8.58338 12.0417 8.84171 12.3083 8.84171 12.625V15.375ZM12.4084 15.375C12.4084 15.7 12.15 15.9583 11.825 15.9583C11.5084 15.9583 11.2417 15.7 11.2417 15.375V12.625C11.2417 12.3083 11.5084 12.0417 11.825 12.0417C12.15 12.0417 12.4084 12.3083 12.4084 12.625V15.375Z" fill="#AFFF0F"></path>
          </svg>
          <span class="ml-2 text-white group-hover:text-green-500 font-bold">My cart</span>
        </a>
        <a class="group inline-flex mr-8 items-center" href="#">
          <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M10.0002 9.99999C12.3013 9.99999 14.1668 8.13451 14.1668 5.83332C14.1668 3.53214 12.3013 1.66666 10.0002 1.66666C7.69898 1.66666 5.8335 3.53214 5.8335 5.83332C5.8335 8.13451 7.69898 9.99999 10.0002 9.99999Z" fill="#AFFF0F"></path>
            <path d="M9.9998 12.0833C5.8248 12.0833 2.4248 14.8833 2.4248 18.3333C2.4248 18.5667 2.60814 18.75 2.84147 18.75H17.1581C17.3915 18.75 17.5748 18.5667 17.5748 18.3333C17.5748 14.8833 14.1748 12.0833 9.9998 12.0833Z" fill="#AFFF0F"></path>
          </svg>
          <span class="ml-2 text-white group-hover:text-green-500 font-bold">Login</span>
        </a>
      </div>
    </div>
    <div class="flex h-12 py-6 px-6 items-center justify-between bg-green-500 relative">
      <ul class="hidden md:flex items-center absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
        <li class="mr-6">
          <button class="relative group inline-flex items-center text-left text-base font-bold text-black hover:text-indigo-500">
            <span class="mr-2">Home</span>
            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
            </svg>
            <div class="hidden group-hover:block absolute z-50 bottom-0 left-0 transform translate-y-full w-56 pt-6">
              <div class="p-2 bg-white border-2 border-black rounded-md shadow">
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 2</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 3</a>
              </div>
            </div>
          </button>
        </li>
        <li class="mr-6">
          <button class="relative group inline-flex items-center text-left text-base font-bold text-black hover:text-indigo-500">
            <span class="mr-2">Pages</span>
            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
            </svg>
            <div class="hidden group-hover:block absolute z-50 bottom-0 left-0 transform translate-y-full w-56 pt-6">
              <div class="p-2 bg-white border-2 border-black rounded-md shadow">
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 2</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 3</a>
              </div>
            </div>
          </button>
        </li>
        <li class="mr-6">
          <button class="relative group inline-flex items-center text-left text-base font-bold text-black hover:text-indigo-500">
            <span class="mr-2">Products</span>
            <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
            </svg>
            <div class="hidden group-hover:block absolute z-50 bottom-0 left-0 transform translate-y-full w-56 pt-6">
              <div class="p-2 bg-white border-2 border-black rounded-md shadow"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 2</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 3</a></div>
            </div>
          </button>
        </li>
        <li class="mr-6"><a class="inline-block font-bold text-black hover:text-indigo-500" href="#">Blog</a></li>
        <li class="mr-6"><a class="inline-block font-bold text-black hover:text-indigo-500" href="#">Shop</a></li>
        <li><a class="inline-block font-bold text-black hover:text-indigo-500" href="#">Contact</a></li>
      </ul>
      <div class="md:hidden ml-auto">
        <button x-on:click="mobileNavOpen = !mobileNavOpen" class="flex items-center">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 18H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 12H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M3 6H21" stroke="black" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
  </nav>
  <div class="relative py-24">
    <img class="absolute top-0 left-0 w-full h-full img-fluid object-cover" src="shopal-assets/background/background-office.png" alt="">
    <div class="container px-4 mx-auto relative">
      <div class="max-w-sm md:max-w-xl mx-auto mb-24 text-center">
        <h1 class="font-heading text-3xl sm:text-4xl xl:text-5xl text-white font-black mb-5">Take care of your performance every day.</h1>
        <div class="xs:flex mb-24 items-center justify-center">
          <a class="group relative inline-block h-12 w-full xs:w-48 mb-2 xs:mb-0 xs:mr-6 bg-blueGray-900 rounded-md" href="#">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-green-600 border-2 border-black rounded-md">
                <span class="text-base font-black text-black">Check our Catalog</span>
              </div>
            </div>
          </a>
          <a class="group relative inline-block h-12 w-full xs:w-36 bg-blueGray-900 rounded-md" href="#">
            <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
              <div class="flex h-full w-full items-center justify-center bg-orange-500 border-2 border-black rounded-md">
                <span class="text-base font-black text-white">Start Buying</span>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="sm:max-w-xl xl:max-w-6xl mx-auto">
        <h3 class="text-center font-black text-white mb-4">TOP PRODUCTS</h3>
        <div class="flex flex-wrap -mx-3 -mb-6 justify-center items-center">
          <div class="w-full xs:w-1/2 sm:w-1/3 xl:w-1/5 px-3 mb-6">
            <a class="flex w-full max-w-2xs mx-auto items-center p-2 bg-white hover:bg-indigo-500 rounded-md shadow transition duration-200 ease-out" href="#">
              <img class="w-20 h-20 rounded-md" src="shopal-assets/images/item-photo1.png" alt="">
              <div class="pl-3">
                <h4 class="text-sm font-black mb-1">Item Name 1</h4>
                <span class="font-bold text-green-700">$59.99</span>
              </div>
            </a>
          </div>
          <div class="w-full xs:w-1/2 sm:w-1/3 xl:w-1/5 px-3 mb-6">
            <a class="flex w-full max-w-2xs mx-auto items-center p-2 bg-white hover:bg-indigo-500 rounded-md shadow transition duration-200 ease-out" href="#">
              <img class="w-20 h-20 rounded-md" src="shopal-assets/images/item-photo1.png" alt="">
              <div class="pl-3">
                <h4 class="text-sm font-black mb-1">Item Name 1</h4>
                <span class="font-bold text-green-700">$59.99</span>
              </div>
            </a>
          </div>
          <div class="w-full xs:w-1/2 sm:w-1/3 xl:w-1/5 px-3 mb-6">
            <a class="flex w-full max-w-2xs mx-auto items-center p-2 bg-white hover:bg-indigo-500 rounded-md shadow transition duration-200 ease-out" href="#">
              <img class="w-20 h-20 rounded-md" src="shopal-assets/images/item-photo1.png" alt="">
              <div class="pl-3">
                <h4 class="text-sm font-black mb-1">Item Name 1</h4>
                <span class="font-bold text-green-700">$59.99</span>
              </div>
            </a>
          </div>
          <div class="w-full xs:w-1/2 sm:w-1/3 xl:w-1/5 px-3 mb-6">
            <a class="flex w-full max-w-2xs mx-auto items-center p-2 bg-white hover:bg-indigo-500 rounded-md shadow transition duration-200 ease-out" href="#">
              <img class="w-20 h-20 rounded-md" src="shopal-assets/images/item-photo1.png" alt="">
              <div class="pl-3">
                <h4 class="text-sm font-black mb-1">Item Name 1</h4>
                <span class="font-bold text-green-700">$59.99</span>
              </div>
            </a>
          </div>
          <div class="w-full xs:w-1/2 sm:w-1/3 xl:w-1/5 px-3 mb-6">
            <a class="flex w-full max-w-2xs mx-auto items-center p-2 bg-white hover:bg-indigo-500 rounded-md shadow transition duration-200 ease-out" href="#">
              <img class="w-20 h-20 rounded-md" src="shopal-assets/images/item-photo1.png" alt="">
              <div class="pl-3">
                <h4 class="text-sm font-black mb-1">Item Name 1</h4>
                <span class="font-bold text-green-700">$59.99</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 backdrop-blur-xl backdrop-filter bg-gray-900 bg-opacity-80"></div>
    <nav class="relative pt-7 pb-8 bg-white h-full overflow-y-auto">
      <div class="flex flex-col px-6 h-full">
        <a class="inline-block ml-4 mb-7" href="#">
          <img src="shopal-assets/logos/shopal-logo.svg" alt="">
        </a>
        <ul class="w-full mb-auto pb-16">
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Category</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2">
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 2</a>
                <a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 3</a>
              </div>
            </button>
          </li>
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Pages</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </button>
          </li>
          <li class="mb-6">
            <button class="relative group inline-flex flex-wrap items-center text-left text-base font-bold text-black">
              <span class="mr-2">Products</span>
              <svg width="8" height="6" viewBox="0 0 8 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.99999 5.08071C3.91243 5.08081 3.82572 5.06361 3.74483 5.03009C3.66394 4.99657 3.59048 4.94739 3.52866 4.88538L0.700184 2.05728C0.575173 1.93227 0.504943 1.76272 0.504944 1.58593C0.504944 1.40913 0.575175 1.23958 0.700187 1.11457C0.825199 0.989561 0.99475 0.919331 1.17154 0.919331C1.34834 0.919332 1.51789 0.989563 1.6429 1.11457L3.99999 3.47132L6.35708 1.11455C6.48209 0.989543 6.65165 0.919312 6.82844 0.919312C7.00523 0.919311 7.17478 0.989541 7.29979 1.11455C7.42481 1.23956 7.49504 1.40911 7.49504 1.58591C7.49504 1.7627 7.42481 1.93225 7.2998 2.05726L4.47132 4.8854C4.4095 4.9474 4.33604 4.99658 4.25515 5.0301C4.17426 5.06361 4.08755 5.08082 3.99999 5.08071V5.08071Z" fill="currentColor"></path>
              </svg>
              <div class="hidden group-hover:block w-full pt-2 px-2"><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a><a class="block p-2 text-sm font-bold text-black hover:text-indigo-500" href="#">Category 1</a></div>
            </button>
          </li>
          <li class="mb-6"><a class="inline-block pl-1 font-bold" href="#">Blog</a></li>
          <li class="mb-6"><a class="inline-block pl-1 font-bold" href="#">Shop</a></li>
          <li><a class="inline-block pl-1 font-bold" href="#">Contact</a></li>
        </ul>
        <div class="w-full">
          <button class="block w-full py-4 px-4 mb-4 font-bold border-2 border-gray-900 rounded-md shadow">Log in</button>
          <button class="block w-full py-4 px-4 mb-8 font-bold border-2 border-gray-900 rounded-md shadow text-gray-900 bg-green-500">Sign up</button>
          <p class="pl-2 text-sm">2022 © Shuffle</p>
        </div>
      </div>
    </nav>
  </div>
</section>