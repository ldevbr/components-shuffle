<section x-data="{ activeSlide: 1, slideCount: 2 }" class="py-12 md:py-24 bg-neutral-50">
  <div class="container mx-auto px-4">
    <div class="px-8 lg:px-24">
      <div class="mb-16 md:mb-32 max-w-5xl mx-auto text-center">
        <h1 class="relative mb-16 text-6xl sm:text-9xl xl:text-11xl font-semibold font-heading">
          <span class="mr-3">Innovate, educate, and</span>
          <span class="relative inline-block">
            <span class="relative z-10">Dominate Online</span>
            <span class="absolute -bottom-2 left-0 h-2.5 w-full bg-green-200 rounded-full"></span>
          </span>
        </h1>
        <p class="text-xl text-neutral-600 font-medium tracking-tight">Unlock the power of data with our advanced analytics tools. Gain actionable insights into customer behavior, market trends, and campaign performance, allowing you to make informed decisions and optimize your digital strategy.</p>
      </div>
      <div class="relative">
        <a x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount" class="absolute z-10 top-1/2 -left-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-neutral-900 hover:bg-opacity-80 rounded-lg transition duration-200" href="#">
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 18L10.2915 16.7463L3.4452 9.9L18 9.9L18 8.1L3.4452 8.1L10.2726 1.2726L9 3.02789e-06L7.86805e-07 9L9 18Z" fill="white"></path>
          </svg>
        </a>
        <a x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1" class="absolute z-10 top-1/2 -right-6 transform -translate-y-1/2 flex items-center justify-center w-12 h-16 bg-neutral-900 hover:bg-opacity-80 rounded-lg transition duration-200" href="#">
          <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd" clip-rule="evenodd" d="M9 0L7.7085 1.2537L14.5548 8.1L0 8.1L0 9.9L14.5548 9.9L7.7274 16.7274L9 18L18 9L9 0Z" fill="white"></path>
          </svg>
        </a>
        <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
            <div class="inline-block w-full whitespace-normal">
              <div class="flex md:flex-wrap -m-2 md:mb-16">
                <div class="flex-shrink-0 w-full lg:w-1/2 xl:w-2/3 p-2">
                  <div class="px-10 py-14 h-full bg-white rounded-5xl">
                    <h4 class="mb-16 text-4xl font-semibold tracking-tight font-heading">Customized Campaigns</h4>
                    <div class="flex flex-wrap -m-10">
                      <div class="w-full lg:w-auto p-10">
                        <img class="object-cover" style="height: 403px;" src="mirga-assets/images/features/man2.png" alt="">
                      </div>
                      <div class="w-full lg:flex-1 p-10">
                        <h5 class="mb-6 text-2xl font-semibold tracking-tight font-heading">Tailor your marketing approach with our customizable campaigns.</h5>
                        <p class="mb-6 text-xl text-neutral-600 font-medium">We work closely with you to understand your unique goals and audience, designing personalized strategies that ensure your message reaches the right people at the right time.</p>
                        <p class="mb-10 text-xl text-neutral-600 font-medium">Tailor your marketing approach with our customizable campaigns.</p>
                        <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Learn More</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex-shrink-0 w-full lg:w-1/2 xl:w-1/3 p-2">
                  <div class="px-10 py-14 h-full bg-white rounded-5xl">
                    <h4 class="mb-8 text-4xl font-semibold tracking-tight font-heading">Customer Support</h4>
                    <p class="mb-10 text-xl text-neutral-600 font-medium">We're here for you around the clock. Our dedicated support team is ready to assist with any questions or concerns you may have.</p>
                    <img class="mb-8 object-cover h-64" src="mirga-assets/images/features/woman.png" alt="">
                    <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Learn More</a>
                  </div>
                </div>
              </div>
            </div>
            <div class="inline-block w-full whitespace-normal">
              <div class="flex md:flex-wrap -m-2 md:mb-16">
                <div class="flex-shrink-0 w-full lg:w-1/2 xl:w-2/3 p-2">
                  <div class="px-10 py-14 h-full bg-white rounded-5xl">
                    <h4 class="mb-16 text-4xl font-semibold tracking-tight font-heading">Customized Campaigns</h4>
                    <div class="flex flex-wrap -m-10">
                      <div class="w-full lg:w-auto p-10">
                        <img class="object-cover" style="height: 403px;" src="mirga-assets/images/features/man2.png" alt="">
                      </div>
                      <div class="w-full lg:flex-1 p-10">
                        <h5 class="mb-6 text-2xl font-semibold tracking-tight font-heading">Customize Your Marketing Strategy for Optimal Impact!</h5>
                        <p class="mb-6 text-xl text-neutral-600 font-medium">Collaborate with us to tailor your marketing approach and create campaigns that resonate with your specific goals and target audience. Our dedicated team works closely with you to craft personalized strategies.</p>
                        <p class="mb-10 text-xl text-neutral-600 font-medium">Why settle for a one-size-fits-all solution?</p>
                        <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Learn More</a>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="flex-shrink-0 w-full lg:w-1/2 xl:w-1/3 p-2">
                  <div class="px-10 py-14 h-full bg-white rounded-5xl">
                    <h4 class="mb-8 text-4xl font-semibold tracking-tight font-heading">Customer Support</h4>
                    <p class="mb-10 text-xl text-neutral-600 font-medium">Our committed customer support team is at your service 24/7, ready to address any queries or issues you might encounter.</p>
                    <img class="mb-8 object-cover h-64" src="mirga-assets/images/features/woman.png" alt="">
                    <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Learn More</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="flex flex-wrap justify-center -m-2">
          <div class="w-auto p-2"><a x-on:click.prevent="activeSlide = 1" :class="{'bg-neutral-900': activeSlide === 1}" class="inline-block w-2 h-2 bg-neutral-100 rounded-full" href="#"></a></div>
          <div class="w-auto p-2"><a x-on:click.prevent="activeSlide = 2" :class="{'bg-neutral-900': activeSlide === 2}" class="inline-block w-2 h-2 bg-neutral-100 rounded-full" href="#"></a></div>
        </div>
      </div>
    </div>
  </div>
</section>