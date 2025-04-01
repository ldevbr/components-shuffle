<section class="py-8 px-4 lg:px-10 bg-white" x-data="{ mobileNavOpen: false }">
  <div class="container px-4 mx-auto">
    <nav class="relative">
      <div class="flex justify-between items-center">
        <button class="text-blue-800">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M22.7973 21.0328L17.4361 15.4697C19.7112 11.9316 19.2607 7.2297 16.3549 4.22699C14.7105 2.55107 12.548 1.62 10.2278 1.62C7.90764 1.62 5.74515 2.55107 4.12329 4.22699C0.766928 7.71851 0.766928 13.3748 4.12329 16.843C7.02913 19.8457 11.5794 20.3112 15.0033 17.9836L20.387 23.5467C20.6348 23.8028 21.0628 23.8028 21.3106 23.5467L22.7973 22.0104C23.0676 21.7311 23.0676 21.2889 22.7973 21.0328ZM14.3726 14.8179C12.0975 17.1689 8.38069 17.1689 6.08304 14.8179C3.80793 12.467 3.80793 8.6263 6.08304 6.25207C8.35816 3.90112 12.0749 3.90112 14.3726 6.25207C16.6477 8.6263 16.6477 12.467 14.3726 14.8179Z" fill="currentColor"></path>
          </svg>
        </button>
        <a class="text-xl text-blue-800 font-semibold" href="#">
          <img class="h-7" src="bendis-assets/logos/bendis-blue.svg" alt="" width="auto">
        </a>
        <div>
          <button x-on:click="mobileNavOpen = !mobileNavOpen">
            <svg class="inline-block text-blue-800 w-6 h-6" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="2" y="6" width="20" height="2" fill="currentColor"></rect><rect x="2" y="11" width="20" height="2" fill="currentColor"></rect><rect x="2" y="16" width="20" height="2" fill="currentColor"></rect></svg>
          </button>
        </div>
      </div>
    </nav>
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 bg-blue-800 opacity-90"></div>
    <nav class="relative flex flex-col py-8 w-full h-full bg-white border-r overflow-y-auto">
      <div class="flex items-center mb-16 pr-6">
        <a class="ml-16 mr-auto text-xl text-blue-800 font-semibold leading-none" href="#">
          <img class="h-7" src="bendis-assets/logos/bendis-blue.svg" alt="" width="auto">
        </a>
      </div>
      <div>
        <ul>
          <li class="mb-1"><a class="block pl-16 py-5 font-semibold text-blue-800 hover:bg-blue-50 rounded" href="#">About</a></li>
          <li class="mb-1"><a class="block pl-16 py-5 font-semibold text-blue-800 hover:bg-blue-50 rounded" href="#">Company</a></li>
          <li class="mb-1"><a class="block pl-16 py-5 font-semibold text-blue-800 hover:bg-blue-50 rounded" href="#">Services</a></li>
          <li class="mb-1"><a class="block pl-16 py-5 font-semibold text-blue-800 hover:bg-blue-50 rounded" href="#">Testimonials</a></li>
        </ul>
      </div>
      <div class="mt-auto px-10">
        <div class="pt-6"><a class="block mb-2 py-4 text-center text-blue-800 font-semibold" href="#">Sign in</a><a class="block py-4 text-center text-blue-800 leading-normal uppercase border-2 border-blue-800 hover:bg-blue-50 font-semibold" href="#">Sign Up</a></div>
        <p class="mt-6 mb-4 text-sm text-center text-blue-400">
          <span>© 2021 All rights reserved © Wireframes Corporation 2021</span>
        </p>
      </div>
    </nav>
  </div>
</section>