<section class="py-16 bg-gray-100 overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -m-4">
      <div class="w-full md:w-1/2 p-4">
        <div class="flex flex-col justify-between h-full">
          <div class="flex-initial mb-10">
            <div class="md:max-w-lg">
              <h2 class="font-heading mb-6 text-4xl md:text-5xl lg:text-6xl text-gray-900 font-black tracking-tight">Frequently Asked Questions</h2>
              <p class="text-gray-500 font-bold">Lorem ipsum dolor sit amet, to the consectr adipiscing elit. Volutpat tempor to the condi mentum vitae vel purus.</p>
            </div>
          </div>
          <div class="flex-initial">
            <div class="flex flex-wrap -m-4">
              <div class="w-full p-4">
                <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 bg-white rounded-3xl cursor-pointer">
                  <div class="flex flex-wrap -m-2">
                    <div class="flex-1 p-2">
                      <h3 class="font-heading text-xl text-gray-900 font-black">How does Zanrly help you in problems?</h3>
                      <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                          <p class="text-gray-500 mt-3 font-bold">Lorem ipsum dolor sit amet, to the consectr adipiscing elit. Volutpat tempor to the condi mentum.</p>
                      </div>
                    </div>
                    <div class="w-auto p-2">
                        <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M17.9207 8.17993L11.6907 8.17993H6.08072C5.12072 8.17993 4.64073 9.33993 5.32073 10.0199L10.5007 15.1999C11.3307 16.0299 12.6807 16.0299 13.5107 15.1999L15.4807 13.2299L18.6907 10.0199C19.3607 9.33993 18.8807 8.17993 17.9207 8.17993Z" fill="#6B7280"></path>
                            </svg>
                        </span>
                    </div>
                  </div>
                </div>
              </div>
              <div class="w-full p-4">
                <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 bg-white rounded-3xl cursor-pointer">
                    <div class="flex flex-wrap -m-2">
                      <div class="flex-1 p-2">
                        <h3 class="font-heading text-xl text-gray-900 font-black">Why we are so confident about future projects?</h3>
                        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="text-gray-500 mt-3 font-bold">Lorem ipsum dolor sit amet, to the consectr adipiscing elit. Volutpat tempor to the condi mentum.</p>
                        </div>
                      </div>
                      <div class="w-auto p-2">
                          <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M17.9207 8.17993L11.6907 8.17993H6.08072C5.12072 8.17993 4.64073 9.33993 5.32073 10.0199L10.5007 15.1999C11.3307 16.0299 12.6807 16.0299 13.5107 15.1999L15.4807 13.2299L18.6907 10.0199C19.3607 9.33993 18.8807 8.17993 17.9207 8.17993Z" fill="#6B7280"></path>
                              </svg>
                          </span>
                      </div>
                    </div>
                  </div>
              </div>
              <div class="w-full p-4">
                <div x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 bg-white rounded-3xl cursor-pointer">
                    <div class="flex flex-wrap -m-2">
                      <div class="flex-1 p-2">
                        <h3 class="font-heading text-xl text-gray-900 font-black">Is it really unlimited downloads?</h3>
                        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                            <p class="text-gray-500 mt-3 font-bold">Lorem ipsum dolor sit amet, to the consectr adipiscing elit. Volutpat tempor to the condi mentum.</p>
                        </div>
                      </div>
                      <div class="w-auto p-2">
                          <span class="inline-block transform" :class="{'rotate-180': accordion, 'rotate-0': !accordion }">
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M17.9207 8.17993L11.6907 8.17993H6.08072C5.12072 8.17993 4.64073 9.33993 5.32073 10.0199L10.5007 15.1999C11.3307 16.0299 12.6807 16.0299 13.5107 15.1999L15.4807 13.2299L18.6907 10.0199C19.3607 9.33993 18.8807 8.17993 17.9207 8.17993Z" fill="#6B7280"></path>
                              </svg>
                          </span>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-4">
        <img class="mx-auto md:mr-0" src="zanrly-assets/images/faq/light.png" alt="">
      </div>
    </div>
  </div>
</section>