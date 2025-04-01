<section class="py-20 bg-gray-100 overflow-x-hidden" x-data="{ showContent: false }">
  <div class="container mx-auto px-4">
    <h2 class="mb-16 md:mb-24 text-4xl md:text-5xl font-bold font-heading">Latest Blog</h2>
    <div class="flex flex-wrap -mx-8 mb-20">
      <div class="w-full lg:w-1/2 h-full px-8 mb-12 lg:mb-0">
        <div class="relative">
          <a class="hidden lg:block absolute z-10 bottom-0 right-0 xl:right-1/2 xl:transform xl:translate-x-1/2 lg:mb-10 lg:mr-12 inline-block px-8 py-2 bg-white rounded-md font-bold font-heading text-gray-400 hover:text-orange-300 uppercase tracking-widest" href="#">Summer</a>
          <a class="group block bg-gray-50" href="#">
            <div class="h-80">
              <img class="h-full w-full object-cover" src="yofte-assets/images/placeholder-surfboard-stands.png" alt="">
            </div>
            <div class="relative">
              <div class="absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
              <div class="flex items-center">
                <div class="p-6 lg:pl-16 lg:py-12 lg:pr-12">
                  <h3 class="mb-8 lg:mb-10 text-3xl lg:text-4xl font-bold font-heading">After curabitur eu laoreet libero eget en vel odio ultricies!</h3>
                  <p class="mb-12">Fusce pharetra lectus felis, eget temp lorem ipsum.</p>
                  <span class="inline-block font-bold font-heading text-blue-300 uppercase">15 May 2021</span>
                </div>
              </div>
            </div>
          </a>
        </div>
      </div>
      <div class="w-full lg:w-1/2 px-8">
        <a class="group flex flex-wrap lg:h-80 items-center bg-gray-50 mb-12" href="#">
          <div class="w-full lg:w-1/2 h-full">
            <img class="h-64 md:h-full w-full object-cover" src="yofte-assets/images/placeholder-girl.png" alt="">
          </div>
          <div class="relative w-full lg:w-1/2 lg:h-80">
            <div class="hidden lg:block absolute top-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
            <div class="lg:hidden absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
            <div class="flex h-full items-center p-6 md:p-12">
              <div class="lg:max-w-xs">
                <h3 class="mb-16 text-2xl font-bold font-heading">Next year: one ultricies sad lorem condimentum phare</h3>
                <span class="inline-block font-bold font-heading text-blue-300 uppercase">14 May 2021</span>
              </div>
            </div>
          </div>
        </a>
        <a class="group flex flex-wrap lg:h-80 items-center bg-gray-50" href="#">
          <div class="w-full lg:w-1/2 h-full">
            <img class="h-64 md:h-full w-full object-cover" src="yofte-assets/images/placeholder-men.png" alt="">
          </div>
          <div class="relative w-full lg:w-1/2 lg:h-80">
            <div class="hidden lg:block absolute top-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
            <div class="lg:hidden absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
            <div class="flex h-full items-center p-6 md:p-12">
              <div class="lg:max-w-xs">
                <h3 class="mb-16 text-2xl font-bold font-heading">New: gravida tortor finibus massa convallis</h3>
                <span class="inline-block font-bold font-heading text-blue-300 uppercase">15 May 2021</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div class="flex flex-wrap -mx-8 hidden" :class="{ 'hidden': !showContent }">
        <div class="w-full lg:w-1/2 px-8">
          <a class="group flex flex-wrap lg:h-80 items-center bg-gray-50 mb-12" href="#">
            <div class="w-full lg:w-1/2 h-full">
              <img class="h-64 md:h-full w-full object-cover" src="yofte-assets/images/placeholder-girl.png" alt="">
            </div>
            <div class="relative w-full lg:w-1/2 lg:h-80">
              <div class="hidden lg:block absolute top-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
              <div class="lg:hidden absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
              <div class="flex h-full items-center p-6 md:p-12">
                <div class="lg:max-w-xs">
                  <h3 class="mb-16 text-2xl font-bold font-heading">Through fermentum eu odio ut enim blandit volutpat maecenas volutpat blandit.</h3>
                  <span class="inline-block font-bold font-heading text-blue-300 uppercase">14 May 2021</span>
                </div>
              </div>
            </div>
          </a>
          <a class="group flex flex-wrap lg:h-80 items-center bg-gray-50" href="#">
            <div class="w-full lg:w-1/2 h-full">
              <img class="h-64 md:h-full w-full object-cover" src="yofte-assets/images/placeholder-men.png" alt="">
            </div>
            <div class="relative w-full lg:w-1/2 lg:h-80">
              <div class="hidden lg:block absolute top-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
              <div class="lg:hidden absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
              <div class="flex h-full items-center p-6 md:p-12">
                <div class="lg:max-w-xs">
                  <h3 class="mb-16 text-2xl font-bold font-heading">Within aliquam erat volutpat ut pharetra sit amet aliquam id.</h3>
                  <span class="inline-block font-bold font-heading text-blue-300 uppercase">15 May 2021</span>
                </div>
              </div>
            </div>
          </a>
        </div>
        <div class="w-full lg:w-1/2 h-full px-8 mb-12 lg:mb-0">
            <div class="relative">
              <a class="hidden lg:block absolute z-10 bottom-0 right-0 xl:right-1/2 xl:transform xl:translate-x-1/2 lg:mb-10 lg:mr-12 inline-block px-8 py-2 bg-white rounded-md font-bold font-heading text-gray-400 hover:text-orange-300 uppercase tracking-widest" href="#">Summer</a>
              <a class="group block bg-gray-50" href="#">
                <div class="h-80">
                  <img class="h-full w-full object-cover" src="yofte-assets/images/placeholder-surfboard-stands.png" alt="">
                </div>
                <div class="relative">
                  <div class="absolute bottom-0 left-0 ml-12 w-44 py-px bg-blue-300 group-hover:bg-orange-300"></div>
                  <div class="flex items-center">
                    <div class="p-6 lg:pl-16 lg:py-12 lg:pr-12">
                      <h3 class="mb-8 lg:mb-10 text-3xl lg:text-4xl font-bold font-heading">Beneath vestibulum lorem sed risus ultricies tristique nulla aliquet enim.</h3>
                      <p class="mb-12">Fusce pharetra lectus felis, eget temp lorem ipsum.</p>
                      <span class="inline-block font-bold font-heading text-blue-300 uppercase">15 May 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
          </div>
      </div>
    <div><a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block bg-orange-300 hover:bg-orange-400 text-white font-bold font-heading py-5 px-8 rounded-md uppercase" href="#">Show More</a></div>
  </div>
</section>