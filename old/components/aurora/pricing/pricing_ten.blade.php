<section x-data="{ toggle: false }" class="py-12 md:py-24 bg-radial-dark-green">
  <div class="container px-4 mx-auto">
    <div class="max-w-sm md:max-w-md lg:max-w-6xl mx-auto">
      <div class="text-center mb-16">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl font-bold text-white mb-4">Flexible pricing plan</h1>
        <p class="text-lg text-gray-400">Plan that scales with your business immediately.</p>
      </div>
      <div class="flex mb-24 justify-center">
        <div class="inline-flex items-center p-1 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg">
          <a x-on:click.prevent="toggle = !toggle" class="inline-block px-4 mr-1 py-2.5 text-sm text-white bg-white bg-opacity-10 border border-white border-opacity-20 rounded-lg" :class="{'text-white bg-white bg-opacity-10 border border-white border-opacity-20': !toggle, 'text-gray-400 bg-transparent border border-transparent': toggle }" href="#">Monthly</a>
          <a x-on:click.prevent="toggle = !toggle" class="inline-block px-4 py-2.5 text-sm font-medium text-gray-400 bg-transparent border border-transparent rounded-lg" :class="{'text-white bg-white bg-opacity-10 border border-white border-opacity-20': toggle, 'text-gray-400 bg-transparent border border-transparent': !toggle }" href="#">Annually</a>
        </div>
      </div>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <div class="p-8 mb-10 bg-white bg-opacity-10 border border-white border-opacity-20 rounded-xl shadow-sm">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 3.6V14.4C15 14.7314 14.7314 15 14.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6Z" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 21H16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 13.5V16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M21 19.5V20.4C21 20.7314 20.7314 21 20.4 21H19.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M10.5 21H9.6C9.26863 21 9 20.7314 9 20.4V19.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M19.5 9H20.4C20.7314 9 21 9.26863 21 9.6V10.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M16.5 9H9.6C9.26863 9 9 9.26863 9 9.6V16.5" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="text-base font-semibold text-white uppercase">Starter</span>
            </div>
            <div class="flex items-end mb-4">
              <span class="mr-2 text-5xl font-semibold text-white tracking-tighter">$0</span>
              <span x-text="toggle ? '/annually' : '/month'" class="inline-block pb-2 text-lg text-gray-200">/month</span>
            </div>
            <span class="block text-gray-200 mb-8">For individual or freelancers</span>
            <div class="p-4 mb-8 border border-white border-opacity-20 rounded-xl">
              <div class="mb-4">
                <span class="text-white font-medium">25</span>
                <span class="font-medium text-gray-200">shared users</span>
              </div>
              <div>
                <span class="text-white font-medium">50GB</span>
                <span class="font-medium text-gray-200">cloud storage</span>
              </div>
            </div>
            <a class="flex justify-center items-center w-full h-12 p-1 text-center text-base text-white bg-white bg-opacity-20 hover:bg-opacity-30 border border-white border-opacity-20 font-semibold rounded-lg" href="#">
              <span>Get Started</span>
            </a>
          </div>
          <div>
            <div class="flex mb-10 items-start">
              <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <div class="ml-4">
                <p class="text-sm">
                  <span class="font-semibold text-white">10 collections.</span>
                  <span class="text-gray-200">Enough to get you started. Start collecting your assets now.</span>
                </p>
              </div>
            </div>
            <div class="flex items-start">
              <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
                <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <div class="ml-4">
                <p class="text-sm">
                  <span class="font-semibold text-white">5 file extensions.</span>
                  <span class="text-gray-200">Save files in .png, .svg, .jpg, .mp4, and .gif.</span>
                </p>
              </div>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-12 lg:mb-0">
          <div class="relative p-8 mb-10 bg-white border border-gray-100 rounded-xl shadow-sm">
            <span class="absolute top-0 right-0 m-8 inline-block px-2.5 leading-relaxed text-sm text-white bg-gray-800 uppercase rounded-full">Popular</span>
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M10.5 15H9.6C9.26863 15 9 15.2686 9 15.6V20.4C9 20.7314 9.26863 21 9.6 21H20.4C20.7314 21 21 20.7314 21 20.4V9.6C21 9.26863 20.7314 9 20.4 9H15.6C15.2686 9 15 9.26863 15 9.6V10.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M13.5 15H14.4C14.7314 15 15 14.7314 15 14.4V13.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 13.5V14.4C9 14.7314 8.73137 15 8.4 15H3.6C3.26863 15 3 14.7314 3 14.4V3.6C3 3.26863 3.26863 3 3.6 3H14.4C14.7314 3 15 3.26863 15 3.6V8.4C15 8.73137 14.7314 9 14.4 9H13.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M9 10.5V9.6C9 9.26863 9.26863 9 9.6 9H10.5" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="text-base font-semibold uppercase">Team</span>
            </div>
            <div class="flex items-end mb-4">
              <span x-text="toggle ? '$120' : '$10'" class="mr-2 text-5xl font-semibold tracking-tighter">$10</span>
              <span x-text="toggle ? '/annually' : '/month'" class="inline-block pb-2 text-lg text-gray-400">/month</span>
            </div>
            <span class="block text-gray-400 mb-8">For individual or freelancers</span>
            <div class="p-4 mb-8 border border-gray-200 rounded-xl">
              <div class="mb-4">
                <span class="text-sm font-medium">100</span>
                <span class="text-sm font-medium text-gray-500">shared users</span>
              </div>
              <div>
                <span class="text-sm font-medium">200GB</span>
                <span class="text-sm font-medium text-gray-500">cloud storage</span>
              </div>
            </div>
            <a class="group relative flex items-center justify-center px-5 h-12 font-bold text-white bg-gradient-to-br from-cyanGreen-800 to-cyan-800 rounded-lg transition-all duration-300" href="#">
              <div class="absolute top-0 left-0 w-full h-full rounded-lg ring ring-green-300 animate-pulse group-hover:ring-0 transition duration-300"></div>
              <span>Get Started</span>
            </a>
          </div>
          <div class="flex mb-10 items-start">
            <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">
                <span class="font-semibold text-white">Unlimited collections.</span>
                <span class="text-gray-200">Each collection can includes unlimited folders.</span>
              </p>
            </div>
          </div>
          <div class="flex items-start">
            <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">
                <span class="font-semibold text-white">80+ file extensions.</span>
                <span class="text-gray-200">We support over 80 type of file extensions.</span>
              </p>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="p-8 mb-10 bg-teal-800 rounded-xl">
            <div class="flex mb-8 items-center">
              <span class="mr-3">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M15 9H20.4C20.7314 9 21 9.26863 21 9.6V20.4C21 20.7314 20.7314 21 20.4 21H9.6C9.26863 21 9 20.7314 9 20.4V15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M15 9V3.6C15 3.26863 14.7314 3 14.4 3H3.6C3.26863 3 3 3.26863 3 3.6V14.4C3 14.7314 3.26863 15 3.6 15H9" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </span>
              <span class="text-base font-semibold text-white uppercase">Enterprise</span>
            </div>
            <div class="mb-4">
              <span class="text-5xl font-semibold text-white tracking-tighter">Custom</span>
            </div>
            <span class="block text-gray-400 mb-8">Please contact sales for details</span>
            <div class="p-4 mb-8 border border-teal-700 rounded-xl">
              <div class="mb-4">
                <span class="text-sm font-medium text-white">25</span>
                <span class="text-sm font-medium text-gray-400">shared users</span>
              </div>
              <div>
                <span class="text-sm font-medium text-white">50GB</span>
                <span class="text-sm font-medium text-gray-400">cloud storage</span>
              </div>
            </div>
            <a class="flex items-center justify-center w-full h-12 px-4 text-center text-base text-gray-900 hover:text-white font-bold bg-white hover:bg-gray-900 rounded-lg transition duration-200" href="#">Contact Sales</a>
          </div>
          <div class="flex mb-10 items-start">
            <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">
                <span class="font-semibold text-white">Unlimited team members.</span>
                <span class="text-gray-200">Invite your teams to organize and collect company’s assets.</span>
              </p>
            </div>
          </div>
          <div class="flex items-start">
            <span class="flex-shrink-0 inline-flex w-5 h-5 items-center justify-center bg-white bg-opacity-10 border border-white border-opacity-20 rounded-full">
              <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.91699 7.58337L5.25033 9.91671L11.0837 4.08337" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </span>
            <div class="ml-4">
              <p class="text-sm">
                <span class="font-semibold text-white">Live preview for video.</span>
                <span class="text-gray-200">Enough to get you started.</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>