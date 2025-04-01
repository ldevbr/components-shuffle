<section class="py-24 md:py-40 bg-orange-800" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-20">
      <span class="font-heading text-xl">04</span>
      <div class="mx-4 rounded-full bg-white h-1 w-1"></div>
      <span class="font-heading text-xl">FAQs</span>
    </div>
    <div class="flex flex-wrap items-center justify-center mb-20">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block px-4">
        <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 18L1 10L9 2" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </button>
        <div class="w-full md:w-5/6 xl:w-2/3 mx-auto text-center order-first md:order-none mb-20 md:mb-0">
            <div class="overflow-hidden">
              <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <div class="max-w-max mx-auto border-b border-white mb-20">
                      <h4 class="text-center font-heading text-3xl sm:text-4xl">01. Can i change my plan?</h4>
                    </div>
                    <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl" style="line-height: 1.5">
                      <span>Yees, u can try us for free for 60 days. We’ll provide u with a free, personalized</span>
                      <span class="border-b-2 border-black">40-minute onboarding</span>
                      <span>call to get you up and running as soon as possible.</span>
                    </p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <div class="max-w-max mx-auto border-b border-white mb-20">
                      <h4 class="text-center font-heading text-3xl sm:text-4xl">02. How can I upgrade my account?</h4>
                    </div>
                    <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl" style="line-height: 1.5">
                      <span>Absolutely! Upgrading your account is a breeze. Simply</span>
                      <span class="border-b-2 border-black">navigate to your account settings,</span>
                      <span>select the subscription tab, and choose the plan that best fits your needs.</span>
                    </p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full">
                  <div class="max-w-max mx-auto border-b border-white mb-20">
                    <h4 class="text-center font-heading text-3xl sm:text-4xl">03. Is there a trial period for your services?</h4>
                  </div>
                  <p class="font-heading leading-relaxed text-3xl sm:text-4xl md:text-5xl" style="line-height: 1.5">
                    <span>Certainly! We offer a risk-free trial period so you can experience</span>
                    <span class="border-b-2 border-black">the full benefits</span>
                    <span>of our services before making any commitments.</span>
                  </p>
                </div>
              </div>
            </div>
        </div>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block px-4">
        <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2 2L11 10L2 18" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </button>
    </div>
    <div class="text-center"><a class="inline-block w-full sm:w-auto px-7 py-4 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Have any questions?</a></div>
  </div>
</section>