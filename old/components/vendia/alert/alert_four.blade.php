<section x-data="{ alert: true }" :class="{ 'hidden': !alert }">
  <div>
    <div class="relative py-4 bg-black">
      <div class="container mx-auto px-4">
        <div class="text-center pr-12 pr-md-0">
          <p class="font-medium text-white mb-0">FIRST TIMERS? Oh, hi! Get 20% discount on your first purchase</p>
        </div>
        <button x-on:click="alert = false" class="absolute top-1/2 right-0 mr-5 transform -translate-y-1/2 inline-block text-gray-400 hover:text-gray-200">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="12" cy="12" r="11.25" fill="black" stroke="currentColor" stroke-width="1.5"></circle>
            <path d="M9.25 15.75L15.75 9.25M9.25 9.25L15.75 15.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="py-px bg-gradient-to-r from-yellow-500 via-yellow-200 to-blue-500"></div>
  </div>
</section>