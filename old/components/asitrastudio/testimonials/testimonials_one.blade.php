<section x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="py-18 md:py-24 px-5 bg-coolGray-100 rounded-5xl">
    <div class="container mx-auto px-4">
      <div class="max-w-6xl mx-auto text-center">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                <div class="inline-block w-full whitespace-normal">
                    <span class="inline-block mb-10 py-2 px-3 text-sm leading-none border-1.5 border-black group-hover:bg-black group-hover:text-white rounded-full transition duration-200">Apartament</span>
                    <p class="text-xl md:text-2xl lg:text-3xl mb-10">
                      <span class="leading-snug">“KW70 Fix is a leading real estate investment firm in the Americas, headquartered in New York with offices in</span>
                      <span class="italic leading-snug text-coolGray-600">London, Chicago, Barcelona, Vienna, Rome, Las Vegas.</span>
                      <span class="leading-snug">KW70 Fix initiative seeks out regions and markets with robust underlying catalysts, such as burgeoning technology sectors, a diverse workforce, and a strong entrepreneurial culture.</span>
                    </p>
                    <div class="flex mb-16 items-center text-left justify-center">
                      <img class="h-15 w-15 mr-4 rounded-full" src="asitrastudio-assets/testimonials/avatar-men.png" alt="">
                      <div>
                        <span class="block">Wade Warren</span>
                        <span class="block text-sm text-coolGray-600">CEO, Since Industry</span>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <span class="inline-block mb-10 py-2 px-3 text-sm leading-none border-1.5 border-black group-hover:bg-black group-hover:text-white rounded-full transition duration-200">Apartament</span>
                    <p class="text-xl md:text-2xl lg:text-3xl mb-10">
                      <span class="leading-snug">“With a Dubai base and global offices in</span>
                      <span class="italic leading-snug text-coolGray-600">Singapore, London, New York, Shanghai, and Mumbai.</span>
                      <span class="leading-snug">Global Trend Capital targets innovative markets. CEO Jessica Kim leads our forward-looking strategy for sustainable growth.</span>
                    </p>
                    <div class="flex mb-16 items-center text-left justify-center">
                      <img class="h-15 w-15 mr-4 rounded-full" src="asitrastudio-assets/testimonials/avatar-men.png" alt="">
                      <div>
                        <span class="block">Jennifer Hayes</span>
                        <span class="block text-sm text-coolGray-600">CTO, Tech Industry</span>
                      </div>
                    </div>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <span class="inline-block mb-10 py-2 px-3 text-sm leading-none border-1.5 border-black group-hover:bg-black group-hover:text-white rounded-full transition duration-200">Apartament</span>
                    <p class="text-xl md:text-2xl lg:text-3xl mb-10">
                      <span class="leading-snug">“With roots in</span>
                      <span class="italic leading-snug text-coolGray-600">San Francisco and offices in Sydney, Hong Kong, Amsterdam, Toronto, and São Paulo, </span>
                      <span class="leading-snug">Stratify Capital pioneers investments in transformative markets. CEO Alex Rodriguez leads our commitment to delivering superior returns while making positive contributions to communities and the environment.</span>
                    </p>
                    <div class="flex mb-16 items-center text-left justify-center">
                      <img class="h-15 w-15 mr-4 rounded-full" src="asitrastudio-assets/testimonials/avatar-men.png" alt="">
                      <div>
                        <span class="block">Samantha Roberts</span>
                        <span class="block text-sm text-coolGray-600">CEO, Finance Industry</span>
                      </div>
                    </div>
                </div>
            </div>
        </div>
        <div>
          <button class="inline-flex h-16 sm:h-18 w-16 sm:w-18 mr-6 sm:mr-9 items-center justify-center text-black hover:text-white hover:bg-black border border-black rounded-full transition duration-200" x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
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
  </div>
</section>