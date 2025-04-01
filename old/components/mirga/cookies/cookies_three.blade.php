<div class="fixed top-1/2 transform -translate-y-1/2 w-full z-50 p-6 md:p-12" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="container mx-auto px-4">
    <div class="max-w-5xl mx-auto">
      <div class="bg-white rounded-lg py-8 px-8 lg:px-14">
        <p class="text-neutral-600 font-medium mb-8 tracking-tight">We use our own and third-party cookies for analytical purposes and to show you advertisements and personalized content based on a profile created from the content you browse. You can accept all cookies or manage your preferences in the settings panel. More information can be found in the Cookie Policy.</p>
        <div class="flex flex-wrap -m-2">
          <div class="w-full md:w-1/2 p-2"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full h-10 p-5 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Ok</a></div>
          <div class="w-full md:w-1/2 p-2"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center w-full h-10 p-5 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">No, thanks</a></div>
        </div>
      </div>
    </div>
  </div>
</div>