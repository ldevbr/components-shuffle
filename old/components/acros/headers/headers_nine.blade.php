<section class="pb-12 lg:pb-32" x-data="{ mobileNavOpen: false }">
  <nav class="py-4 bg-white">
    <div class="container mx-auto px-4">
      <div class="relative flex items-center justify-between">
        <div class="w-auto">
          <a class="inline-block" href="#">
            <img src="acros-assets/logo/logo-acros-black.svg" alt="">
          </a>
        </div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 hidden lg:block">
          <ul class="flex items-center">
            <li class="font-heading mr-12 text-base"><a class="hover:text-black" href="#">About</a></li>
            <li class="font-heading mr-12 text-base"><a class="hover:text-black" href="#">Company</a></li>
            <li class="font-heading mr-12 text-base"><a class="hover:text-black" href="#">Services</a></li>
            <li class="font-heading mr-12 text-base"><a class="hover:text-black" href="#">Testimonials</a></li>
          </ul>
        </div>
        <div class="w-auto hidden lg:block"><a class="inline-block py-4 px-8 font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Contact</a></div>
        <div class="w-auto lg:hidden">
          <button x-on:click="mobileNavOpen = !mobileNavOpen" class="inline-flex w-14 h-14 justify-center items-center bg-gray-500 hover:bg-gray-600 rounded-full">
            <svg width="20" height="10" viewBox="0 0 20 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M19 9H1M19 1H1" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
  </nav>
  <div class="relative bg-cover bg-no-repeat bg-center" style="background-image: url('acros-assets/images/headers/header-1-bg.jpg');">
    <img class="hidden xl:block absolute top-0 right-0 h-full w-1/2 object-cover" src="acros-assets/images/headers/header-5-man.jpg" alt="">
    <div class="relative container px-4 mx-auto">
      <div class="w-full xl:w-1/2 px-4 pt-20 pb-8">
        <div class="max-w-md xl:max-w-lg mx-auto xl:mx-0">
          <div class="text-sm mb-2 font-semibold text-white uppercase">
            <span>Develop Your</span>
            <span class="text-green-500">Skills</span>
          </div>
          <h1 class="font-heading text-4xl xl:text-5xl text-white mb-6">Take care of your performance every day</h1>
          <p class="text-lg leading-8 text-white mb-10">Build a well-presented brand that everyone will love. Take care to develop resources continually and integrity them with previous projects.</p>
          <form class="mb-6" action="">
            <div class="md:flex">
              <input class="block flex-grow-1 w-full p-4 mb-4 md:mb-0 sm:mr-4 font-heading text-gray-500 bg-white outline-none rounded-sm" type="email" placeholder="Type your e-mail">
              <button class="inline-block flex-shrink-0 w-full md:w-auto py-4 px-6 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" type="submit">Start for free</button>
            </div>
          </form>
          <p class="text-sm text-gray-200 mb-12">There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form</p>
          <a class="inline-block text-white" href="#">
            <svg width="26" height="30" viewBox="0 0 26 30" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13 1V29M13 29L25 17M13 29L1 17" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
        </div>
      </div>
    </div>
    <img class="block w-full xl:hidden object-cover" src="acros-assets/images/headers/header-5-man.jpg" alt="">
  </div>
  <div :class="{'block': mobileNavOpen, 'hidden': !mobileNavOpen}" class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-sm z-50">
    <div x-on:click="mobileNavOpen = !mobileNavOpen" class="fixed inset-0 backdrop-blur-xl backdrop-filter bg-gray-900 bg-opacity-80"></div>
    <nav class="relative pt-7 pb-8 bg-white h-full overflow-y-auto">
      <div class="flex flex-col px-6 h-full">
        <a class="inline-block ml-4 mb-7" href="#">
          <img src="acros-assets/logo/logo-acros-black.svg" alt="">
        </a>
        <ul class="w-full mb-auto pb-16">
          <li><a class="font-heading block text-base font-medium py-4 px-6 hover:bg-green-50 rounded-sm" href="#">Home</a></li>
          <li><a class="font-heading block text-base py-4 px-6 hover:bg-green-50 rounded-sm" href="#">About</a></li>
          <li><a class="font-heading block text-base py-4 px-6 hover:bg-green-50 rounded-sm" href="#">Company</a></li>
          <li><a class="font-heading block text-base py-4 px-6 hover:bg-green-50 rounded-sm" href="#">Services</a></li>
          <li><a class="font-heading block text-base py-4 px-6 hover:bg-green-50 rounded-sm" href="#">Testimonials</a></li>
          <li><a class="font-heading block text-base py-4 px-6 hover:bg-green-50 rounded-sm" href="#">Contact</a></li>
        </ul>
        <div class="w-full">
          <a class="block w-full py-4 px-4 mb-4 text-center font-heading font-medium text-base hover:text-green-500 border border-gray-900 hover:border-green-500 rounded-sm transition duration-200" href="#">Log in</a><a class="block w-full py-4 px-4 mb-8 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Sign up</a>
          <p class="pl-2 text-sm">2022 © Shuffle</p>
        </div>
      </div>
    </nav>
  </div>
</section>