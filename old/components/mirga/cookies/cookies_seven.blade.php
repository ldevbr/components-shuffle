<div class="fixed bottom-0 w-full z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="bg-white p-10">
    <div class="flex flex-wrap items-center justify-between -m-2">
      <div class="w-full md:flex-1 p-2">
        <p class="text-neutral-600 font-medium max-w-6xl tracking-tight">We use our own and third-party cookies for analytical purposes and to show you advertisements and personalized content based on a profile created from the content you browse. You can accept all cookies or manage your preferences in the settings panel. More information can be found in the Cookie Policy.</p>
      </div>
      <div class="w-full md:w-auto p-2">
        <div class="flex flex-wrap md:justify-end -m-1">
          <div class="w-full md:w-auto p-1"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm text-white bg-neutral-900 hover:bg-neutral-800 focus:bg-neutral-800 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Ok</a></div>
          <div class="w-full md:w-auto p-1"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full md:w-auto h-12 py-5 px-10 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">No, thanks</a></div>
        </div>
      </div>
    </div>
  </div>
</div>