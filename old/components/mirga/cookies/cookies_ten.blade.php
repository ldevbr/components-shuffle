<div class="fixed bottom-0 bg-white w-full z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="py-6 px-10">
    <h6 class="font-heading text-xl font-semibold mb-2 text-center tracking-tight">We care about your privacy</h6>
    <p class="text-center text-neutral-600 font-medium mb-6 tracking-tight">By clicking “Accept all”, you agree to the storing of cookies on your device for functional, analytics, and advertising purposes.</p>
    <div class="flex justify-center"><a x-on:click.prevent="open = false" class="inline-flex justify-center items-center text-center max-w-sm w-full h-10 p-5 font-semibold tracking-tight text-sm hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Accept all</a></div>
  </div>
</div>