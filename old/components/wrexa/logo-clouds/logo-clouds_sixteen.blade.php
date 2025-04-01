<section class="py-40 bg-gray-100" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 2 }">
  <div class="container px-4 mx-auto">
    <h2 class="text-center font-heading text-4xl mb-16">Trusted by brands all over the world</h2>
    <div class="max-w-5xl mx-auto mb-28">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/britishbank.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starling.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk.svg" alt="">
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starling.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/britishbank.svg" alt="">
                      </div>
                      <div class="w-full sm:w-1/3 xl:w-auto px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex.svg" alt="">
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center">
      <button class="w-16 py-px bg-gray-900 rounded-full" :class="{'bg-gray-900': activeSlide == 0, 'bg-gray-200': activeSlide != 0}" x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null"></button>
      <button class="w-16 py-px bg-gray-200 rounded-full" :class="{'bg-gray-900': activeSlide == 1, 'bg-gray-200': activeSlide != 1}" x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1"></button>
    </div>
  </div>
</section>