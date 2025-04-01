<div class="fixed bottom-0 left-0 z-50 p-10" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="w-full lg:max-w-3xl p-10 bg-gray-900 rounded-xl">
    <div class="flex flex-wrap items-center -mx-4">
      <div class="w-full md:w-3/5 px-4">
        <h3 class="mb-4 text-2xl font-semibold text-white font-heading">Cookie Policy</h3>
        <p class="mb-4 text-sm text-white opacity-40 leading-loose">We use cookies to personalise content, to provide social media features and to analyse our traffic.</p>
      </div>
      <div class="w-full md:w-2/5 px-4 flex">
        <a x-on:click.prevent="open = false" class="inline-block px-8 py-4 mr-2 text-sm bg-blue-400 hover:bg-blue-500 text-white font-semibold rounded" href="#">Allow</a>
        <a x-on:click.prevent="open = false" class="inline-block px-8 py-4 text-sm bg-transparent text-white font-semibold border border-blue-800 hover:border-blue-700 rounded" href="#">Decline</a>
      </div>
    </div>
  </div>
</div>