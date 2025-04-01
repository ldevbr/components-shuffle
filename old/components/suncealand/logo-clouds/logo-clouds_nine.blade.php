<section class="py-16 bg-purple-900" x-data="{ activeSlide: 1 }">
  <div class="container px-4 mx-auto">
    <h4 class="text-center text-sm font-medium mb-12">Trusted by 400+ global brands</h4>
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap items-center justify-center -mx-4 -mb-12">
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/barclays-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/spotify-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/zoopla-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/okta-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/miro-logo.svg" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/zoopla-logo.png" alt="">
                    </div>
                  </div>
                </div>
            </div>
            <div class="inline-block w-full whitespace-normal">
                <div class="flex flex-wrap items-center justify-center -mx-4 -mb-12">
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                        <img class="block mx-auto" src="suncealand-assets/logos/zoopla-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                      <img class="block mx-auto" src="suncealand-assets/logos/spotify-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                        <img class="block mx-auto" src="suncealand-assets/logos/barclays-logo.png" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                        <img class="block mx-auto" src="suncealand-assets/logos/miro-logo.svg" alt="">
                    </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                        <img class="block mx-auto" src="suncealand-assets/logos/zoopla-logo.png" alt="">
                      </div>
                  </div>
                  <div class="w-1/2 md:w-1/3 lg:w-1/6 px-4 mb-12">
                    <div>
                        <img class="block mx-auto" src="suncealand-assets/logos/okta-logo.png" alt="">
                      </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
    <div class="relative flex items-center h-2 w-20 mt-16 mx-auto bg-white rounded-full">
      <button x-on:click="activeSlide=1" class="inline-block h-full w-10 rounded-full" :class="{ 'bg-black': activeSlide==1, 'bg-transparent': activeSlide!=1 }"></button>
      <button x-on:click="activeSlide=2" class="inline-block h-full w-10 rounded-full" :class="{ 'bg-black': activeSlide==2, 'bg-transparent': activeSlide!=2 }"></button>
    </div>
  </div>
</section>