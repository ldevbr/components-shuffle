<div class="fixed bottom-0 right-0 z-50 p-6" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="relative w-full lg:max-w-xl pt-6 pb-8 px-8 md:px-14 bg-gray-800 rounded-3xl">
    <img class="absolute bottom-0 left-0" src="suncealand-assets/background/part-circle-left-bottom.svg" alt="">
    <img class="absolute top-0 right-0" src="suncealand-assets/background/part-circle-right-top.svg" alt="">
    <div class="relative">
      <h4 class="text-2xl text-white font-semibold mb-2">Cookies</h4>
      <p class="max-w-lg text-xs text-gray-100 mb-6">By clicking accept, you agree to the storing of cookies on your device to enhance site navigation. Cookies...</p>
      <div class="flex flex-wrap items-center -mb-4">
        <a x-on:click.prevent="open = false" class="inline-flex transform hover:scale-105 sm:mr-6 mb-4 w-full sm:w-auto py-2.5 px-5 items-center justify-center text-base font-semibold text-white bg-gray-800 border border-white rounded-md transition duration-300" href="#">
          <svg width="15" height="12" viewBox="0 0 15 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="12.625" y="0.852905" width="2" height="12.5251" rx="1" transform="rotate(45 12.625 0.852905)" fill="white"></rect><rect y="5.98315" width="2" height="7.303" rx="1" transform="rotate(-45 0 5.98315)" fill="white"></rect></svg>
          <span class="ml-2.5">Accept</span>
        </a>
        <a class="inline-flex transform hover:scale-105 mb-4 w-full sm:w-auto py-2.5 px-5 items-center justify-center text-base font-semibold text-white bg-gray-800 border border-white rounded-md transition duration-300" href="#">More</a>
      </div>
    </div>
  </div>
</div>