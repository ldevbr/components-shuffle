<div class="fixed bottom-0 left-0 z-30 w-full p-6" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="container mx-auto px-4">
    <div class="bg-orange-50 bg-white rounded-5xl border-2 border-orange-200 shadow-sm p-6 flex items-center justify-between flex-wrap gap-4">
      <p class="max-w-md">By clicking “Accept All Cookies”, you agree to the storing of cookies on your device.</p>
      <div class="flex gap-4 flex-wrap"><a class="w-full sm:w-auto text-center py-4 px-6 rounded-full h-14 inline-flex items-center justify-center border border-gray-200 shadow font-bold font-heading bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">Cookie Settings</a><a x-on:click.prevent="open = false" class="w-full sm:w-auto text-center py-4 px-6 rounded-full h-14 inline-flex items-center justify-center bg-orange-500 border border-orange-600 shadow font-bold font-heading text-white hover:bg-orange-600 focus:ring focus:ring-orange-200 transition duration-200" href="#">Accept All Cookies</a></div>
    </div>
  </div>
</div>