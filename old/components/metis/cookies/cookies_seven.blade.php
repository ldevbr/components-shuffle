<div class="fixed bottom-0 right-0 max-w-6xl md:max-w-md px-4 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="pt-4 px-6 pb-6 mb-8 bg-blueGray-800 text-white rounded">
    <p class="font-bold font-heading">Cookie Policy</p>
    <p class="mt-3 mb-6 text-blueGray-200 text-sm">We use cookies to personalise content, to provide social media features and to analyse our traffic. We also share information about your use of our site with our partners.</p>
    <a x-on:click.prevent="open=false" class="inline-block py-3 px-6 mr-2 text-xs leading-none bg-blue-600 hover:bg-blue-700 rounded" href="#">Accept Cookies</a><a x-on:click.prevent="open=false" class="inline-block py-3 px-6 text-xs leading-none border border-blue-500 hover:border-blue-400 hover:text-blueGray-200 rounded" href="#">Refuse Cookies</a>
  </div>
</div>