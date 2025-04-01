<section class="py-12 md:py-20 bg-coolGray-50">
  <div class="container mx-auto px-4">
    <div class="max-w-xl mx-auto lg:max-w-none">
      <h1 class="font-heading text-6xl sm:text-8xl md:text-10xl tracking-tighter mb-20">Get started quickly</h1>
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/2 px-4 mb-12 lg:mb-0">
          <div class="max-w-xl">
            <button class="group block text-left w-full py-10 px-0 border-b border-coolGray-300" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
              <div class="flex w-full justify-between items-center">
                <h5 class="text-3xl sm:text-4xl">De-risking your project</h5>
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <span class="flex-shrink-0 ml-4">
                        <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </span>
                </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <div class="max-w-lg mt-8">
                    <p class="text-xl">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its</p>
                  </div>
              </div>
            </button>
            <button class="group block text-left w-full py-10 px-0 border-b border-coolGray-300" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex w-full justify-between items-center">
                  <h5 class="text-3xl sm:text-4xl">Planning strategies</h5>
                  <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                      <span class="flex-shrink-0 ml-4">
                          <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
                    </div>
                </div>
              </button>
              <button class="group block text-left w-full py-10 px-0 border-b border-coolGray-300" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex w-full justify-between items-center">
                  <h5 class="text-3xl sm:text-4xl">Return on investment</h5>
                  <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                      <span class="flex-shrink-0 ml-4">
                          <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its</p>
                    </div>
                </div>
              </button>
              <button class="group block text-left w-full py-10 px-0 border-b border-coolGray-300" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex w-full justify-between items-center">
                  <h5 class="text-3xl sm:text-4xl">Convert traveler demand</h5>
                  <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                      <span class="flex-shrink-0 ml-4">
                          <svg width="26" height="26" viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg">
                              <path d="M19.4961 10.4346L12.9483 3.88682L6.40058 10.4346" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                              <path d="M12.9453 22.2246L12.9453 4.06996" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                          </svg>
                      </span>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <div class="max-w-lg mt-8">
                      <p class="text-xl">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its</p>
                    </div>
                </div>
              </button>
          </div>
        </div>
        <div class="w-full lg:w-1/2 px-4">
          <img class="block mx-auto lg:mr-0" src="asitrastudio-assets/features/double-features.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>