<div class="fixed z-50 bottom-0 w-full p-6" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container mx-auto">
    <div class="max-w-4xl mx-auto px-8 py-6 w-full bg-gray-900 rounded-md">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full md:w-1/2 xl:w-3/5 px-4 mr-auto mb-8 md:mb-0">
          <p class="max-w-lg font-heading leading-6 text-white">We use cookies to personalise content, to provide social media features and to analyse our traffic.</p>
        </div>
        <div class="w-full md:w-1/2 xl:w-auto px-4">
          <div class="sm:flex items-center justify-end"><a x-on:click.prevent="open = false" class="inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Accept</a><a x-on:click.prevent="open=false" class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-white hover:text-green-500 border border-white hover:border-green-500 rounded-sm transition duration-150" href="#">Decline</a></div>
        </div>
      </div>
    </div>
  </div>
</div>