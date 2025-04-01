<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full py-8">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-radial-dark-green rounded-xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="flex items-start">
            <img class="block" src="aurora-assets/cookies/cookies3.svg" alt="">
            <div class="ml-4 max-w-xl">
              <p class="text-white">By clicking “Allow”, you agree to the storing of cookies on your device to personalize your size experience.</p>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-4 text-right">
          <div class="xs:flex items-center justify-end">
            <a x-on:click.prevent="modal = false" class="flex xs:inline-flex mb-3 xs:mb-0 xs:mr-4 items-center justify-center h-12 px-5 text-center text-base text-white font-semibold border border-teal-200 border-opacity-10 hover:bg-white hover:bg-opacity-10 rounded-lg transition duration-200" href="#">Decline</a>
            <a x-on:click.prevent="modal = false" class="flex xs:inline-flex justify-center items-center h-12 px-5 text-center text-base text-white bg-white bg-opacity-20 hover:bg-opacity-30 border border-white border-opacity-20 font-semibold rounded-lg" href="#">
              <span>Allow</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>