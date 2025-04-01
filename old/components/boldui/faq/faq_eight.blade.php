<section class="py-20 bg-black overflow-hidden" x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <div class="max-w-md mb-16">
      <h2 class="text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
    </div>
    <div class="relative z-10 flex flex-wrap -mx-4 mb-12">
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading text-yellow-500" :class="{ 'text-yellow-500': tab == $refs.tab1.textContent, 'text-gray-500': tab != $refs.tab1.textContent }">General</span>
        </a>
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading" :class="{ 'text-yellow-500': tab == $refs.tab2.textContent, 'text-gray-500': tab != $refs.tab2.textContent }">Tools</span>
        </a>
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading" :class="{ 'text-yellow-500': tab == $refs.tab3.textContent, 'text-gray-500': tab != $refs.tab3.textContent }">Payments</span>
        </a>
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading" :class="{ 'text-yellow-500': tab == $refs.tab4.textContent, 'text-gray-500': tab != $refs.tab4.textContent }">Returns</span>
        </a>
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab5" x-on:click.prevent="tab = $refs.tab5.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading" :class="{ 'text-yellow-500': tab == $refs.tab5.textContent, 'text-gray-500': tab != $refs.tab5.textContent }">Refunds</span>
        </a>
      </div>
      <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4">
        <a x-ref="tab6" x-on:click.prevent="tab = $refs.tab6.textContent" class="relative h-32 flex items-center justify-center" href="#">
          <img class="absolute top-0 left-0 h-full w-full" src="boldui-assets/elements/ellipse-right.svg" alt="">
          <span class="inline-block text-lg uppercase font-heading" :class="{ 'text-yellow-500': tab == $refs.tab6.textContent, 'text-gray-500': tab != $refs.tab6.textContent }">Others</span>
        </a>
      </div>
    </div>
    <div class="relative">
      <img class="absolute -top-1/2 right-0" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
      <ul class="relative">
        <li>
          <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border">
            <div class="flex justify-between">
              <h1 class="text-left text-lg font-heading" :class="{ 'text-gray-500': !accordion, 'text-white': accordion }">1.Quick problem-solving contact</h1>
              <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                  <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                  </svg>
                </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
            </div>
          </button>
        </li>
        <li>
          <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border">
              <div class="flex justify-between">
                <h1 class="text-left text-lg font-heading" :class="{ 'text-gray-500': !accordion, 'text-white': accordion }">2. Fusce eget nunc et libero accumsan rutrum quis nec lectus?</h1>
                <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                    </svg>
                  </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
              </div>
            </button>
        </li>
        <li>
          <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border">
              <div class="flex justify-between">
                <h1 class="text-left text-lg font-heading" :class="{ 'text-gray-500': !accordion, 'text-white': accordion }">3. Donec sed leo sit amet ante ornare laoreet in quis est?</h1>
                <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
                    </svg>
                  </span>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                  <p class="text-left mt-6 md:pr-10 text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nullam euismod orci sed tristique placerat. Fusce in ligula urna. Fusce eget nunc et libero accumsan rutrum quis nec lectus. Quisque luctus sem nibh, quis ornare neque consectetur varius. Maecenas rhoncus consectetur rutrum.</p>
              </div>
            </button>
        </li>
        <li>
          <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="block p-10 border">
              <div class="flex justify-between">
                <h1 class="text-left text-lg font-heading" :class="{ 'text-gray-500': !accordion, 'text-white': accordion }">4. Mauris vitae ex ut lectus cursus ornare?</h1>
                <span :class="{'rotate-180 text-gray-500': accordion, 'rotate-0 text-yellow-500': !accordion }" class="inline-block transform text-yellow-500">
                    <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M3.35986 12.1499L3.35986 0.139893L5.4432 0.139893L5.4432 12.1499L8.5682 12.1499L4.40153 16.1399L0.234863 12.1499L3.35986 12.1499Z" fill="currentColor"></path>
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
</section>