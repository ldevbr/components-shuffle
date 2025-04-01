<section class="fixed bottom-0 right-0 max-w-3xl pb-4 md:pb-8 z-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="p-4 bg-black">
      <div class="p-4 md:p-10 border border-gray-200">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full md:w-4/6 px-4 mb-6 md:mb-0">
            <h3 class="text-3xl md:text-4xl font-heading mb-2 text-white" >Cookies settings</h3>
            <p class="leading-8 text-white" >By clicking “Accept”, you agree to the storing of cookies on your device to enhance site navigation...</p>
          </div>
          <div class="w-full md:w-2/6 px-4"><a x-on:click.prevent="open=false" class="block w-full py-3 px-6 mb-2 text-center text-black font-bold bg-white hover:bg-gray-100 transform duration-200" href="#" >Accept</a><a class="block w-full py-3 px-6 text-center text-gray-400 hover:text-gray-500 font-semibold bg-transparent" href="#" >Show more</a></div>
        </div>
      </div>
    </div>
  </div>
</section>