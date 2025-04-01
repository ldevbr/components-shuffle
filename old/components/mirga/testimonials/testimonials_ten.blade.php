<section x-data="{ activeSlide: 1, slideCount: 3 }" class="py-12 md:py-24 overflow-hidden">
  <div class="container mx-auto px-4">
    <div class="mb-12 md:mb-28 max-w-4xl mx-auto text-center">
      <h1 class="mb-11 text-6xl sm:text-9xl xl:text-11xl font-semibold font-heading max-w-xl md:max-w-4xl mx-auto">What our customers saying</h1>
      <p class="text-2xl text-neutral-600 font-semibold tracking-tight">At the heart of our success is a diverse and talented team.</p>
    </div>
    <div class="flex flex-nowrap -m-5">
      <div class="flex-shrink-0 w-full max-w-8xl p-5">
        <div class="px-10 md:px-16 pt-16 pb-20 border border-neutral-100 rounded-2xl">
          <div class="mb-10 overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
              <div class="inline-block w-full whitespace-normal">
                <p class="text-4xl md:text-5xl xl:text-7xl font-semibold">"The PPC campaigns by Migra have given us an incredible ROI. Their data-driven approach and continuous optimization led to a substantial boost in leads and revenue. We couldn't be happier with the results."</p>
              </div>
              <div class="visibility-item inline-block w-full whitespace-normal">
                <p class="text-4xl md:text-5xl xl:text-7xl font-semibold">"The PPC campaigns orchestrated by Mirga delivered outstanding ROI. Their data-driven strategies and relentless optimization brought about a substantial surge in leads and revenue."</p>
              </div>
              <div class="visibility-item inline-block w-full whitespace-normal">
                <p class="text-4xl md:text-5xl xl:text-7xl font-semibold">"The PPC expertise of Quantum Promotions has delivered an outstanding ROI for us. Their data-driven strategies and constant fine-tuning have led to a substantial increase in leads and revenue."</p>
              </div>
            </div>
          </div>
          <div class="flex flex-wrap items-center -m-3 mb-12">
            <div class="w-auto p-3">
              <div class="w-16 h-16 overflow-hidden rounded-full">
                <img class="w-full h-full object-cover" src="mirga-assets/images/testimonials/avatar.png" alt="">
              </div>
            </div>
            <div class="w-auto p-3">
              <p class="text-2xl font-semibold tracking-tight">Savia Ellianson</p>
              <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
            </div>
          </div>
          <div class="flex flex-wrap -m-1.5">
            <div class="w-auto p-1.5">
              <a x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="flex items-center justify-center w-12 h-16 bg-neutral-800 hover:bg-opacity-80 focus:bg-opacity-80 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
                </svg>
              </a>
            </div>
            <div class="w-auto p-1.5">
              <a x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="flex items-center justify-center w-12 h-16 bg-neutral-800 hover:bg-opacity-80 focus:bg-opacity-80 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">
                <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
                </svg>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="flex-shrink-0 w-full max-w-8xl p-5">
        <div class="mt-56 px-16 pt-16 pb-20 border border-neutral-100 rounded-2xl">
          <p class="mb-10 text-4xl md:text-5xl xl:text-7xl font-semibold">"The PPC campaigns by Migra have given us an incredible ROI. Their data-driven approach and continuous optimization led to a substantial boost in leads and revenue. We couldn't be happier with the results."</p>
          <div class="flex flex-wrap items-center -m-3 mb-12">
            <div class="w-auto p-3">
              <div class="w-16 h-16 overflow-hidden rounded-full">
                <img class="w-full h-full object-cover" src="mirga-assets/images/testimonials/avatar.png" alt="">
              </div>
            </div>
            <div class="w-auto p-3">
              <p class="text-2xl font-semibold tracking-tight">Savia Ellianson</p>
              <p class="font-medium text-neutral-600 tracking-tight">Pink Ox</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>