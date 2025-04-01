<section class="fixed bottom-0 left-0 right-0 pb-4 md:pb-8 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="p-4 bg-white shadow-lg">
      <div class="p-4 md:p-10 border border-gray-100">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
            <h3 class="text-3xl md:text-4xl font-heading mb-2" >Cookies settings</h3>
            <p class="leading-8" >By clicking “Accept”, you agree to the storing of cookies on your device to enhance site navigation...</p>
          </div>
          <div class="w-full md:w-1/2 px-4">
            <div class="flex flex-wrap justify-end -mb-2"><a x-on:click.prevent="open=false" class="inline-block w-full md:w-auto py-3 px-8 mb-2 md:mr-4 text-center text-white font-bold bg-black hover:bg-gray-900 transform duration-200" href="#" >Accept</a><a x-on:click.prevent="open=false" class="inline-block w-full md:w-auto py-3 px-8 mb-2 text-center text-black font-semibold bg-gray-100 hover:bg-gray-200" href="#" >Decline</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>