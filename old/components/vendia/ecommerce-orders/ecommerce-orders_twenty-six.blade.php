<section class="py-12 md:py-24 bg-black">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-16 lg:mb-0">
        <div class="max-w-md xl:max-w-lg mx-auto">
          <div x-data="{ item: true }" :class="{ 'hidden sm:hidden': !item }" class="sm:flex py-8 items-start border-b border-blueGray-800">
            <img class="block h-26 w-20" src="vendia-assets/images/checkout/item-checkout2.png" alt="">
            <div class="flex flex-col h-full w-full mt-4 sm:mt-0 sm:pl-6">
              <div class="flex mb-4 items-start justify-between">
                <div class="mr-10">
                  <a class="inline-block mb-2 text-sm font-bold text-white" href="#">Women’s Basic Tee</a>
                  <span class="block text-sm font-bold text-white">$32.00</span>
                </div>
                <div class="flex items-center">
                  <a class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Edit</a>
                  <div class="w-px mx-5 pt-5 bg-gradient-to-t from-yellow-500 via-green-300 to-blue-500"></div>
                  <a x-on:click.prevent="item = false" class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
                </div>
              </div>
              <div class="mt-auto">
                <span class="inline-block mr-4 text-sm text-gray-400 font-medium">S</span>
                <span class="text-sm text-gray-400 font-medium">Gray</span>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden sm:hidden': !item }" class="sm:flex py-8 items-start border-b border-blueGray-800">
            <img class="block h-26 w-20" src="vendia-assets/images/checkout/item-checkout1.png" alt="">
            <div class="flex flex-col h-full w-full mt-4 sm:mt-0 sm:pl-6">
              <div class="flex mb-4 items-start justify-between">
                <div class="mr-10">
                  <a class="inline-block mb-2 text-sm font-bold text-white" href="#">Women’s Artwork Tee</a>
                  <span class="block text-sm font-bold text-white">$36.00</span>
                </div>
                <div class="flex items-center">
                  <a class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Edit</a>
                  <div class="w-px mx-5 pt-5 bg-gradient-to-t from-yellow-500 via-green-300 to-blue-500"></div>
                  <a x-on:click.prevent="item = false" class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
                </div>
              </div>
              <div class="mt-auto">
                <span class="inline-block mr-4 text-sm text-gray-400 font-medium">S</span>
                <span class="text-sm text-gray-400 font-medium">Peach</span>
              </div>
            </div>
          </div>
          <div x-data="{ item: true }" :class="{ 'hidden sm:hidden': !item }" class="sm:flex py-8 items-start border-b border-blueGray-800">
            <img class="block h-26 w-20" src="vendia-assets/images/checkout/item-checkout3.png" alt="">
            <div class="flex flex-col h-full w-full mt-4 sm:mt-0 sm:pl-6">
              <div class="flex mb-4 items-start justify-between">
                <div class="mr-10">
                  <a class="inline-block mb-2 text-sm font-bold text-white" href="#">Men’s Artwork Tee</a>
                  <span class="block text-sm font-bold text-white">$32.00</span>
                </div>
                <div class="flex items-center">
                  <a class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Edit</a>
                  <div class="w-px mx-5 pt-5 bg-gradient-to-t from-yellow-500 via-green-300 to-blue-500"></div>
                  <a x-on:click.prevent="item = false" class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-gray-400 via-gray-400 to-gray-400 hover:from-yellow-400 hover:via-green-300 hover:to-blue-500" href="#">Remove</a>
                </div>
              </div>
              <div class="mt-auto">
                <span class="inline-block mr-4 text-sm text-gray-400 font-medium">L</span>
                <span class="text-sm text-gray-400 font-medium">Forest</span>
              </div>
            </div>
          </div>
          <div class="pt-8">
            <div class="flex mb-6 items-center justify-between">
              <span class="text-sm font-medium text-gray-400">Subtotal</span>
              <span class="text-sm font-medium text-white">$104.00</span>
            </div>
            <div class="flex mb-6 items-center justify-between">
              <span class="text-sm font-medium text-gray-400">Shipping</span>
              <span class="text-sm font-medium text-white">$8.32</span>
            </div>
            <div class="flex mb-6 items-center justify-between">
              <span class="text-sm font-medium text-gray-400">Taxes</span>
              <span class="text-sm font-medium text-white">$14.00</span>
            </div>
            <div class="flex pt-6 items-center justify-between border-t border-blueGray-800">
              <span class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-green-300 to-blue-500">Total</span>
              <span class="text-sm font-bold text-transparent bg-clip-text bg-gradient-to-r from-yellow-400 via-green-300 to-blue-500">$126.32</span>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div class="max-w-md xl:max-w-lg mx-auto">
          <a class="relative group inline-block mb-6 h-10 w-full px-4 py-2 text-center font-bold text-black transition duration-200 overflow-hidden" href="#">
            <div class="absolute top-0 left-0 w-full h-24 transform -translate-y-8 group-hover:-translate-y-1 transition duration-500 bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500"></div>
            <div class="relative flex items-center justify-center">
              <svg width="13" height="16" viewBox="0 0 13 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.3757 11.6974C12.1571 12.2071 11.8869 12.6932 11.5694 13.1481C11.1454 13.7538 10.7971 14.1724 10.5302 14.4053C10.1156 14.786 9.67015 14.9818 9.19395 14.9929C8.85279 14.9929 8.44055 14.8957 7.9604 14.6983C7.47867 14.5017 7.03643 14.4053 6.6313 14.4053C6.20722 14.4053 5.75234 14.5017 5.26508 14.6983C4.77861 14.8957 4.38533 14.9992 4.08444 15.0087C3.62877 15.0284 3.1731 14.8278 2.71901 14.4053C2.42919 14.1526 2.0667 13.7183 1.63157 13.1039C1.16563 12.4492 0.782615 11.6871 0.48252 10.8208C0.161103 9.88338 0 8.97677 0 8.0986C0 7.09329 0.217174 6.22538 0.652311 5.49884C0.981426 4.92824 1.45194 4.45201 2.01853 4.11603C2.57723 3.78093 3.21503 3.60049 3.86648 3.59324C4.22975 3.59324 4.70596 3.70538 5.29588 3.9265C5.8858 4.14762 6.26487 4.25976 6.42992 4.25976C6.5547 4.25976 6.97404 4.12788 7.68795 3.86648C8.36158 3.62404 8.93018 3.52374 9.39612 3.56323C10.6597 3.6651 11.6081 4.16263 12.2391 5.05975C11.1098 5.74444 10.5515 6.70237 10.5625 7.93197C10.572 8.8899 10.9203 9.68674 11.6026 10.3193C11.9043 10.608 12.2562 10.839 12.6411 11.0008C12.5574 11.2433 12.4689 11.4747 12.3757 11.6974ZM9.47983 0.300884C9.47983 1.05112 9.205 1.75239 8.65931 2.40076C7.9991 3.17153 7.20148 3.61772 6.33673 3.54743C6.32542 3.45309 6.31988 3.35815 6.32015 3.26313C6.32015 2.54212 6.63288 1.77135 7.19121 1.14036C7.46919 0.821311 7.82299 0.555175 8.25181 0.343529C8.67984 0.135043 9.08418 0.0197431 9.46482 0C9.47509 0.101084 9.47983 0.201379 9.47983 0.300884Z" fill="black"></path>
              </svg>
              <span class="ml-2">Pay</span>
            </div>
          </a>
          <div class="flex mb-12 items-center">
            <div class="bg-gray-900 w-full h-px"></div>
            <span class="mx-3 text-sm font-bold text-gray-400">or</span>
            <div class="bg-gray-900 w-full h-px"></div>
          </div>
          <h6 class="font-bold text-white mb-6">Contact information</h6>
          <div class="mb-6">
            <label class="block mb-2 text-gray-200 text-sm font-medium" for="">Email Address</label>
            <input class="h-10 w-full px-4 py-2 text-sm text-gray-400 border border-blueGray-800 bg-transparent outline-none" type="email">
          </div>
          <div class="mb-8">
            <label class="block mb-2 text-gray-200 text-sm font-medium" for="">Phone number</label>
            <input class="h-10 w-full px-4 py-2 text-sm text-gray-400 border border-blueGray-800 bg-transparent outline-none" type="text">
          </div>
          <div class="form-check mb-8">
            <input type="checkbox" value="" id="checkout-gradient-checkbox1-3">
            <label class="ml-1 text-sm text-white font-normal" for="checkout-gradient-checkbox1-3">I have read the terms and conditions and agree to the sale of my personal information to the highest bidder.</label>
          </div>
          <a class="block mb-12 px-4 py-2 text-sm text-center font-bold text-white bg-blueGray-800 hover:bg-blueGray-900 transition duration-200" href="#">Continue</a>
          <div class="pt-8 mb-8 border-t border-blueGray-800">
            <button class="block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-white hover:from-yellow-400 hover:via-green-300 hover:to-blue-500">Payment details</button>
          </div>
          <div class="pt-8 mb-8 border-t border-blueGray-800">
            <button class="block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-white hover:from-yellow-400 hover:via-green-300 hover:to-blue-500">Shipping address</button>
          </div>
          <div class="pt-8 mb-8 border-t border-blueGray-800">
            <button class="block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-white hover:from-yellow-400 hover:via-green-300 hover:to-blue-500">Billing address</button>
          </div>
          <div class="pt-8 mb-8 border-t border-blueGray-800">
            <button class="block font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-white hover:from-yellow-400 hover:via-green-300 hover:to-blue-500">Review</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>