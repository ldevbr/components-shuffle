<div class="fixed bottom-0 right-0 z-50 p-4" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="bg-white max-w-4xl ml-auto rounded-4xl p-10">
    <h6 class="font-heading text-xl font-semibold mb-2 tracking-tight">Use cookies</h6>
    <p class="text-neutral-600 font-medium mb-10 tracking-tight">We use our own cookies, as well as those of third parties, for indivudal as well as repeated sessions, in order to make the navigation of our website easy and safe for our users. You can read more information here.</p>
    <div class="flex flex-wrap -m-1">
      <div class="w-full md:w-auto p-1"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm text-white bg-neutral-900 hover:bg-neutral-800 focus:bg-neutral-800 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Accept All</a></div>
      <div class="w-full md:w-auto p-1"><a class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Manage cookies</a></div>
    </div>
  </div>
</div>