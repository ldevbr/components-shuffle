<section class="fixed bottom-0 left-0 right-0 md:p-8 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="p-4 bg-black">
      <div class="p-4 md:p-10 border border-gray-200">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
            <h3 class="text-3xl md:text-4xl font-heading mb-2 text-white" >Cookies settings</h3>
            <p class="leading-8 text-white" >By clicking “Accept”, you agree to the storing of cookies on your device to enhance site navigation...</p>
          </div>
          <div class="w-full md:w-1/2 px-4">
            <div class="flex flex-wrap items-center justify-end -mb-2"><a x-on:click.prevent="open=false" class="inline-block w-full md:w-auto py-3 px-8 mb-2 md:mr-4 text-center text-black font-bold bg-white hover:bg-gray-200 transform duration-200" href="#" >Accept</a><a x-on:click.prevent="open=false" class="inline-block w-full md:w-auto py-3 px-8 mb-2 text-center text-white font-semibold bg-gray-800 hover:bg-gray-700 transition duration-200" href="#" >Decline</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>