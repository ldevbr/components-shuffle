<section class="py-12 bg-gray-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="relative max-w-md ml-auto p-8 bg-gray-900 rounded-md">
      <button x-on:click="open = false" class="absolute top-0 right-0 m-7">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M1 1L8 8M15 15L8 8M8 8L15 1L1 15" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
      <h2 class="font-heading text-lg font-medium text-white mb-2">Sign up to our newsletter</h2>
      <p class="leading-7 text-white mb-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <div class="sm:flex items-center"><a class="inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Sign up</a><a class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-white hover:text-green-500 border border-white hover:border-green-500 rounded-sm transition duration-150" href="#">Remind me later</a></div>
    </div>
  </div>
</section>