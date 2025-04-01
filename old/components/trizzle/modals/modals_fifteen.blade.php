<div class="z-50 fixed top-0 left-0 right-0 bottom-0 flex items-center w-full h-full p-4 bg-gray-800 bg-opacity-80 overflow-y-auto" x-data="{ payment: 'visa' }">
  <div class="max-w-xl w-full mx-auto pt-6 px-6 pb-8 bg-gray-500 rounded-xl">
    <div class="flex flex-wrap items-center mb-6">
      <div class="flex items-center justify-center h-14 w-14 mb-4 sm:mb-0 bg-gray-600 rounded-xl mr-4">
        <svg width="20" height="15" viewBox="0 0 20 15" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M5 10H8C8.26522 10 8.51957 9.89464 8.70711 9.70711C8.89464 9.51957 9 9.26522 9 9C9 8.73478 8.89464 8.48043 8.70711 8.29289C8.51957 8.10536 8.26522 8 8 8H5C4.73478 8 4.48043 8.10536 4.29289 8.29289C4.10536 8.48043 4 8.73478 4 9C4 9.26522 4.10536 9.51957 4.29289 9.70711C4.48043 9.89464 4.73478 10 5 10ZM17 0H3C2.20435 0 1.44129 0.316071 0.87868 0.87868C0.316071 1.44129 0 2.20435 0 3V12C0 12.7956 0.316071 13.5587 0.87868 14.1213C1.44129 14.6839 2.20435 15 3 15H17C17.7956 15 18.5587 14.6839 19.1213 14.1213C19.6839 13.5587 20 12.7956 20 12V3C20 2.20435 19.6839 1.44129 19.1213 0.87868C18.5587 0.316071 17.7956 0 17 0ZM18 12C18 12.2652 17.8946 12.5196 17.7071 12.7071C17.5196 12.8946 17.2652 13 17 13H3C2.73478 13 2.48043 12.8946 2.29289 12.7071C2.10536 12.5196 2 12.2652 2 12V6H18V12ZM18 4H2V3C2 2.73478 2.10536 2.48043 2.29289 2.29289C2.48043 2.10536 2.73478 2 3 2H17C17.2652 2 17.5196 2.10536 17.7071 2.29289C17.8946 2.48043 18 2.73478 18 3V4Z" fill="#194BFB"></path>
        </svg>
      </div>
      <div class="w-full sm:w-auto">
        <h4 class="text-xl text-gray-100 leading-6 font-semibold">Change your payment account</h4>
        <span class="text-xs text-gray-300 font-semibold">Update your plan payment details</span>
      </div>
    </div>
    <div class="relative mb-4 bg-gray-600 border-2 border-blue-500 rounded-xl border-transparent cursor-pointer" :class="{'border-blue-500': payment == 'visa'}" x-on:click="payment = 'visa'">
      <div class="absolute top-0 right-0 m-6 w-6 h-6">
        <input type="checkbox">
        <div class="absolute top-0 left-0 -ml-1 flex items-center justify-center w-6 h-6 rounded-full" :class="payment == 'visa' ? 'bg-blue-500' : 'bg-gray-600 border border-gray-400'">
          <svg x-show="payment == 'visa'" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.473 4.80657C12.411 4.74409 12.3373 4.69449 12.256 4.66065C12.1748 4.6268 12.0876 4.60938 11.9996 4.60938C11.9116 4.60938 11.8245 4.6268 11.7433 4.66065C11.662 4.69449 11.5883 4.74409 11.5263 4.80657L6.55964 9.77991L4.47297 7.68657C4.40863 7.62441 4.33267 7.57554 4.24943 7.54274C4.16619 7.50993 4.07731 7.49385 3.98786 7.49539C3.8984 7.49694 3.81013 7.51609 3.72808 7.55176C3.64602 7.58742 3.5718 7.63889 3.50964 7.70324C3.44748 7.76759 3.39861 7.84355 3.3658 7.92679C3.333 8.01002 3.31691 8.09891 3.31846 8.18836C3.32001 8.27781 3.33916 8.36609 3.37482 8.44814C3.41049 8.53019 3.46196 8.60441 3.52631 8.66657L6.08631 11.2266C6.14828 11.2891 6.22202 11.3387 6.30326 11.3725C6.3845 11.4063 6.47163 11.4238 6.55964 11.4238C6.64765 11.4238 6.73479 11.4063 6.81603 11.3725C6.89727 11.3387 6.971 11.2891 7.03297 11.2266L12.473 5.78657C12.5406 5.72415 12.5946 5.64838 12.6316 5.56404C12.6685 5.47971 12.6876 5.38864 12.6876 5.29657C12.6876 5.20451 12.6685 5.11344 12.6316 5.0291C12.5946 4.94477 12.5406 4.869 12.473 4.80657Z" fill="white"></path>
          </svg>
        </div>
      </div>
      <div class="pt-6 px-6 pb-5">
        <div class="flex flex-wrap items-start">
          <img class="mr-4" src="trizzle-assets/logos/visa-card-white-logo.png" alt="">
          <div class="w-full sm:w-auto">
            <h5 class="text-sm font-semibold leading-5 text-gray-300">Visa ending in 1234</h5>
            <span class="block text-xs font-medium text-gray-300 mb-3">Expiry 10/2025</span>
            <div><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Set as default</a><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Edit</a></div>
          </div>
        </div>
      </div>
    </div>
    <div class="relative mb-4 bg-gray-600 border-2 border-transparent rounded-xl cursor-pointer" :class="{'border-blue-500': payment == 'mastercard'}" x-on:click="payment = 'mastercard'">
        <div class="absolute top-0 right-0 m-6 w-6 h-6">
            <input type="checkbox">
            <div class="absolute top-0 left-0 -ml-1 flex items-center justify-center w-6 h-6 rounded-full" :class="payment == 'mastercard' ? 'bg-blue-500' : 'bg-gray-600 border border-gray-400'">
              <svg x-show="payment == 'mastercard'" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.473 4.80657C12.411 4.74409 12.3373 4.69449 12.256 4.66065C12.1748 4.6268 12.0876 4.60938 11.9996 4.60938C11.9116 4.60938 11.8245 4.6268 11.7433 4.66065C11.662 4.69449 11.5883 4.74409 11.5263 4.80657L6.55964 9.77991L4.47297 7.68657C4.40863 7.62441 4.33267 7.57554 4.24943 7.54274C4.16619 7.50993 4.07731 7.49385 3.98786 7.49539C3.8984 7.49694 3.81013 7.51609 3.72808 7.55176C3.64602 7.58742 3.5718 7.63889 3.50964 7.70324C3.44748 7.76759 3.39861 7.84355 3.3658 7.92679C3.333 8.01002 3.31691 8.09891 3.31846 8.18836C3.32001 8.27781 3.33916 8.36609 3.37482 8.44814C3.41049 8.53019 3.46196 8.60441 3.52631 8.66657L6.08631 11.2266C6.14828 11.2891 6.22202 11.3387 6.30326 11.3725C6.3845 11.4063 6.47163 11.4238 6.55964 11.4238C6.64765 11.4238 6.73479 11.4063 6.81603 11.3725C6.89727 11.3387 6.971 11.2891 7.03297 11.2266L12.473 5.78657C12.5406 5.72415 12.5946 5.64838 12.6316 5.56404C12.6685 5.47971 12.6876 5.38864 12.6876 5.29657C12.6876 5.20451 12.6685 5.11344 12.6316 5.0291C12.5946 4.94477 12.5406 4.869 12.473 4.80657Z" fill="white"></path>
              </svg>
            </div>
          </div>
      <div class="pt-6 px-6 pb-5">
        <div class="flex flex-wrap items-start">
          <img class="mr-4 mb-1" src="trizzle-assets/logos/paypal-logo-white.png" alt="">
          <div class="w-full sm:w-auto">
            <h5 class="text-sm font-semibold leading-5 text-gray-300">Mastercard ending in 1234</h5>
            <span class="block text-xs font-medium text-gray-300 mb-3">Expiry 10/2025</span>
            <div><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Set as default</a><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Edit</a></div>
          </div>
        </div>
      </div>
    </div>
    <div class="relative mb-6 bg-gray-600 rounded-xl border-2 border-transparent cursor-pointer" :class="{'border-blue-500': payment == 'paypal'}" x-on:click="payment = 'paypal'">
      <div class="absolute top-0 right-0 m-6 w-6 h-6">
        <input type="checkbox">
        <div class="absolute top-0 left-0 -ml-1 flex items-center justify-center w-6 h-6 rounded-full" :class="payment == 'paypal' ? 'bg-blue-500' : 'bg-gray-600 border border-gray-400'">
            <svg x-show="payment == 'paypal'" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.473 4.80657C12.411 4.74409 12.3373 4.69449 12.256 4.66065C12.1748 4.6268 12.0876 4.60938 11.9996 4.60938C11.9116 4.60938 11.8245 4.6268 11.7433 4.66065C11.662 4.69449 11.5883 4.74409 11.5263 4.80657L6.55964 9.77991L4.47297 7.68657C4.40863 7.62441 4.33267 7.57554 4.24943 7.54274C4.16619 7.50993 4.07731 7.49385 3.98786 7.49539C3.8984 7.49694 3.81013 7.51609 3.72808 7.55176C3.64602 7.58742 3.5718 7.63889 3.50964 7.70324C3.44748 7.76759 3.39861 7.84355 3.3658 7.92679C3.333 8.01002 3.31691 8.09891 3.31846 8.18836C3.32001 8.27781 3.33916 8.36609 3.37482 8.44814C3.41049 8.53019 3.46196 8.60441 3.52631 8.66657L6.08631 11.2266C6.14828 11.2891 6.22202 11.3387 6.30326 11.3725C6.3845 11.4063 6.47163 11.4238 6.55964 11.4238C6.64765 11.4238 6.73479 11.4063 6.81603 11.3725C6.89727 11.3387 6.971 11.2891 7.03297 11.2266L12.473 5.78657C12.5406 5.72415 12.5946 5.64838 12.6316 5.56404C12.6685 5.47971 12.6876 5.38864 12.6876 5.29657C12.6876 5.20451 12.6685 5.11344 12.6316 5.0291C12.5946 4.94477 12.5406 4.869 12.473 4.80657Z" fill="white"></path>
            </svg>
        </div>
      </div>
      <div class="pt-6 px-6 pb-5">
        <div class="flex flex-wrap items-start">
          <img class="mr-4 mb-1" src="trizzle-assets/logos/mastercard-logo-white.png" alt="">
          <div class="w-full sm:w-auto">
            <h5 class="text-sm font-semibold leading-5 text-gray-300">Visa ending in 1234</h5>
            <span class="block text-xs font-medium text-gray-300 mb-3">Expiry 10/2025</span>
            <div><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Set as default</a><a class="inline-block py-1 px-2 mr-3 text-xs font-semibold text-gray-300 bg-gray-500 hover:bg-gray-700 rounded-lg" href="#">Edit</a></div>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -mx-3">
      <div class="w-full sm:w-1/2 px-3 mb-2 sm:mb-0"><a class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-gray-200 bg-gray-600 hover:bg-gray-700 rounded-lg transition duration-200" href="#">Cancel</a></div>
      <div class="w-full sm:w-1/2 px-3"><a class="inline-block w-full py-3 px-5 text-center font-semibold leading-6 text-blue-50 bg-blue-500 hover:bg-blue-600 rounded-lg transition duration-200" href="#">Confirm</a></div>
    </div>
  </div>
</div>