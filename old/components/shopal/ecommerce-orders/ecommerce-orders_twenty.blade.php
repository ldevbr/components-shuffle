<section class="py-20 bg-gray-900">
  <div class="container px-4 mx-auto">
    <div class="max-w-xl lg:max-w-6xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-2/3 px-4 mb-12 lg:mb-0">
          <div class="mb-4 bg-white rounded-md shadow" x-data="{ accordion: true }">
            <div class="py-6 px-6 w-full bg-transparent">
                <div class="flex items-center justify-between cursor-pointer" x-on:click="accordion = !accordion">
                    <h3 class="text-base font-bold">Delivery</h3>
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.9465 0.453369H4.79316H1.05317C0.413166 0.453369 0.0931657 1.2267 0.546499 1.68004L3.99983 5.13337C4.55317 5.6867 5.45317 5.6867 6.0065 5.13337L7.31983 3.82004L9.45983 1.68004C9.9065 1.2267 9.5865 0.453369 8.9465 0.453369Z" fill="black"></path>
                        </svg>    
                    </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="px-6 py-6">
                      <form action="">
                        <div class="flex flex-wrap -mx-4 mb-6">
                          <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
                            <label class="block text-sm font-bold mb-2" for="">First Name</label>
                            <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                          </div>
                          <div class="w-full md:w-1/2 px-4">
                            <label class="block text-sm font-bold mb-2" for="">Last Name</label>
                            <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                          </div>
                        </div>
                        <div class="mb-6">
                          <label class="block text-sm font-bold mb-2" for="">Company Name</label>
                          <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                        </div>
                        <div class="flex flex-wrap -mx-3 mb-6">
                          <div class="w-full md:w-2/5 px-3 mb-6 md:mb-0">
                            <label class="block text-sm font-bold mb-2" for="">Country/Region</label>
                            <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                          </div>
                          <div class="w-full md:w-2/5 px-3 mb-6 md:mb-0">
                            <label class="block text-sm font-bold mb-2" for="">City</label>
                            <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                          </div>
                          <div class="w-full md:w-1/5 px-3">
                            <label class="block text-sm font-bold mb-2" for="">Zip Code</label>
                            <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text">
                          </div>
                        </div>
                        <div class="mb-6">
                          <label class="block text-sm font-bold mb-2" for="">Street Address</label>
                          <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                        </div>
                        <div>
                          <label class="block text-sm font-bold mb-2" for="">Phone</label>
                          <input class="w-full h-12 py-3 px-4 text-sm placeholder-black font-bold border-2 border-black rounded-md focus:outline-indigo" type="text" placeholder="Lorem Ipsum dolor sit amet">
                        </div>
                      </form>
                    </div>
                </div>
            </div>
          </div>
          <div class="mb-4 bg-white rounded-md shadow" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="py-6 px-6 w-full bg-transparent cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold">Payment</h3>
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8.9465 0.453369H4.79316H1.05317C0.413166 0.453369 0.0931657 1.2267 0.546499 1.68004L3.99983 5.13337C4.55317 5.6867 5.45317 5.6867 6.0065 5.13337L7.31983 3.82004L9.45983 1.68004C9.9065 1.2267 9.5865 0.453369 8.9465 0.453369Z" fill="black"></path>
                        </svg>
                    </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="max-w-xl mt-2 text-lg tracking-tight">Pretium ac auctor quis urna orci feugiat. Vulputate tellus velit tellus orci auctor vel nulla facilisi ut. Dummy conten amazing Ante nunc risus viverra vivamus.</p>
                </div>
            </div>
          </div>
          <div class="mb-4 bg-white rounded-md shadow" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="py-6 px-6 w-full bg-transparent cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold">Confirm</h3>
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8.9465 0.453369H4.79316H1.05317C0.413166 0.453369 0.0931657 1.2267 0.546499 1.68004L3.99983 5.13337C4.55317 5.6867 5.45317 5.6867 6.0065 5.13337L7.31983 3.82004L9.45983 1.68004C9.9065 1.2267 9.5865 0.453369 8.9465 0.453369Z" fill="black"></path>
                        </svg>
                    </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="max-w-xl mt-2 text-lg tracking-tight">Pretium ac auctor quis urna orci feugiat. Vulputate tellus velit tellus orci auctor vel nulla facilisi ut. Dummy conten amazing Ante nunc risus viverra vivamus.</p>
                </div>
            </div>
          </div>
          <div class="mb-4 bg-white rounded-md shadow" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="py-6 px-6 w-full bg-transparent cursor-pointer">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold">Summary</h3>
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="10" height="6" viewBox="0 0 10 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M8.9465 0.453369H4.79316H1.05317C0.413166 0.453369 0.0931657 1.2267 0.546499 1.68004L3.99983 5.13337C4.55317 5.6867 5.45317 5.6867 6.0065 5.13337L7.31983 3.82004L9.45983 1.68004C9.9065 1.2267 9.5865 0.453369 8.9465 0.453369Z" fill="black"></path>
                        </svg>
                    </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="max-w-xl mt-2 text-lg tracking-tight">Pretium ac auctor quis urna orci feugiat. Vulputate tellus velit tellus orci auctor vel nulla facilisi ut. Dummy conten amazing Ante nunc risus viverra vivamus.</p>
                </div>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="bg-green-500 border-b-2 border-black rounded-md shadow">
            <div class="pt-8 pb-6 px-6 border-b-2 border-black">
              <h4 class="font-bold mb-3">ORDER SUMMARY</h4>
              <p class="text-sm font-bold mb-5">Shipping and additional costs are calculated based on values you have entered.</p>
              <div class="mb-6 border-2 border-black bg-white rounded-md">
                <div class="relative flex px-5 pt-5 pb-6 items-center justify-between">
                  <span class="text-sm font-bold">Order Subtotal</span>
                  <span class="text-sm font-black">$390.00</span>
                  <div class="absolute bottom-0 left-0 py-px bg-black w-11/12"></div>
                </div>
                <div class="relative flex px-5 pt-5 pb-6 items-center justify-between">
                  <span class="text-sm font-bold">Shipping and handling</span>
                  <span class="text-sm font-black">$10.00</span>
                  <div class="absolute bottom-0 left-1/2 transform -translate-x-1/2 py-px bg-black w-10/12"></div>
                </div>
                <div class="relative flex px-5 pt-5 pb-6 items-center justify-between">
                  <span class="text-sm font-bold">Tax</span>
                  <span class="text-sm font-black">$0.00</span>
                  <div class="absolute bottom-0 left-0 py-px bg-black w-full"></div>
                </div>
                <div class="flex px-5 py-5 items-center justify-between">
                  <span class="text-lg font-bold">Total</span>
                  <span class="text-lg font-black text-green-600">$400.00</span>
                </div>
              </div>
              <button class="group relative inline-block h-12 w-full bg-blueGray-900 rounded-md">
                <div class="absolute top-0 left-0 transform -translate-y-1 -translate-x-1 w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                  <div class="flex h-full w-full items-center justify-center bg-black hover:bg-indigo-500 border-2 border-black rounded-md transition duration-300">
                    <span class="text-base font-black text-white">Place Order</span>
                  </div>
                </div>
              </button>
            </div>
            <div class="p-6">
              <label class="block text-sm font-bold mb-2" for="">Enter Promo Code</label>
              <div class="relative flex items-center">
                <input class="h-12 w-full py-3 pl-4 pr-24 text-sm font-bold outline-none placeholder-black border-2 border-black rounded-md" type="text" placeholder="EASDDGFHGE5423">
                <button class="group -ml-20 relative inline-block h-8 w-17 bg-black rounded-md" type="submit">
                  <div class="absolute top-0 left-0 transform -translate-y-px -translate-x-px w-full h-full group-hover:translate-y-0 group-hover:translate-x-0 transition duration-300">
                    <div class="flex h-full w-full items-center justify-center bg-orange-500 border-2 border-black rounded-md">
                      <span class="uppercase text-sm font-black text-black">Submit</span>
                    </div>
                  </div>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>