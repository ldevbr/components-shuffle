<div x-data="{ snackbar: true }" :class="{ 'hidden': !snackbar }" class="z-50 fixed left-0 bottom-0 p-4">
  <div class="max-w-sm bg-gray-500 rounded-lg shadow overflow-hidden">
    <div class="flex flex-wrap w-full h-full items-center justify-between">
      <div class="w-full sm:w-auto px-4 py-4 sm:py-0 border-b border-gray-400 sm:border-transparent">
        <span class="text-sm leading-5 text-gray-200 font-semibold">This is a default message!</span>
      </div>
      <div class="w-full sm:w-20 h-16 border-l border-transparent sm:border-gray-700">
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-400 border-b border-gray-700 font-semibold hover:bg-gray-600">No</button>
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-50 font-semibold hover:bg-gray-600">Yes</button>
      </div>
    </div>
  </div>
</div>