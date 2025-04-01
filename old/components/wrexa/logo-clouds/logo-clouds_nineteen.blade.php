<section class="py-40 bg-gray-900" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 2 }">
  <div class="container px-4 mx-auto">
    <h2 class="text-center font-heading text-4xl text-white mb-16">Trusted by brands all over the world</h2>
    <div class="max-w-5xl mx-auto mb-28">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/british-business-bank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starlingbank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starlingbank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/british-business-bank-gray.svg" alt="">
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <div class="flex flex-wrap justify-center xl:justify-between items-center -mx-4 -mb-16">
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starlingbank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/zendesk-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/fedex-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/british-business-bank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/starlingbank-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/docusign-gray.svg" alt="">
                      </div>
                      <div class="w-1/2 sm:w-1/4 md:w-1/5 px-4 mb-16">
                        <img class="block mx-auto" src="wrexa-assets/logos/brands/british-business-bank-gray.svg" alt="">
                      </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="text-center">
      <button class="w-16 py-px bg-white rounded-full" :class="{'bg-white': activeSlide == 0, 'bg-gray-700': activeSlide != 0}" x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null"></button>
      <button class="w-16 py-px bg-gray-700 rounded-full" :class="{'bg-white': activeSlide == 1, 'bg-gray-700': activeSlide != 1}" x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1"></button>
    </div>
  </div>
</section>