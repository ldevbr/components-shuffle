<section class="relative py-12 md:py-24 bg-coolGray-50 overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container mx-auto px-4 mb-20">
    <h1 class="font-heading text-6xl md:text-10xl tracking-tighter">Testimonials</h1>
  </div>
  <div class="relative">
    <div class="relative container mx-auto px-4">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="transition-transform duration-500 ease-in-out">
            <div class="flex">
              <div class="flex-shrink-0 lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl mb-20 md:mb-0 mr-8 md:mr-32">
                <div class="md:flex-shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  <img class="block w-30 h-34 mb-6" src="asitrastudio-assets/testimonials/avatar-square2.png" alt="">
                  <span class="block">Wade Warren</span>
                  <span class="block text-sm text-coolGray-500">CEO, Since Industry</span>
                </div>
                <div class="max-w-lg">
                  <p class="mb-0 text-2xl leading-snug">
                    <span>“KW70 Fix is a leading real estate investment firm in the World, headquartered in</span>
                    <span class="text-coolGray-500">New York with offices in London, Chicago, Barcelona, Vienna, Rome, Las Vegas.</span>
                    <span>KW70 Fix initiative seeks out regions and markets with robust underlying catalysts, such as burgeoning technology sectors, a diverse workforce, and a strong entrepreneurial culture.</span>
                  </p>
                </div>
              </div>
              <div class="flex-shrink-0 lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl mb-20 md:mb-0 mr-8 md:mr-32">
                <div class="md:flex-shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  <img class="block w-30 h-34 mb-6" src="asitrastudio-assets/testimonials/avatar-square1.png" alt="">
                  <span class="block">Jennifer Hayes</span>
                  <span class="block text-sm text-coolGray-500">CTO, Tech Industry</span>
                </div>
                <div class="max-w-lg">
                  <p class="mb-0 text-2xl leading-snug">
                    <span>“Omega Capital Ventures, headquartered in</span>
                    <span class="text-coolGray-500">London and with offices in Singapore, Dubai, and New York,</span>
                    <span>specializes in real estate investments driven by technological advancement and sustainable development. Led by CEO Mark Johnson, the firm identifies emerging markets with vibrant ecosystems and invests strategically to foster growth and innovation.</span>
                  </p>
                </div>
              </div>
              <div class="flex-shrink-0 lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl mb-20 md:mb-0 mr-8 md:mr-32">
                <div class="md:flex-shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  <img class="block w-30 h-34 mb-6" src="asitrastudio-assets/testimonials/avatar-square2.png" alt="">
                  <span class="block">Samantha Roberts</span>
                  <span class="block text-sm text-coolGray-500">CEO, Finance Industry</span>
                </div>
                <div class="max-w-lg">
                  <p class="mb-0 text-2xl leading-snug">
                    <span>“Apex Growth Partners, based in Los Angeles with branches in</span>
                    <span class="text-coolGray-500">Hong Kong, Sydney, and Berlin,</span>
                    <span>focuses on real estate opportunities in regions with thriving entrepreneurial cultures and robust technology sectors. CEO Sarah Chen leads the firm in leveraging these catalysts to create value and drive sustainable growth for investors.</span>
                  </p>
                </div>
              </div>
              <div class="hidden md:flex-shrink-0 md:block lg:flex w-full max-w-lg lg:max-w-2xl xl:max-w-4xl">
                <div class="md:flex-shrink-0 mb-8 lg:mb-0 lg:mr-16">
                  <img class="block w-30 h-34 mb-6" src="asitrastudio-assets/testimonials/avatar-square1.png" alt="">
                  <span class="block">Wade Warren</span>
                  <span class="block text-sm text-coolGray-500">CEO, Since Industry</span>
                </div>
                <div class="max-w-lg">
                  <p class="mb-0 text-2xl leading-snug">
                    <span>“Innova Realty Investments, headquartered in Toronto with offices in</span>
                    <span class="text-coolGray-500">Shanghai, Mumbai, and Amsterdam,</span>
                    <span>targets markets with dynamic demographic shifts and strong innovation hubs. CEO David Wong leads the firm in seizing opportunities that align with its vision of creating vibrant and sustainable communities through strategic real estate investments.</span>
                  </p>
                </div>
              </div>
            </div>
        </div>
      <div class="md:hidden mt-20 text-center">
        <button class="inline-flex w-20 h-20 items-center justify-center text-black hover:text-white bg-white hover:bg-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
          <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.4805 7.57104L24.5591 14.6497L17.4805 21.7284" stroke="currentColor" stroke-width="1.74926" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            <path d="M4.73633 14.6497H24.363" stroke="currentColor" stroke-width="1.74926" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="hidden md:block absolute top-0 right-0 h-full">
      <div class="container px-0 h-full">
        <div class="absolute top-0 right-0 h-full flex pr-10 items-center justify-end">
          <button class="inline-flex w-20 h-20 items-center justify-center text-black hover:text-white bg-white hover:bg-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
            <svg width="29" height="29" viewBox="0 0 29 29" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17.4805 7.57104L24.5591 14.6497L17.4805 21.7284" stroke="currentColor" stroke-width="1.74926" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M4.73633 14.6497H24.363" stroke="currentColor" stroke-width="1.74926" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <img class="block w-52 lg:w-auto h-full" src="asitrastudio-assets/testimonials/white-shadow.png" alt="">
      </div>
    </div>
  </div>
</section>