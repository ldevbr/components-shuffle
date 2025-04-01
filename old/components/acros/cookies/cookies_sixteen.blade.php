<div class="fixed z-50 bottom-0 w-full px-4 py-12" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container mx-auto">
    <div class="max-w-lg pt-14 px-8 pb-12 mx-auto text-center bg-white rounded-md">
      <img class="block mx-auto mb-8" src="acros-assets/icons/cookies/cookie-green.svg" alt="">
      <p class="font-heading text-lg font-medium mb-8">We use cookies to personalise content, to provide social media features and to analyse our traffic</p>
      <div class="sm:flex items-center justify-center"><a x-on:click.prevent="open = false" class="inline-block w-full sm:w-auto py-4 px-6 mb-4 sm:mb-0 sm:mr-4 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Accept</a><a x-on:click.prevent="open=false" class="inline-block w-full sm:w-auto py-4 px-6 text-center font-heading font-medium text-base text-gray-900 hover:text-green-500 border border-gray-900 hover:border-green-500 rounded-sm transition duration-150" href="#">Decline</a></div>
    </div>
  </div>
</div>