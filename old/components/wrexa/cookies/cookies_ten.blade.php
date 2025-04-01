<div class="fixed left-0 right-0 bottom-0 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="pt-12 pb-14 px-8 md:px-12 xl:px-36 bg-white">
    <div class="flex flex-wrap items-center">
      <div class="w-full 2xl:w-7/12 mb-8 2xl:mb-0">
        <h3 class="font-heading text-3xl mb-2">Cookies on this site</h3>
        <p class="text-sm font-light text-gray-500">By clicking accept, you agree to the storing of cookies on your device to enhance site navigation. Cookies are important to the proper functioning of a site. To improve your experience, we use cookies to remember log-in details and provide secure log-in, collect statistics to optimize site functionality, and deliver content tailored to your interests...</p>
      </div>
      <div class="w-full 2xl:w-auto ml-auto"><a x-on:click.prevent="open=false" class="inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 sm:mr-5 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Accept All Cookies</a><a class="inline-block w-full sm:w-auto px-7 py-4 text-center font-medium border border-gray-900 hover:text-gray-700 rounded" href="#">Settings</a></div>
    </div>
  </div>
</div>