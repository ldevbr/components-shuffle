<div x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed right-0 bottom-0 p-4">
  <div class="w-full max-w-xl p-6 mt-auto ml-auto bg-gray-500 rounded-lg">
    <div class="flex flex-wrap items-center justify-between -m-2">
      <div class="w-auto p-2">
        <div class="flex flex-wrap items-center -m-2">
          <div class="w-auto p-2 self-start">
            <img class="block w-12 h-12 object-cover" src="trizzle-assets/images/avatar-message-notify.png" alt="">
          </div>
          <div class="w-auto p-2">
            <h5 class="text-gray-100 font-semibold">Rose Joe</h5>
            <span class="text-xs font-medium text-gray-300">See you there!</span>
          </div>
        </div>
      </div>
      <div class="w-auto p-2">
        <div class="flex flex-wrap items-center -m-3">
          <div class="w-auto p-3">
            <a x-on:click="modal = false" class="inline-block text-sm font-bold text-white hover:text-gray-100" href="#">Cancel</a>
          </div>
          <div class="w-auto p-3">
            <a x-on:click="modal = false" class="inline-block py-1 px-4 text-sm leading-6 font-bold text-white bg-blue-500 hover:bg-blue-600 rounded-lg" href="#">Reply</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>