<div class="fixed top-0 w-full z-50 p-2.5" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="bg-white rounded-2xl px-6 md:px-10 py-4">
    <div class="flex flex-wrap items-center justify-between -m-2">
      <div class="w-full md:flex-1 p-2">
        <div class="flex items-center flex-wrap gap-5">
          <h6 class="font-heading text-xl font-semibold tracking-tight">Use cookies</h6>
          <div class="flex items-center gap-5">
            <div class="w-px h-10 bg-neutral-50"></div>
            <p class="text-neutral-600 font-medium tracking-tight">This website uses cookies to ensure you get the best experience.</p>
          </div>
        </div>
      </div>
      <div class="w-full md:w-auto p-2">
        <div class="flex flex-wrap -m-1">
          <div class="w-full md:w-auto p-1"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm text-white bg-neutral-900 hover:bg-neutral-800 focus:bg-neutral-800 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Accept All</a></div>
          <div class="w-full md:w-auto p-1"><a class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Manage cookies</a></div>
        </div>
      </div>
    </div>
  </div>
</div>