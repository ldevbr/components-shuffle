<section class="py-12 md:py-20 bg-coolGray-50 overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 items-center mb-20">
      <div class="w-full lg:w-8/12 xl:w-1/2 px-4 mb-8 lg:mb-0">
        <h1 class="font-heading text-6xl md:text-10xl tracking-tighter">Meet the team</h1>
      </div>
      <div class="w-full lg:w-4/12 xl:w-1/2 px-4">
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
        <div class="flex items-center">
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle1.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Director of Marketing</span>
              <h4 class="text-3xl mt-1 mb-6">Leslie Alexander</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle2.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Chief Technology Officer</span>
              <h4 class="text-3xl mt-1 mb-6">Michael Chen</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle3.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Head of Human Resources</span>
              <h4 class="text-3xl mt-1 mb-6">Sarah Thompson</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle2.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Chief Operating Officer</span>
              <h4 class="text-3xl mt-1 mb-6">David Rodriguez</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle1.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Chief Creative Officer</span>
              <h4 class="text-3xl mt-1 mb-6">Emily Foster</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle2.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Chief Strategy Officer</span>
              <h4 class="text-3xl mt-1 mb-6">Daniel Morgan</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle3.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Vice President of Product</span>
              <h4 class="text-3xl mt-1 mb-6">Rebecca Johnson</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle1.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">CEO</span>
              <h4 class="text-3xl mt-1 mb-6">Amanda Bryant</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
          <div class="flex-shrink-0 mr-6 xl:mr-12 w-full max-w-md">
            <img class="block mb-8" src="asitrastudio-assets/team/people-big-circle2.png" alt="">
            <div class="max-w-sm">
              <span class="text-sm text-coolGray-600">Head of Sales</span>
              <h4 class="text-3xl mt-1 mb-6">Robert Evans</h4>
              <p class="text-lg text-coolGray-500">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s</p>
            </div>
          </div>
        </div>
    </div>
  </div>
</section>