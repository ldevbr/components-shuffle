<section x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-40 fixed top-0 left-0 flex items-center justify-center w-full h-full bg-black bg-opacity-30">
  <div class="p-4 max-w-xl w-full">
    <div class="relative p-6 py-11 bg-blueGray-900 bg-opacity-30 rounded-5xl">
      <h3 class="mb-4 text-3xl font-medium text-white text-center tracking-3xl max-w-xs mx-auto">Update payment method</h3>
      <p class="mb-10 text-white text-center max-w-sm mx-auto">Update your credit card details</p>
      <div class="flex flex-wrap -m-2 mb-4">
        <div class="w-full p-2">
          <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
            <img class="absolute right-6 top-1/2 transform -translate-y-1/2" src="nightsable-assets/logos/brands/mastercard.svg" alt="">
            <input class="pl-6 pr-16 py-4 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="text" placeholder="Card number">
          </div>
        </div>
        <div class="w-full p-2">
          <div class="flex flex-wrap -m-2">
            <div class="w-full md:w-1/2 p-2">
              <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
                <input class="px-6 py-4 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="password" placeholder="Expiration">
              </div>
            </div>
            <div class="w-full md:w-1/2 p-2">
              <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
                <img class="absolute right-6 top-1/2 transform -translate-y-1/2" src="nightsable-assets/images/modals/info.svg" alt="">
                <input class="px-6 py-4 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="password" placeholder="CVV">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="flex flex-wrap -m-3">
        <span></span>
        <div class="w-full p-3"><a class="block px-14 py-4 text-center font-medium tracking-2xl border-2 border-white bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Confirm</a></div>
        <div class="w-full p-3"><a class="block text-white text-center font-medium tracking-2xl" href="#">Cancel</a></div>
      </div>
      <a x-on:click.prevent="modal = false" class="absolute top-6 right-6" href="#">
        <img src="nightsable-assets/images/modals/close-icon.png">
      </a>
    </div>
  </div>
</section>