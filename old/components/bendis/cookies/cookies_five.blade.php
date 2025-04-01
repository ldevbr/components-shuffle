<div class="fixed bottom-0 left-0 z-50 p-10" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="py-10 px-8 bg-blue-900">
    <div class="flex flex-wrap items-center max-w-2xl">
      <div class="w-full md:w-3/5 px-4 mb-2 lg:mb-0">
        <h3 class="mb-2 text-2xl font-semibold text-white">Cookie Policy</h3>
        <p class="text-sm text-blue-200 leading-loose">We use cookies to personalise content, to provide social media features and to analyse our traffic.</p>
      </div>
      <div class="w-full md:w-2/5 px-4 flex items-center">
        <a x-on:click.prevent="open=false" class="inline-block px-8 py-5 mr-2 text-sm leading-normal uppercase bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-bold border-2 border-transparent" href="#">Allow</a>
        <a x-on:click.prevent="open=false" class="inline-block px-8 py-5 text-sm leading-normal uppercase bg-transparent text-white hover:text-blue-200 font-bold border-2 border-white" href="#">Decline</a>
    </div>
    </div>
  </div>
</div>