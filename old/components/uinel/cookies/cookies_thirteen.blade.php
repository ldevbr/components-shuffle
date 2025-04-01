<div class="fixed bottom-0 left-0 right-0 z-50" :class="{'hidden': !open}" x-data="{ open: true }">
  <div class="relative px-8 md:px-14 py-5 bg-purple-500 rounded-t-3xl z-50">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-1/3 xl:w-1/4 px-4 mb-6 lg:mb-0">
        <div class="flex items-center">
          <p class="font-medium text-white font-heading text-3xl leading-10">Manage Cookies</p>
        </div>
      </div>
      <div class="w-full md:w-1/3 xl:w-5/12 flex items-center px-4 mb-6 lg:mb-0">
        <p class="text-base text-white leading-7">By clicking Accept, you agree to the storing of cookies on your device to enhance site navigation. Etiam commodo ipsum et imperdiet imperdiet.</p>
      </div>
      <div class="lg:max-w-max lg:flex w-full md:w-1/3 px-4 lg:ml-auto"><a x-on:click.prevent="open = false" class="inline-block py-3 px-10 mr-4 mb-2 lg:mb-0 w-full text-xl leading-7 text-white font-medium tracking-tighter font-heading text-center bg-blue-500 hover:bg-blue-600 focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50 rounded-xl" href="#">Accept</a><a class="inline-block py-3 px-10 w-full text-xl leading-7 font-medium tracking-tighter font-heading text-center bg-white hover:bg-gray-50 focus:ring-2 focus:ring-white focus:ring-opacity-50 rounded-xl" href="#">More</a></div>
    </div>
  </div>
</div>