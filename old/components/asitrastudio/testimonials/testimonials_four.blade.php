<section class="relative py-12 md:py-24 bg-coolGray-50 overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 items-center mb-20">
      <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
        <h1 class="font-heading text-6xl md:text-10xl tracking-tighter">Testimonials</h1>
      </div>
      <div class="w-full md:w-1/2 px-4">
        <div class="flex items-center justify-end">
          <button class="inline-flex h-16 sm:h-18 w-16 sm:w-18 mr-8 items-center justify-center text-black hover:text-white hover:bg-black border border-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M10.7051 7.12817L4.15732 13.6759L10.7051 20.2237" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M22.4941 13.6759H4.33949" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button class="inline-flex h-16 sm:h-18 w-16 sm:w-18 items-center justify-center text-black hover:text-white hover:bg-black border border-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M16.2949 7.12817L22.8427 13.6759L16.2949 20.2237" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M4.50586 13.6759H22.6605" stroke="currentColor" stroke-width="1.61806" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="transition-transform duration-500 ease-in-out">
        <div class="flex items-center flex-xl-nowrap">
          <div class="flex-shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl">
            <div class="bg-coolGray-100 rounded-4xl overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  <img class="block h-full w-full rounded-4xl object-cover" src="asitrastudio-assets/testimonials/photo-people1.png" alt="">
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="mb-8 text-2xl leading-snug">
                      <span>KW70 Fix is a leading real estate investment firm in the World, headquartered in New York with offices in</span>
                      <span class="text-coolGray-500">London, Chicago, Barcelona, Vienna, Rome, Las Vegas.</span>
                      <span>KW70 Fix initiative seeks out regions and markets with robust underlying catalysts, such as burgeoning technology sectors, a diverse workforce, and a strong entrepreneurial culture.</span>
                    </p>
                    <span class="block">Wade Warren</span>
                    <span class="block text-sm text-coolGray-500">CEO, Since Industry</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl">
            <div class="bg-coolGray-100 rounded-4xl overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  <img class="block h-full w-full rounded-4xl object-cover" src="asitrastudio-assets/testimonials/photo-people1.png" alt="">
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="mb-8 text-2xl leading-snug">
                      <span>“Omega Capital Ventures, headquartered in</span>
                      <span class="text-coolGray-500">London and with offices in Singapore, Dubai, and New York,</span>
                      <span>specializes in real estate investments driven by technological advancement and sustainable development. Led by CEO Mark Johnson, the firm identifies emerging markets with vibrant ecosystems and invests strategically to foster growth and innovation.</span>
                    </p>
                    <span class="block">Jennifer Hayes</span>
                    <span class="block text-sm text-coolGray-500">CTO, Tech Industry</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl">
            <div class="bg-coolGray-100 rounded-4xl overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  <img class="block h-full w-full rounded-4xl object-cover" src="asitrastudio-assets/testimonials/photo-people1.png" alt="">
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="mb-8 text-2xl leading-snug">
                      <span>Apex Growth Partners, based in Los Angeles with branches in</span>
                      <span class="text-coolGray-500">Hong Kong, Sydney, and Berlin,</span>
                      <span>focuses on real estate opportunities in regions with thriving entrepreneurial cultures and robust technology sectors. CEO Sarah Chen leads the firm in leveraging these catalysts to create value and drive sustainable growth for investors.</span>
                    </p>
                    <span class="block">Samantha Roberts</span>
                    <span class="block text-sm text-coolGray-500">CEO, Finance Industry</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 inline-block w-full max-w-lg lg:max-w-6xl">
            <div class="bg-coolGray-100 rounded-4xl overflow-hidden">
              <div class="flex flex-wrap">
                <div class="w-full lg:w-4/12">
                  <img class="block h-full w-full rounded-4xl object-cover" src="asitrastudio-assets/testimonials/photo-people1.png" alt="">
                </div>
                <div class="w-full lg:w-8/12 self-center">
                  <div class="py-16 px-8 sm:px-16 max-w-2xl">
                    <p class="mb-8 text-2xl leading-snug">
                      <span>“Innova Realty Investments, headquartered in Toronto with offices in </span>
                      <span class="text-coolGray-500">Shanghai, Mumbai, and Amsterdam,</span>
                      <span>targets markets with dynamic demographic shifts and strong innovation hubs. CEO David Wong leads the firm in seizing opportunities that align with its vision of creating vibrant and sustainable communities through strategic real estate investments.</span>
                    </p>
                    <span class="block">Wade Warren</span>
                    <span class="block text-sm text-coolGray-500">CEO, Since Industry</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>