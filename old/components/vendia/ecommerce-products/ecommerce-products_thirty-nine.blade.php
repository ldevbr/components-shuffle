<section x-data="{ showContent: false }" class="py-12 md:pt-16 md:pb-20 bg-black">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap mb-14 -mx-4 items-center">
      <div class="w-full sm:w-1/2 xl:w-3/5 mb-6 sm:mb-0 px-4">
        <h1 class="font-heading font-bold text-4xl text-white">Shop by Category</h1>
      </div>
      <div class="w-full sm:w-1/2 xl:w-auto ml-auto sm:text-right px-4">
        <a x-on:click.prevent="showContent = true" class="inline-flex items-center font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 hover:via-yellow-200" href="#">
          <span class="mr-2">Browse all categories</span>
          <svg width="11" height="10" viewBox="0 0 11 10" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2.95645 0.757299L9.55611 0.757299M9.55611 0.757299L9.55611 7.35696M9.55611 0.757299L1.07083 9.24258" stroke="url(#paint0_linear_2705_991)" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            <defs><linearGradient id="paint0_linear_2705_991" x1="-2.229" y1="5.94275" x2="12.1075" y2="1.59138" gradientUnits="userSpaceOnUse"><stop stop-color="#FBFF25"><stop offset="0.21875" stop-color="#E7E542"><stop offset="0.453125" stop-color="#AAEA5E"><stop offset="0.697917" stop-color="#51D9C6"><stop offset="1" stop-color="#4AA8FF"></stop></stop></stop></stop></stop></linearGradient></defs>
          </svg>
        </a>
      </div>
    </div>
    <div class="flex flex-wrap -mb-8 -mx-4">
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">New Arrivals</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover object-top" src="vendia-assets/images/category/shop-pet-items5.png" alt="">
        </a>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Pet Dress</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover object-top" src="vendia-assets/images/category/shop-pet-items4.png" alt="">
        </a>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Pet Furnitures</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover" src="vendia-assets/images/category/shop-pet-items3.png" alt="">
        </a>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Pet Foods</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover" src="vendia-assets/images/category/shop-pet-items2.png" alt="">
        </a>
      </div>
      <div class="w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Pet Toys</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover" src="vendia-assets/images/category/shop-pet-items1.png" alt="">
        </a>
      </div>
      <div :class="{ 'hidden': !showContent }" class="hidden w-full sm:w-1/2 md:w-1/3 lg:w-1/3 xl:w-1/5 mb-8 px-4">
        <a class="group block relative" href="#">
          <div class="absolute bottom-0 left-0 p-4 w-full">
            <div class="text-center">
              <span class="inline-block font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 group-hover:via-yellow-200">Pet Toys</span>
            </div>
          </div>
          <img class="block w-full h-88 object-cover" src="vendia-assets/images/category/shop-pet-items1.png" alt="">
        </a>
      </div>
    </div>
  </div>
</section>