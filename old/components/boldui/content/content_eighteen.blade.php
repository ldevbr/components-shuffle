<section class="py-24 bg-black overflow-x-hidden">
  <div class="container mx-auto px-4">
    <div class="max-w-2xl mx-auto">
      <ul>
        <li class="mb-6">
          <button class="block" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex justify-between items-center">
              <h1 class="text-lg text-left" :class="{ 'text-white': !accordion, 'text-yellow-500': accordion }">Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h1>
              <div class="flex-shrink-0 w-24 h-24 flex items-center justify-center bg-contain bg-no-repeat" style="background-image: url('boldui-assets/elements/ellipse.svg');">
                <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                  <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
              </div>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="pr-10 text-gray-500 text-left">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
            </div>
          </button>
        </li>
        <li class="mb-6">
            <button class="block" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex justify-between items-center">
                  <h1 class="text-lg text-left" :class="{ 'text-white': !accordion, 'text-yellow-500': accordion }">Quick problem-solving contact</h1>
                  <div class="flex-shrink-0 w-24 h-24 flex items-center justify-center bg-contain bg-no-repeat" style="background-image: url('boldui-assets/elements/ellipse.svg');">
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="pr-10 text-gray-500 text-left">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
        </li>
        <li class="mb-6">
            <button class="block" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex justify-between items-center">
                  <h1 class="text-lg text-left" :class="{ 'text-white': !accordion, 'text-yellow-500': accordion }">Donec sed leo sit amet ante ornare laoreet in quis est?</h1>
                  <div class="flex-shrink-0 w-24 h-24 flex items-center justify-center bg-contain bg-no-repeat" style="background-image: url('boldui-assets/elements/ellipse.svg');">
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="pr-10 text-gray-500 text-left">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
        </li>
        <li class="mb-6">
            <button class="block" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex justify-between items-center">
                  <h1 class="text-lg text-left" :class="{ 'text-white': !accordion, 'text-yellow-500': accordion }">Nam consequat, augue sed rutrum faucibus?</h1>
                  <div class="flex-shrink-0 w-24 h-24 flex items-center justify-center bg-contain bg-no-repeat" style="background-image: url('boldui-assets/elements/ellipse.svg');">
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="pr-10 text-gray-500 text-left">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
        </li>
        <li>
            <button class="block" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div class="flex justify-between items-center">
                  <h1 class="text-lg text-left" :class="{ 'text-white': !accordion, 'text-yellow-500': accordion }">Mauris vitae ex ut lectus cursus ornare?</h1>
                  <div class="flex-shrink-0 w-24 h-24 flex items-center justify-center bg-contain bg-no-repeat" style="background-image: url('boldui-assets/elements/ellipse.svg');">
                    <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                      <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                      </svg>
                    </span>
                  </div>
                </div>
                <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                    <p class="pr-10 text-gray-500 text-left">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
                </div>
              </button>
        </li>
      </ul>
    </div>
  </div>
</section>