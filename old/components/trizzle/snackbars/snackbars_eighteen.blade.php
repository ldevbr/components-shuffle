<div x-data="{ snackbar: true }" :class="{ 'hidden': !snackbar }" class="z-50 fixed left-0 bottom-0 p-4">
  <div class="max-w-sm bg-gray-500 rounded-lg shadow overflow-hidden">
    <div class="flex flex-wrap w-full h-full items-center justify-between">
      <div class="w-full sm:w-auto px-4 py-4 sm:py-0 border-b border-gray-700 sm:border-transparent">
        <div class="flex items-center pr-6">
          <div class="flex-shrink-0 self-start inline-flex items-center justify-center w-10 h-10 mr-3 bg-yellow-500 bg-opacity-20 rounded-xl">
            <svg width="22" height="20" viewBox="0 0 22 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M21.5601 15.3L13.8901 2.58C13.2598 1.594 12.1703 0.997375 11.0001 0.997375C9.82987 0.997375 8.74038 1.594 8.1101 2.58L0.440101 15.3C-0.111353 16.2192 -0.130414 17.3629 0.390101 18.3C0.992074 19.3551 2.11533 20.0046 3.3301 20H18.6701C19.8766 20.0129 20.9979 19.3797 21.6101 18.34C22.1462 17.3926 22.1271 16.2292 21.5601 15.3ZM11.0001 16C10.4478 16 10.0001 15.5523 10.0001 15C10.0001 14.4477 10.4478 14 11.0001 14C11.5524 14 12.0001 14.4477 12.0001 15C12.0001 15.5523 11.5524 16 11.0001 16ZM11.0001 13C11.5524 13 12.0001 12.5523 12.0001 12V8C12.0001 7.44771 11.5524 7 11.0001 7C10.4478 7 10.0001 7.44771 10.0001 8V12C10.0001 12.5523 10.4478 13 11.0001 13Z" fill="#FFC107"></path>
            </svg>
          </div>
          <span class="text-sm leading-5 text-gray-200 font-semibold">This is a warning message!</span>
        </div>
      </div>
      <div class="w-full sm:w-20 h-16 border-l border-transparent sm:border-gray-700">
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-400 border-b border-gray-700 font-semibold hover:bg-gray-600">No</button>
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-50 font-semibold hover:bg-gray-600">Yes</button>
      </div>
    </div>
  </div>
</div>