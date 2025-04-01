<section class="py-20 bg-black overflow-x-hidden">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap">
      <div class="w-full md:w-1/2">
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center" style="background-image: url('boldui-assets/images/placeholder2.png');">
            <div class="absolute top-0 left-0 h-full w-full bg-gray-900 opacity-50"></div>
            <img class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 h-32" src="boldui-assets/elements/ellipse-right.svg" alt="">
            <h2 class="relative text-2xl text-white uppercase font-heading">Mobile Ad</h2>
          </div>
        </div>
        <ul>
          <li>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
              <div class="flex justify-between">
                <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">1.Quick problem-solving contact</h1>
                <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                  <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
              </div>
            </button>
          </li>
          <li>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                <div class="flex justify-between">
                  <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">2. Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h1>
                  <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
          </li>
          <li>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                <div class="flex justify-between">
                  <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">3. Donec sed leo sit amet ante ornare laoreet in quis est?</h1>
                  <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
          </li>
          <li>
            <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                <div class="flex justify-between">
                  <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">4. Mauris vitae ex ut lectus cursus ornare?</h1>
                  <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
          </li>
        </ul>
      </div>
      <div class="w-full md:w-1/2">
        <div class="border">
          <div class="relative flex items-center justify-center h-52 bg-cover bg-no-repeat bg-center" style="background-image: url('boldui-assets/images/photo-women.png');">
            <div class="absolute top-0 left-0 h-full w-full bg-gray-900 opacity-50"></div>
            <img class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 h-32" src="boldui-assets/elements/ellipse-right.svg" alt="">
            <h2 class="relative text-2xl text-white uppercase font-heading">Plans</h2>
          </div>
        </div>
        <ul>
            <li>
              <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                <div class="flex justify-between">
                  <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">1.Quick problem-solving contact</h1>
                  <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                    </svg>
                  </span>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
            </li>
            <li>
              <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                  <div class="flex justify-between">
                    <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">2. Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h1>
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                  </div>
                </button>
            </li>
            <li>
              <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                  <div class="flex justify-between">
                    <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">3. Donec sed leo sit amet ante ornare laoreet in quis est?</h1>
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                  </div>
                </button>
            </li>
            <li>
              <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border text-gray-500 hover:text-gray-400">
                  <div class="flex justify-between">
                    <h1 class="text-left text-lg font-heading" :class="{ 'text-white': accordion }">4. Mauris vitae ex ut lectus cursus ornare?</h1>
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M11.4583 16.3136L11.4583 4.30359L13.5417 4.30359L13.5417 16.3136L16.6667 16.3136L12.5 20.3036L8.33334 16.3136L11.4583 16.3136Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                  <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                      <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                  </div>
                </button>
            </li>
          </ul>
      </div>
    </div>
  </div>
</section>