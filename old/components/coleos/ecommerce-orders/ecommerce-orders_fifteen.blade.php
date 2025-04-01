<section class="relative bg-white overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="py-24">
      <h1 class="text-rhino-700 font-semibold text-4xl mb-8 font-heading">Checkout</h1>
      <div class="flex flex-wrap">
        <div class="px-4 w-full lg:w-7/12">
          <div class="p-6 rounded-xl border border-coolGray-200 mb-6" x-data="{ accordion: true }">
            <div class="flex items-center justify-between gap-4 flex-wrap">
              <h2 class="text-rhino-700 text-xl font-semibold font-heading">Delivery</h2>
              <button x-on:click="accordion = !accordion">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M12.2725 16.0001C12.1769 16.0002 12.0822 15.9814 11.9938 15.9448C11.9055 15.9082 11.8253 15.8545 11.7578 15.7868L6.21328 10.2427C6.07678 10.1062 6.00009 9.92102 6.00009 9.72797C6.00009 9.53492 6.07678 9.34978 6.21329 9.21328C6.3498 9.07677 6.53494 9.00008 6.72799 9.00008C6.92104 9.00008 7.10618 9.07677 7.24268 9.21328L12.2725 14.2427L17.3022 9.21326C17.4387 9.07675 17.6239 9.00006 17.8169 9.00006C18.01 9.00006 18.1951 9.07675 18.3316 9.21325C18.4681 9.34976 18.5448 9.5349 18.5448 9.72795C18.5448 9.921 18.4681 10.1061 18.3316 10.2426L12.7871 15.7868C12.7196 15.8545 12.6394 15.9082 12.5511 15.9448C12.4628 15.9814 12.3681 16.0002 12.2725 16.0001Z" fill="#1F2937"></path>
                    </svg>
                </span>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mb-6 mt-8">
                  <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput1">Email Address</label>
                  <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput1" type="text" placeholder="Enter">
                </div>
                <div class="mb-6">
                  <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput2">First name</label>
                  <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput2" type="text" placeholder="Enter">
                </div>
                <div class="mb-6">
                  <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput3">Last name</label>
                  <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput3" type="text" placeholder="Enter">
                </div>
                <div class="mb-6">
                  <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput4">Street Address</label>
                  <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400 mb-3" id="textInput4" type="text">
                  <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput5" type="text">
                </div>
                <div class="mb-6 flex flex-wrap gap-4">
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="">Country</label>
                    <select class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400">
                      <option value="">United States</option>
                      <option value="">United States</option>
                      <option value="">United States</option>
                    </select>
                  </div>
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="">State</label>
                    <select class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400">
                      <option value="">California</option>
                      <option value="">California</option>
                      <option value="">California</option>
                    </select>
                  </div>
                </div>
                <div class="mb-6 flex flex-wrap gap-4">
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="">City</label>
                    <select class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400">
                      <option value="">Los Angeles</option>
                      <option value="">Los Angeles</option>
                      <option value="">Los Angeles</option>
                    </select>
                  </div>
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput6">Zip/postal code</label>
                    <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput6" type="text">
                  </div>
                </div>
                <div class="mb-6 flex flex-wrap gap-4">
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput7">Company</label>
                    <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput7" type="text">
                  </div>
                  <div class="flex-1">
                    <label class="block mb-2 text-coolGray-700 font-medium text-sm" for="textInput8">Phone Number</label>
                    <input class="w-full py-3 px-4 rounded-sm border border-coolGray-200 outline-none focus:ring-1 ring-indigo-400" id="textInput8" type="text">
                  </div>
                </div>
            </div>
          </div>
          <div class="p-6 rounded-xl border border-coolGray-200 mb-6" x-data="{ accordion: false }">
            <div class="flex items-center justify-between gap-4 flex-wrap">
              <h2 class="text-rhino-700 text-xl font-semibold font-heading">Payment</h2>
              <button x-on:click="accordion = !accordion">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M12.2725 16.0001C12.1769 16.0002 12.0822 15.9814 11.9938 15.9448C11.9055 15.9082 11.8253 15.8545 11.7578 15.7868L6.21328 10.2427C6.07678 10.1062 6.00009 9.92102 6.00009 9.72797C6.00009 9.53492 6.07678 9.34978 6.21329 9.21328C6.3498 9.07677 6.53494 9.00008 6.72799 9.00008C6.92104 9.00008 7.10618 9.07677 7.24268 9.21328L12.2725 14.2427L17.3022 9.21326C17.4387 9.07675 17.6239 9.00006 17.8169 9.00006C18.01 9.00006 18.1951 9.07675 18.3316 9.21325C18.4681 9.34976 18.5448 9.5349 18.5448 9.72795C18.5448 9.921 18.4681 10.1061 18.3316 10.2426L12.7871 15.7868C12.7196 15.8545 12.6394 15.9082 12.5511 15.9448C12.4628 15.9814 12.3681 16.0002 12.2725 16.0001Z" fill="#1F2937"></path>
                    </svg>
                </span>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-sm lg:text-lg text-rhino-300 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales.</p>
            </div>
          </div>
          <div class="p-6 rounded-xl border border-coolGray-200 mb-6" x-data="{ accordion: false }">
            <div class="flex items-center justify-between gap-4 flex-wrap">
              <h2 class="text-rhino-700 text-xl font-semibold font-heading">Confirm</h2>
              <button x-on:click="accordion = !accordion">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M12.2725 16.0001C12.1769 16.0002 12.0822 15.9814 11.9938 15.9448C11.9055 15.9082 11.8253 15.8545 11.7578 15.7868L6.21328 10.2427C6.07678 10.1062 6.00009 9.92102 6.00009 9.72797C6.00009 9.53492 6.07678 9.34978 6.21329 9.21328C6.3498 9.07677 6.53494 9.00008 6.72799 9.00008C6.92104 9.00008 7.10618 9.07677 7.24268 9.21328L12.2725 14.2427L17.3022 9.21326C17.4387 9.07675 17.6239 9.00006 17.8169 9.00006C18.01 9.00006 18.1951 9.07675 18.3316 9.21325C18.4681 9.34976 18.5448 9.5349 18.5448 9.72795C18.5448 9.921 18.4681 10.1061 18.3316 10.2426L12.7871 15.7868C12.7196 15.8545 12.6394 15.9082 12.5511 15.9448C12.4628 15.9814 12.3681 16.0002 12.2725 16.0001Z" fill="#1F2937"></path>
                    </svg>
                </span>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-sm lg:text-lg text-rhino-300 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales.</p>
            </div>
          </div>
          <div class="p-6 rounded-xl border border-coolGray-200 mb-6" x-data="{ accordion: false }">
            <div class="flex items-center justify-between gap-4 flex-wrap">
              <h2 class="text-rhino-700 text-xl font-semibold font-heading">Summary</h2>
              <button x-on:click="accordion = !accordion">
                <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                      <path d="M12.2725 16.0001C12.1769 16.0002 12.0822 15.9814 11.9938 15.9448C11.9055 15.9082 11.8253 15.8545 11.7578 15.7868L6.21328 10.2427C6.07678 10.1062 6.00009 9.92102 6.00009 9.72797C6.00009 9.53492 6.07678 9.34978 6.21329 9.21328C6.3498 9.07677 6.53494 9.00008 6.72799 9.00008C6.92104 9.00008 7.10618 9.07677 7.24268 9.21328L12.2725 14.2427L17.3022 9.21326C17.4387 9.07675 17.6239 9.00006 17.8169 9.00006C18.01 9.00006 18.1951 9.07675 18.3316 9.21325C18.4681 9.34976 18.5448 9.5349 18.5448 9.72795C18.5448 9.921 18.4681 10.1061 18.3316 10.2426L12.7871 15.7868C12.7196 15.8545 12.6394 15.9082 12.5511 15.9448C12.4628 15.9814 12.3681 16.0002 12.2725 16.0001Z" fill="#1F2937"></path>
                    </svg>
                </span>
              </button>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-sm lg:text-lg text-rhino-300 max-w-xl mt-4">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales.</p>
            </div>
          </div>
        </div>
        <div class="px-4 w-full lg:w-5/12">
          <div class="p-6 rounded-xl border border-coolGray-200">
            <h2 class="text-rhino-700 text-xl font-semibold mb-6 font-heading">Order Summary</h2>
            <div class="flex justify-between py-3 px-4 rounded-sm mb-2 border-b border-coolGray-200 pb-4">
              <p class="uppercase text-xs font-bold text-rhino-300">Card subtotal</p>
              <p class="text-rhino-800 text-xs font-bold">$199.00</p>
            </div>
            <div class="flex justify-between py-3 px-4 rounded-sm mb-2 border-b border-coolGray-200 pb-4">
              <p class="uppercase text-xs font-bold text-rhino-300">Shipping</p>
              <p class="text-rhino-800 text-xs font-bold">$10.00</p>
            </div>
            <div class="flex justify-between py-3 px-4 mb-8 border-b border-coolGray-200 pb-4">
              <div class="uppercase bg-orange-500 rounded-xl py-1 px-3 text-white text-xs font-bold tracking-widest">Discount</div>
              <p class="text-orange-500 text-xs font-bold">20%</p>
            </div>
            <div class="flex justify-between items-center flex-wrap gap-4 mb-8">
              <h2 class="text-coolGray-800 text-lg font-semibold">Total</h2>
              <p class="text-purple-500 text-lg font-semibold">$167.20</p>
            </div>
            <a class="inline-block w-full px-3 py-4 rounded-sm text-center text-white text-sm font-medium bg-purple-500 hover:bg-purple-600 transition duration-200" href="#">Go to Payment</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>