<section x-data="{ current: 0 }" class="py-24 md:pb-28 bg-white" style="background-image: url('flex-ui-assets/elements/pattern-white.svg'); background-position: center;">
  <div class="container px-4 mx-auto">
    <div x-show="current === 0">
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
        <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
        <div class="relative">
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter">The best solution for anyone who wants to work a flexible schedule but still earn a full-time income.</h2>
        </div>
      </div>
      <div class="text-center mb-8">
        <img class="w-24 h-24 mx-auto mb-6 rounded-full" src="flex-ui-assets/images/testimonials/avatar1.png" alt="">
        <h3 class="mb-2 text-xl md:text-2xl font-semibold">Darren Dunlap</h3>
        <span class="text-lg text-coolGray-500 font-medium">CEO &amp; Founder at Flex.co</span>
      </div>
    </div>
    <div x-show="current === 1">
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
        <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
        <div class="relative">
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</h2>
        </div>
      </div>
      <div class="text-center mb-8">
        <img class="w-24 h-24 mx-auto mb-6 rounded-full" src="flex-ui-assets/images/testimonials/avatar1.png" alt="">
        <h3 class="mb-2 text-xl md:text-2xl font-semibold">John Doe</h3>
        <span class="text-lg text-coolGray-500 font-medium">CTO &amp; Founder at Flex.co</span>
      </div>
    </div>
    <div x-show="current === 2">
      <div class="relative max-w-5xl sm:px-6 pb-6 mb-10 mx-auto text-center">
        <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
        <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
        <div class="relative">
          <span class="inline-block py-px px-2 mb-4 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <h2 class="text-2xl md:text-5xl font-semibold tracking-tighter">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h2>
        </div>
      </div>
      <div class="text-center mb-8">
        <img class="w-24 h-24 mx-auto mb-6 rounded-full" src="flex-ui-assets/images/testimonials/avatar1.png" alt="">
        <h3 class="mb-2 text-xl md:text-2xl font-semibold">David P. Pry</h3>
        <span class="text-lg text-coolGray-500 font-medium">CPO &amp; Founder at Flex.co</span>
      </div>
    </div>
    <div class="flex justify-center items-center gap-3">
      <div x-on:click="current = 0" :class="{'bg-green-500': current === 0, 'bg-coolGray-100': current !== 0 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div x-on:click="current = 1" :class="{'bg-green-500': current === 1, 'bg-coolGray-100': current !== 1 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
      <div x-on:click="current = 2" :class="{'bg-green-500': current === 2, 'bg-coolGray-100': current !== 2 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
    </div>
  </div>
</section>