<section class="py-3">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto">
      <div class="mb-8 border-b border-gray-400">
        <div class="flex flex-wrap justify-between items-center -mx-4 pb-6">
          <div class="w-full md:w-auto px-4 mb-5 md:mb-0">
            <div class="flex items-center">
              <img class="block w-16 h-16 rounded-full" src="trizzle-assets/images/avatar-men-2.png" alt="">
              <div class="ml-4">
                <h4 class="text-sm text-gray-100 font-semibold mb-1">Your Avatar</h4>
                <p class="text-xs font-medium leading-normal text-gray-400">Profile picture size: 400x400px</p>
              </div>
            </div>
          </div>
          <div class="w-full md:w-auto px-4">
            <button class="inline-block h-14 py-4 px-6 text-center text-blue-50 font-semibold leading-6 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200">Upload new Avatar</button>
          </div>
        </div>
      </div>
      <form class="mb-8" action="">
        <div class="flex flex-wrap -mx-4 -mb-6">
          <div class="w-full md:w-1/2 px-4 mb-6">
            <div class="relative w-full h-14 py-4 px-3 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
              <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-medium text-gray-300 px-1 bg-gray-600">First Name</span>
              <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="accountInput1-1" type="text" placeholder="John">
            </div>
          </div>
          <div class="w-full md:w-1/2 px-4 mb-6">
            <div class="relative w-full h-14 py-4 px-3 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
              <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-medium text-gray-300 px-1 bg-gray-600">Last Name</span>
              <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="accountInput1-2" type="text" placeholder="Doe">
            </div>
          </div>
          <div class="w-full md:w-1/2 px-4 mb-6">
            <div class="relative w-full h-14 py-4 px-3 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
              <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-medium text-gray-300 px-1 bg-gray-600">Email Address</span>
              <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="accountInput1-3" type="email" placeholder="johndoe@trizzle.ui">
            </div>
          </div>
          <div class="w-full md:w-1/2 px-4 mb-6">
            <div class="relative w-full h-14 py-4 px-3 border border-gray-400 hover:border-white focus-within:border-green-500 rounded-lg">
              <span class="absolute bottom-full left-0 ml-3 -mb-1 transform translate-y-0.5 text-xs font-medium text-gray-300 px-1 bg-gray-600">Phone</span>
              <input class="block w-full outline-none bg-transparent text-sm text-gray-100 font-medium" id="accountInput1-4" type="text" placeholder="+48 664 341 345">
            </div>
          </div>
          <div class="w-full px-4 mb-6">
            <button class="inline-block h-14 py-4 px-12 text-center text-white font-bold leading-6 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200">Save changes</button>
          </div>
        </div>
      </form>
      <div class="py-12 px-4 md:px-10 mb-10 bg-gray-500 rounded-xl">
        <div class="flex items-center justify-between mb-12 -mx-4">
          <div class="max-w-md px-4">
            <h4 class="text-gray-50 font-bold">Announcements</h4>
            <p class="text-xs font-medium leading-normal text-gray-300">Occasional announcments of new features</p>
          </div>
          <div x-data="{ toggle: false }" class="px-4">
            <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
              <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
              <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
            </button>
          </div>
        </div>
        <div class="flex items-center justify-between mb-12 -mx-4">
          <div class="max-w-md px-4">
            <h4 class="text-gray-50 font-bold">Feedback requests</h4>
            <p class="text-xs font-medium leading-normal text-gray-300">Occasional requests for feedback</p>
          </div>
          <div x-data="{ toggle: false }" class="px-4">
            <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
              <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
              <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
            </button>
          </div>
        </div>
        <div class="flex items-center justify-between -mx-4">
          <div class="max-w-md px-4">
            <h4 class="text-gray-50 font-bold">Billing and account</h4>
            <p class="text-xs font-medium leading-normal text-gray-300">Transactional emails and account notifications</p>
          </div>
          <div x-data="{ toggle: false }" class="px-4">
            <button x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-600': !toggle}" class="flex items-center justify-center h-6 w-11 bg-gray-600 rounded-full">
              <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
              <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
            </button>
          </div>
        </div>
      </div>
      <div class="pb-10 mb-10 border-b border-gray-400">
        <div class="flex flex-wrap -mx-4">
          <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
            <div class="max-w-xs">
              <h4 class="text-gray-50 font-bold mb-1">Public profile</h4>
              <p class="text-xs text-gray-300 leading-normal font-medium mb-4">When this is on, peoiple on the platform can find an view your profile gobally</p>
              <div class="flex items-center">
                <button x-data="{ toggle: false }" x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-400': !toggle}" class="flex items-center justify-center h-6 w-11 mr-3 bg-gray-400 rounded-full">
                  <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                  <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                </button>
                <span class="text-xs text-gray-300 font-medium">Currently you are visible</span>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/2 px-4">
            <div class="max-w-xs">
              <h4 class="text-gray-50 font-bold mb-1">Read receipt</h4>
              <p class="text-xs text-gray-300 leading-normal font-medium mb-4">When this is on, peoiple on the platform can find an view your profile gobally</p>
              <div class="flex items-center">
                <button x-data="{ toggle: false }" x-on:click="toggle = !toggle" :class="{'bg-blue-500': toggle, 'bg-gray-400': !toggle}" class="flex items-center justify-center h-6 w-11 mr-3 bg-gray-400 rounded-full">
                  <div :class="{'bg-transparent': toggle, 'bg-white': !toggle}" class="h-5 w-5 rounded-full bg-white"></div>
                  <div :class="{'bg-transparent': !toggle, 'bg-white': toggle}" class="h-5 w-5 rounded-full bg-transparent"></div>
                </button>
                <span class="text-xs text-gray-300 font-medium">Read receipts are off</span>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap justify-between items-center -mx-4">
        <div class="w-full md:w-auto px-4 mb-6 md:mb-0">
          <div class="max-w-xs">
            <h4 class="text-gray-50 font-bold mb-1">Delete your account</h4>
            <p class="text-xs text-gray-300 leading-normal font-medium">Before deleting your account, please note that if you detete your account, Trizzle cannot recover it</p>
          </div>
        </div>
        <div class="w-full md:w-auto px-4">
          <button class="inline-block py-2 px-5 text-center text-white font-semibold leading-6 bg-red-500 hover:bg-red-600 rounded-lg transition duration-200">Delete</button>
        </div>
      </div>
    </div>
  </div>
</section>