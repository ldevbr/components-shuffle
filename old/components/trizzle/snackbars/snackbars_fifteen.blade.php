<div x-data="{ snackbar: true }" :class="{ 'hidden': !snackbar }" class="z-50 fixed left-0 bottom-0 p-4">
  <div class="max-w-sm bg-gray-500 rounded-lg shadow overflow-hidden">
    <div class="flex flex-wrap w-full h-full items-center justify-between">
      <div class="w-full sm:w-auto px-4 py-4 sm:py-0 border-b border-gray-700 sm:border-transparent">
        <div class="flex items-center pr-6">
          <div class="flex-shrink-0 self-start inline-flex items-center justify-center w-10 h-10 mr-3 bg-green-500 bg-opacity-20 rounded-xl">
            <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" clip-rule="evenodd" d="M0 10C0 4.47715 4.47715 0 10 0C12.6522 0 15.1957 1.05357 17.0711 2.92893C18.9464 4.8043 20 7.34784 20 10C20 15.5228 15.5228 20 10 20C4.47715 20 0 15.5228 0 10ZM9.73 13.61L14.3 7.61V7.58C14.5179 7.29419 14.5668 6.91382 14.4283 6.58218C14.2897 6.25054 13.9848 6.01801 13.6283 5.97218C13.2718 5.92635 12.9179 6.07419 12.7 6.36L8.92 11.36L7.29 9.28C7.07028 8.99776 6.71668 8.85418 6.36239 8.90334C6.00811 8.9525 5.70696 9.18694 5.57239 9.51834C5.43783 9.84974 5.49028 10.2278 5.71 10.51L8.15 13.62C8.34082 13.8615 8.63222 14.0017 8.94 14C9.2495 13.9993 9.54121 13.8552 9.73 13.61Z" fill="#54D62C"></path>
            </svg>
          </div>
          <span class="text-sm leading-5 text-gray-200 font-semibold">This is a success message!</span>
        </div>
      </div>
      <div class="w-full sm:w-20 h-16 border-l border-transparent sm:border-gray-700">
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-400 border-b border-gray-700 font-semibold hover:bg-gray-600">No</button>
        <button x-on:click="snackbar = false" class="flex w-full h-8 items-center justify-center text-sm text-center px-2 text-gray-50 font-semibold hover:bg-gray-600">Yes</button>
      </div>
    </div>
  </div>
</div>