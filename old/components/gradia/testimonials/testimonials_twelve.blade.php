<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative pt-28 pb-36 bg-gray-100 overflow-hidden"><img class="absolute top-0 left-1/2 transform -translate-x-1/2" src="gradia-assets/elements/testimonials/radial3.svg" alt="">
  <div class="relative z-10 container mx-auto px-4">
    <div class="max-w-4xl mx-auto">
      <h2 class="mb-16 max-w-3xl mx-auto font-heading font-semibold text-center text-5xl sm:text-6xl text-gray-900" >Hear from Gradia’s users who saved thousands on building websites</h2>
      <div class="px-10 md:px-16 py-12 bg-white rounded-10">
        <div class="flex flex-wrap items-end justify-between -m-4">
          <div class="p-4 w-full md:flex-1 overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex -m-6 transition-transform duration-500 ease-in-out">
              <div x-ref="slide1" class="flex-shrink-0 w-full p-6">
                <img class="mb-11" src="gradia-assets/images/testimonials/logo.svg" alt="">
                <h2 class="mb-9 font-heading font-medium text-2xl text-black" >Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean vitae et ultricies sapien mauris, urna. Arcu justo, tellus in tellus, sed sed venenatis velit. Nisl nam augue elit at viverra euismod vitae. Est praesent mattis velit morbi nec sit.</h2>
                <div class="flex flex-wrap -m-1.5">
                  <div class="w-auto p-1.5"><img src="gradia-assets/images/testimonials/avatar10.png" alt=""></div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-heading font-semibold text-gray-900 text-lg" >Albert Flores</h3>
                    <p class="text-sm text-gray-600" >Co-Founder, CEO</p>
                  </div>
                </div>
              </div>
              <div x-ref="slide2" class="flex-shrink-0 w-full p-6">
                <img class="mb-11" src="gradia-assets/images/testimonials/logo.svg" alt="">
                <h2 class="mb-9 font-heading font-medium text-2xl text-black" >Lorem ipsum dolor sit amet, consectetur adipiscing elit. Fusce convallis neque vel justo suscipit, in pellentesque metus cursus. Etiam euismod euismod risus, a luctus ipsum fermentum eu. Proin bibendum nunc vel felis dapibus, sed cursus nulla congue.</h2>
                <div class="flex flex-wrap -m-1.5">
                  <div class="w-auto p-1.5"><img src="gradia-assets/images/testimonials/avatar10.png" alt=""></div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-heading font-semibold text-gray-900 text-lg" >Victor Ramirez</h3>
                    <p class="text-sm text-gray-600" >Co-Founder, CEO</p>
                  </div>
                </div>
              </div>
              <div x-ref="slide2" class="flex-shrink-0 w-full p-6">
                <img class="mb-11" src="gradia-assets/images/testimonials/logo.svg" alt="">
                <h2 class="mb-9 font-heading font-medium text-2xl text-black" >Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed auctor libero non orci tristique, id aliquam dui tincidunt. Proin aliquet justo vitae odio volutpat, vel aliquam elit fringilla. Nunc auctor, tortor vel tincidunt vulputate.</h2>
                <div class="flex flex-wrap -m-1.5">
                  <div class="w-auto p-1.5"><img src="gradia-assets/images/testimonials/avatar10.png" alt=""></div>
                  <div class="w-auto p-1.5">
                    <h3 class="font-heading font-semibold text-gray-900 text-lg" >Benjamin Gonzalez</h3>
                    <p class="text-sm text-gray-600" >Co-Founder, CEO</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="p-4 w-full md:w-auto">
            <div class="flex flex-wrap -m-2">
              <div class="w-auto p-2">
                <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" href="#">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 19L3 12M3 12L10 5M3 12L21 12" stroke="#A1A1AA" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </a>
              </div>
              <div class="w-auto p-2">
                <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" href="#">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M14 5L21 12M21 12L14 19M21 12L3 12" stroke="#18181B" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>