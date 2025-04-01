<div class="relative px-6 py-5 max-w-sm mx-auto bg-white border rounded-xl" x-data="{ dropdown: false }">
  <div class="flex flex-wrap items-center justify-between -m-2">
    <div class="w-auto p-2">
      <h3 class="font-heading text-lg font-semibold">Daily Visit Insights</h3>
    </div>
    <div class="w-auto p-2">
      <button x-on:click="dropdown = !dropdown" class="flex items-center text-neutral-400 hover:text-neutral-500">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5 11C4.44772 11 4 11.4477 4 12C4 12.5523 4.44772 13 5 13V11ZM5.01 13C5.56228 13 6.01 12.5523 6.01 12C6.01 11.4477 5.56228 11 5.01 11V13ZM12 11C11.4477 11 11 11.4477 11 12C11 12.5523 11.4477 13 12 13V11ZM12.01 13C12.5623 13 13.01 12.5523 13.01 12C13.01 11.4477 12.5623 11 12.01 11V13ZM19 11C18.4477 11 18 11.4477 18 12C18 12.5523 18.4477 13 19 13V11ZM19.01 13C19.5623 13 20.01 12.5523 20.01 12C20.01 11.4477 19.5623 11 19.01 11V13ZM5 12V14C6.10457 14 7 13.1046 7 12H5ZM5 12H3C3 13.1046 3.89543 14 5 14V12ZM5 12V10C3.89543 10 3 10.8954 3 12H5ZM5 12H7C7 10.8954 6.10457 10 5 10V12ZM12 12V14C13.1046 14 14 13.1046 14 12H12ZM12 12H10C10 13.1046 10.8954 14 12 14V12ZM12 12V10C10.8954 10 10 10.8954 10 12H12ZM12 12H14C14 10.8954 13.1046 10 12 10V12ZM19 12V14C20.1046 14 21 13.1046 21 12H19ZM19 12H17C17 13.1046 17.8954 14 19 14V12ZM19 12V10C17.8954 10 17 10.8954 17 12H19ZM19 12H21C21 10.8954 20.1046 10 19 10V12ZM5 13H5.01V11H5V13ZM12 13H12.01V11H12V13ZM19 13H19.01V11H19V13Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
  </div>
  <div :class="{'hidden': !dropdown }" class="hidden absolute z-10 top-14 right-7 w-44 bg-white overflow-hidden border rounded-lg shadow-4xl">
    <ul class="py-2">
      <li><a class="block px-4 py-2 text-sm text-neutral-500 hover:text-neutral-600 font-medium" href="#">Edit</a></li>
      <li><a class="block px-4 py-2 text-sm text-neutral-500 hover:text-neutral-600 font-medium" href="#">Analytics</a></li>
      <li><a class="block px-4 py-2 text-sm text-neutral-500 hover:text-neutral-600 font-medium border-b" href="#">View</a></li>
      <li><a class="block px-4 pb-2 pt-4 text-sm text-red-500 hover:text-red-600 font-medium" href="#">Remove</a></li>
    </ul>
  </div>
</div>