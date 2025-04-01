<div x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto">
  <div class="max-w-xl w-full mx-auto bg-gray-500 rounded-xl overflow-hidden">
    <div class="max-w-md mx-auto pt-12 pb-12 px-5">
      <h4 class="text-xl text-gray-100 font-semibold mb-5">Default modal tittle</h4>
      <p class="text-gray-300 font-medium">Default modals in Trizzle are used for displaying information that is important to the user.</p>
    </div>
    <div class="pt-5 pb-6 px-6 text-right bg-gray-600 -mb-2">
      <a x-on:click.prevent="modal = false" class="inline-block w-full sm:w-auto py-3 px-5 mb-2 mr-4 text-center font-semibold leading-6 text-gray-200 bg-gray-500 hover:bg-gray-400 rounded-lg transition duration-200" href="#">Cancel</a>
      <a x-on:click.prevent="modal = false" class="inline-block w-full sm:w-auto py-3 px-5 mb-2 text-center font-semibold leading-6 text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Confirm</a>
    </div>
  </div>
</div>