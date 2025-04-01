<section x-data="{ current: 0 }" class="py-24 md:pb-28 bg-white" style="background-image: url('flex-ui-assets/elements/pattern-white.svg'); background-position: center;">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-1/2 px-4 mb-10 lg:mb-0">
        <div class="relative h-full overflow-hidden max-w-max mx-auto rounded-md">
          <button class="absolute z-10 top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 inline-flex items-center justify-center w-16 h-16 bg-green-500 hover:bg-green-600 rounded-full">
            <svg class="ml-1" width="17" height="20" viewbox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M15.5 9.13001L1.50001 1.05001C1.34799 0.962237 1.17554 0.916031 1.00001 0.916031C0.824471 0.916031 0.652027 0.962237 0.500008 1.05001C0.347404 1.13811 0.220789 1.26497 0.132986 1.41775C0.0451825 1.57053 -0.000691684 1.7438 7.88292e-06 1.92001V18.08C-0.000691684 18.2562 0.0451825 18.4295 0.132986 18.5823C0.220789 18.735 0.347404 18.8619 0.500008 18.95C0.652027 19.0378 0.824471 19.084 1.00001 19.084C1.17554 19.084 1.34799 19.0378 1.50001 18.95L15.5 10.87C15.6539 10.7828 15.7819 10.6563 15.871 10.5035C15.96 10.3506 16.007 10.1769 16.007 10C16.007 9.82311 15.96 9.64938 15.871 9.49654C15.7819 9.3437 15.6539 9.21722 15.5 9.13001ZM2.00001 16.35V3.65001L13 10L2.00001 16.35Z" fill="white"></path>
            </svg>
          </button>
          <img src="flex-ui-assets/elements/testimonials/placeholder-video.png">
          <video class="absolute top-1/2 left-1/2 transform -translate-y-1/2 -translate-x-1/2 min-h-full min-w-full max-w-none" poster="flex-ui-assets/images/testimonials/video-frame.jpeg" muted="">
            <source src="https://static.shuffle.dev/files/video-placeholder.mp4" type="video/mp4">
          </video>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-4">
        <div x-show="current === 0">
          <span class="inline-block py-px px-2 sm:ml-6 md:mb-16 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <div class="relative pt-12 pb-6 sm:p-6 mb-8">
            <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
            <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
            <div class="relative">
              <h2 class="text-2xl md:text-4xl font-semibold tracking-tighter">The best solution for anyone who wants to work a flexible schedule but still earn a full-time income.</h2>
            </div>
          </div>
          <div class="sm:px-6 mb-14">
            <h3 class="mb-2 text-xl md:text-2xl font-semibold">Darren Dunlap</h3>
            <span class="text-lg text-coolGray-500 font-medium">CEO &amp; Founder at Flex.co</span>
          </div>
        </div>
        <div x-show="current === 1">
          <span class="inline-block py-px px-2 sm:ml-6 md:mb-16 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <div class="relative pt-12 pb-6 sm:p-6 mb-8">
            <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
            <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
            <div class="relative">
              <h2 class="text-2xl md:text-4xl font-semibold tracking-tighter">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna.</h2>
            </div>
          </div>
          <div class="sm:px-6 mb-14">
            <h3 class="mb-2 text-xl md:text-2xl font-semibold">John Doe</h3>
            <span class="text-lg text-coolGray-500 font-medium">CPO &amp; Founder at Flex.co</span>
          </div>
        </div>
        <div x-show="current === 2">
          <span class="inline-block py-px px-2 sm:ml-6 md:mb-16 text-xs leading-5 text-green-500 bg-green-100 font-medium uppercase rounded-9xl">Quotes</span>
          <div class="relative pt-12 pb-6 sm:p-6 mb-8">
            <img class="absolute top-0 left-0" src="flex-ui-assets/elements/testimonials/quote-top-green.svg" alt="">
            <img class="absolute bottom-0 right-0" src="flex-ui-assets/elements/testimonials/quote-down-green.svg" alt="">
            <div class="relative">
              <h2 class="text-2xl md:text-4xl font-semibold tracking-tighter">Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</h2>
            </div>
          </div>
          <div class="sm:px-6 mb-14">
            <h3 class="mb-2 text-xl md:text-2xl font-semibold">David P. Pry</h3>
            <span class="text-lg text-coolGray-500 font-medium">CTO &amp; Founder at Flex.co</span>
          </div>
        </div>
        <div class="flex items-center gap-3 sm:px-6">
          <div x-on:click="current = 0" :class="{'bg-green-500': current === 0, 'bg-coolGray-100': current !== 0 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
          <div x-on:click="current = 1" :class="{'bg-green-500': current === 1, 'bg-coolGray-100': current !== 1 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
          <div x-on:click="current = 2" :class="{'bg-green-500': current === 2, 'bg-coolGray-100': current !== 2 }" class="inline-block h-3 w-3 rounded-full cursor-pointer"></div>
        </div>
      </div>
    </div>
  </div>
</section>