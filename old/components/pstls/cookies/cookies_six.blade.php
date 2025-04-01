<section class="fixed bottom-0 left-0 right-0 pb-4 md:pb-8 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="p-10 bg-white shadow-lg text-center">
      <h3 class="text-3xl md:text-4xl font-heading mb-2" >Cookies settings</h3>
      <p class="leading-8 mb-6" >By clicking “Accept”, you agree to the storing of cookies on your device to enhance site navigation...</p>
      <div class="flex flex-wrap justify-center -mb-2"><a x-on:click.prevent="open=false" class="inline-block w-full md:w-auto py-3 px-8 mb-2 md:mr-4 text-center text-white font-bold bg-black hover:bg-gray-900 transform duration-200" href="#" >Accept</a><a class="inline-block w-full md:w-auto py-3 px-8 mb-2 text-center text-gray-400 hover:text-gray-500 font-semibold bg-transparent" href="#" >Show more</a></div>
    </div>
  </div>
</section>