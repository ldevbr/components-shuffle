<section class="py-12 md:py-24 bg-coolGray-50 overflow-hidden">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl xs:text-8xl sm:text-10xl tracking-tighter mb-20">Services</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-5/12 px-4 order-last lg:order-first">
        <img class="block h-135 w-full max-w-lg mx-auto lg:mx-0 rounded-4xl object-cover" src="asitrastudio-assets/services/photo-left-mid.png" alt="">
      </div>
      <div class="w-full lg:w-7/12 px-4 mb-20 lg:mb-0 self-center">
        <div class="max-w-lg xl:max-w-none mx-auto lg:mr-0">
          <button class="group block text-left w-full pb-6 mb-8 border-b" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-center">
                <span class="inline-block mr-8 text-sm">01</span>
                <span class="inline-block text-2xl lg:text-3xl xl:text-4xl">De-risking your project</span>
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="ml-auto inline-block transform">
                    <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M18.8223 15.0312L12.4993 21.3542L6.17643 15.0313" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 3.646L12.5 21.1772" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    </svg>
                </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-6 pr-10">
                  <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using</p>
                </div>
            </div>
          </button>
          <button class="group block w-full text-left pb-6 mb-8 border-b" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-center">
              <span class="inline-block mr-8 text-sm">02</span>
              <span class="inline-block text-2xl lg:text-3xl xl:text-4xl">Planning strategies</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="ml-auto inline-block transform">
                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.8223 15.0312L12.4993 21.3542L6.17643 15.0313" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12.5 3.646L12.5 21.1772" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-6 pr-10">
                  <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for 'lorem ipsum' will uncover many web sites still in their infancy. Various versions have evolved over the years, sometimes by accident, sometimes on purpose (injected humour and the like).</p>
                </div>
            </div>
          </button>
          <button class="group block w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div class="flex items-center">
              <span class="inline-block mr-8 text-sm">03</span>
              <span class="inline-block text-2xl lg:text-3xl xl:text-4xl">Return on investment</span>
              <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="ml-auto inline-block transform">
                <svg width="25" height="25" viewBox="0 0 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M18.8223 15.0312L12.4993 21.3542L6.17643 15.0313" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                    <path d="M12.5 3.646L12.5 21.1772" stroke="black" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
            </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-6 pr-10">
                  <p>It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using</p>
                </div>
            </div>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>