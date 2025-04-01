<div class="fixed z-50 bottom-0 w-full p-6" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="px-8 py-6 max-w-md bg-gray-900 rounded-md">
    <p class="font-heading text-lg text-white mb-6">We use cookies to personalise content, to provide social media features and to analyse our traffic.</p>
    <div class="sm:flex items-center"><a x-on:click.prevent="open = false" class="inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Accept</a><a x-on:click.prevent="open=false" class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-white hover:text-green-500 border border-white hover:border-green-500 rounded-sm transition duration-150" href="#">Decline</a></div>
  </div>
</div>