<div class="fixed bottom-0 inset-x-0 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="py-16 bg-gray-500">
    <div class="container px-4 mx-auto">
      <div class="max-w-2xl">
        <h3 class="mb-2 text-2xl font-bold font-heading text-white">Cookie Policy</h3>
        <p class="mb-8 text-gray-200 leading-loose">By clicking “Accept”, you agree to the storing of cookies on your device to enhance site navigation. Curabitur dolor elit, euismod eu mi vel, venenatis cras eu tellus augue.</p>
        <a class="inline-flex ml-auto items-center px-8 py-4 mr-2 text-lg text-white hover:text-gray-100 font-bold" href="#">
          <span>More</span>
          <svg class="ml-3 w-6 h-4" width="27" height="15" viewBox="0 0 27 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M26.0851 7.66792L19.398 14.355L18.5621 13.5192L24.242 7.83927L0.590432 7.84345L0.590431 6.66485L24.242 6.66067L18.98 1.39873L19.8159 0.562843L26.0851 6.83202C26.3159 7.06286 26.3159 7.43708 26.0851 7.66792Z" fill="white"></path>
          </svg>
        </a>
        <a x-on:click.prevent="open = false" class="inline-block px-12 py-4 text-lg bg-transparent text-white font-bold border border-gray-300 hover:border-gray-200 rounded-full" href="#">Accept</a>
      </div>
    </div>
  </div>
</div>