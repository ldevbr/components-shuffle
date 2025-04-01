<div class="fixed bottom-0 left-0 z-30 w-full p-6" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="container mx-auto px-4">
    <div class="relative z-10">
      <div class="bg-orange-50 rounded-5xl border-2 border-orange-500 shadow-sm py-6 px-10 flex items-center justify-between flex-wrap gap-4">
        <p class="max-w-xl">We use technologies such as cookies, to process information about you and your devices to operate, analyze, and improve this site.</p>
        <a x-on:click.prevent="open = false" class="w-full sm:w-auto text-center py-4 px-6 rounded-full h-14 inline-flex items-center justify-center border border-gray-200 shadow font-bold font-heading bg-white hover:bg-gray-50 focus:ring focus:ring-orange-200 transition duration-200" href="#">Good to know</a>
      </div>
    </div>
  </div>
</div>