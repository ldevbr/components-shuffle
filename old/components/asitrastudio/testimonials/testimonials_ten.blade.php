<section class="relative py-12 md:py-24 bg-coolGray-50 overflow-hidden" x-data="{ current: 0 }">
  <div class="container mx-auto px-4">
    <h1 class="font-heading text-6xl md:text-10xl tracking-tighter mb-20">Testimonials</h1>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-4/12 px-4 order-last lg:order-first">
        <div>
          <button class="block mb-8 py-6 px-12 text-left rounded-3xl hover:bg-white hover:shadow-lg transition duration-150 bg-white shadow-lg" :class="{'bg-white shadow-lg': current == 0}" x-on:click="current = 0">
            <div class="flex items-center">
              <img class="block h-15 w-15 mr-6" src="asitrastudio-assets/testimonials/avatar-circle1.png" alt="">
              <div>
                <span class="block mb-1 text-black">Wade Warren</span>
                <span class="block text-sm text-coolGray-600">CEO, Since Industry</span>
              </div>
            </div>
          </button>
          <button class="block mb-8 py-6 px-12 text-left rounded-3xl hover:bg-white hover:shadow-lg transition duration-150" :class="{'bg-white shadow-lg': current == 1}" x-on:click="current = 1">
            <div class="flex items-center">
              <img class="block h-15 w-15 mr-6" src="asitrastudio-assets/testimonials/avatar-circle2.png" alt="">
              <div>
                <span class="block mb-1 text-black">Wade Warren</span>
                <span class="block text-sm text-coolGray-600">CEO, Since Industry</span>
              </div>
            </div>
          </button>
          <button class="block py-6 px-12 text-left rounded-3xl hover:bg-white hover:shadow-lg transition duration-150" :class="{'bg-white shadow-lg': current == 2}" x-on:click="current = 2">
            <div class="flex items-center">
              <img class="block w-15 h-15 mr-6" src="asitrastudio-assets/testimonials/avatar-circle3.png" alt="">
              <div>
                <span class="block mb-1 text-black">Wade Warren</span>
                <span class="block text-sm text-coolGray-600">CEO, Since Industry</span>
              </div>
            </div>
          </button>
        </div>
      </div>
      <div class="w-full lg:w-8/12 px-4">
        <div class="max-w-xl lg:max-w-lg xl:max-w-3xl lg:ml-auto pt-8">
            <div :class="{'block': current == 0, 'hidden': current != 0 }">
                <img class="block mb-8" src="asitrastudio-assets/testimonials/stars.svg" alt="">
                <h3 class="text-2xl mb-5">“KW70 Fix is a leading real estate investment firm in the World, headquartered in New York with offices</h3>
                <p class="text-xl leading-normal mb-10">
                  <span>“KW70 Fix is a leading real estate investment firm in the World, headquartered in New York with offices in</span>
                  <span class="text-coolGray-600">London, Chicago, Barcelona, Vienna, Rome, Las Vegas.</span>
                  <span>KW70 Fix initiative seeks out regions and markets with robust underlying catalysts, such as burgeoning technology sectors, a diverse workforce, and a strong entrepreneurial culture.</span>
                </p>
            </div>
            <div :class="{'block': current == 1, 'hidden': current != 1 }" class="hidden">
                <img class="block mb-8" src="asitrastudio-assets/testimonials/stars.svg" alt="">
                <h3 class="text-2xl mb-5">“Omega Capital Ventures, headquartered</h3>
                <p class="text-xl leading-normal mb-10">
                  <span>“Omega Capital Ventures, headquartered</span>
                  <span class="text-coolGray-600">London and with offices in Singapore, Dubai, and New York,</span>
                  <span>specializes in real estate investments driven by technological advancement and sustainable development. Led by CEO Mark Johnson, the firm identifies emerging markets with vibrant ecosystems and invests strategically to foster growth and innovation.</span>
                </p>
            </div>
            <div :class="{'block': current == 2, 'hidden': current != 2 }" class="hidden">
                <img class="block mb-8" src="asitrastudio-assets/testimonials/stars.svg" alt="">
                <h3 class="text-2xl mb-5">“Apex Growth Partners, based in Los Angeles with branches</h3>
                <p class="text-xl leading-normal mb-10">
                  <span>“Apex Growth Partners, based in Los Angeles with branches in</span>
                  <span class="text-coolGray-600">Hong Kong, Sydney, and Berlin,</span>
                  <span>focuses on real estate opportunities in regions with thriving entrepreneurial cultures and robust technology sectors. CEO Sarah Chen leads the firm in leveraging these catalysts to create value and drive sustainable growth for investors.</span>
                </p>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>