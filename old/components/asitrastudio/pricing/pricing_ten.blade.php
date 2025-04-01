<section class="py-12 md:py-24 bg-coolGray-100" x-data="{ toggle: false }">
  <div class="container mx-auto px-4">
    <div class="max-w-md lg:max-w-none mx-auto">
      <div class="max-w-2xl mx-auto mb-20 text-center">
        <h1 class="font-heading text-6xl sm:text-8xl lg:text-10xl tracking-tighter mb-12">Premium Membership</h1>
        <div class="flex flex-col xs:flex-row mb-10 items-center justify-center">
          <span :class="{'text-coolGray-500': toggle}" class="text-xl">Billed monthly</span>
          <div class="inline-flex p-0.5 my-4 xs:my-0 xs:mx-4 lg:mx-8 bg-black rounded-full">
            <button :class="{'bg-white': !toggle, 'bg-transparent': toggle }" class="inline-block w-7 h-7 bg-white rounded-full" x-on:click="toggle = !toggle"></button>
            <button :class="{'bg-white': toggle, 'bg-transparent': !toggle }" class="inline-block w-7 h-7 rounded-full" x-on:click="toggle = !toggle"></button>
          </div>
          <div class="inline-flex items-center">
            <span :class="{'text-coolGray-500': !toggle}" class="inline-block mr-3 text-xl text-coolGray-500">Billed yearly</span>
            <span class="inline-block py-1.5 px-3 text-xs border-1.5 border-black rounded-full">20% SAVE</span>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4 mx-n2">
        <div class="w-full lg:w-4/12 px-2 mb-4 lg:mb-0">
          <div class="h-full py-10 px-8 border rounded-4xl">
            <span class="block mb-2 text-xl font-medium">Starter plan</span>
            <h3 class="text-7xl tracking-tighter mb-2">Free</h3>
            <span class="block mb-4 text-sm text-coolGray-600">Switch to annual plan to save 15%</span>
            <p class="text-black mb-8">During this phase the design is developed to meet the required technical standards to</p>
            <a class="block mb-16 py-5 px-4 text-center leading-none font-medium text-black hover:text-white border-1.5 hover:bg-black border-black rounded-full transition duration-150" href="#">Get started</a>
            <ul>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="black"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                </svg>
                <span class="ml-4">Core engagement survey</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="black"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                </svg>
                <span class="ml-4">Topic-based assessments</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Naming customization</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Jira &amp; Salesforce Integration</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Data insights</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Enterprise-grade security</span>
              </li>
              <li class="flex items-center">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">iOS &amp; Android apps</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-2 mb-4 lg:mb-0">
          <div class="h-full py-10 px-8 border bg-black rounded-4xl">
            <span class="block mb-2 text-xl text-white font-medium">Basic plan</span>
            <h3 x-text="toggle ? '$299' : '$29'" class="text-7xl text-white tracking-tighter mb-2"></h3>
            <span class="block mb-4 text-sm text-coolGray-600">Switch to annual plan to save 15%</span>
            <p class="text-white mb-8">During this phase the design is developed to meet the required technical standards to</p>
            <a class="block mb-16 py-5 px-4 text-center leading-none font-medium text-white hover:text-black bg-blue-500 hover:bg-white rounded-full transition duration-150" href="#">Get started</a>
            <ul>
              <li class="flex text-white items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="white"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                </svg>
                <span class="ml-4">Performance reviews</span>
              </li>
              <li class="flex text-white items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="white"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                </svg>
                <span class="ml-4">360º feedback</span>
              </li>
              <li class="flex text-white items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="white"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                </svg>
                <span class="ml-4">Naming customization</span>
              </li>
              <li class="flex text-white items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="white"></rect>
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                </svg>
                <span class="ml-4">Jira &amp; Salesforce Integration</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Data insights</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">Enterprise-grade security</span>
              </li>
              <li class="flex items-center">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <rect y="0.5" width="21" height="21" rx="10.5" fill="#D8D8D8"></rect>
                  <g clip-path="url(#clip0_332_1600)">
                    <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="white"></path>
                  </g>
                </svg>
                <span class="ml-4 text-coolGray-500">iOS &amp; Android apps</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-2">
          <div class="h-full py-10 px-8 border rounded-4xl">
            <span class="block mb-2 text-xl font-medium">Professional plan</span>
            <h3 x-text="toggle ? '$699' : '$59'" class="text-7xl tracking-tighter mb-2"></h3>
            <span class="block mb-4 text-sm text-coolGray-600">Switch to annual plan to save 15%</span>
            <p class="text-black mb-8">During this phase the design is developed to meet the required technical standards to</p>
            <a class="block mb-16 py-5 px-4 text-center leading-none font-medium text-black hover:text-white border-1.5 hover:bg-black border-black rounded-full transition duration-150" href="#">Get started</a>
            <ul>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">Goal setting with OKRs</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">OKR chart view</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">Naming customization</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">Jira &amp; Salesforce Integration</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">Data insights</span>
              </li>
              <li class="flex items-center mb-4">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">Enterprise-grade security</span>
              </li>
              <li class="flex items-center">
                <svg width="21" height="22" viewBox="0 0 21 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15.7676 8.13463C15.4582 7.82482 14.9558 7.82501 14.646 8.13463L9.59787 13.183L7.35419 10.9393C7.04438 10.6295 6.54217 10.6295 6.23236 10.9393C5.92255 11.2491 5.92255 11.7513 6.23236 12.0611L9.03684 14.8656C9.19165 15.0204 9.39464 15.098 9.59765 15.098C9.80067 15.098 10.0039 15.0206 10.1587 14.8656L15.7676 9.25644C16.0775 8.94684 16.0775 8.44443 15.7676 8.13463Z" fill="black"></path>
                  <rect x="0.5" y="1" width="20" height="20" rx="10" stroke="black"></rect>
                </svg>
                <span class="ml-4">iOS &amp; Android apps</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>