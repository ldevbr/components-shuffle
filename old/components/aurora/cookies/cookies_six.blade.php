<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-radial-dark-green rounded-xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="flex items-start">
            <img class="block" src="aurora-assets/cookies/cookies1.svg" alt="">
            <div class="ml-4 max-w-2xl">
              <p class="text-white">By clicking “Accept Cookies”, you agree to the storing of cookies on your device to enhance site navigation, analyze site usage, and assist in our marketing efforts.</p>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-4 text-right">
          <a x-on:click.prevent="modal = false" class="flex xs:inline-flex justify-center items-center h-12 px-5 text-center text-base text-white bg-white bg-opacity-20 hover:bg-opacity-30 border border-white border-opacity-20 font-semibold rounded-lg" href="#">
            <span>Allow Cookies</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>