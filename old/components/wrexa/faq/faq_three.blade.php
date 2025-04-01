<section class="py-24 md:py-40 bg-gray-900 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto mb-24 md:mb-40">
    <div class="flex items-center mb-32">
      <span class="font-heading text-xl text-white">04</span>
      <div class="mx-4 rounded-full bg-gray-200 h-1 w-1"></div>
      <span class="font-heading text-xl text-white">FAQ’s</span>
    </div>
    <div class="max-w-2xl mx-auto text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl text-white mb-16">Got some more question?</h1>
      <p class="text-white mb-2">Get your answers below!</p>
      <span class="inline-block">
        <svg width="17" height="20" viewBox="0 0 17 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M17 11.2782L15.4966 9.73549L9.5625 15.8244L9.5625 -3.25103e-07L7.4375 -4.1799e-07L7.4375 15.8244L1.50344 9.73549L-4.92984e-07 11.2782L8.5 20L17 11.2782Z" fill="white"></path>
        </svg>
      </span>
    </div>
  </div>
  <div class="flex items-start relative mb-20">
    <div class="hidden 3xl:block -ml-80 -mt-32 flex-shrink-0 max-w-lg py-14 pl-12 pr-20 mr-6 border border-gray-800 rounded">
      <h4 class="font-heading text-3xl text-white mb-16">Can I change my plan?</h4>
      <p class="text-gray-500">“A real nice tools and app. It comes with a few free plug-ins that will be more than enough for beginners. For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but Wressa makes it quite easy to set them up.”</p>
    </div>
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap md:flex-nowrap justify-center">
        <div class="hidden md:block self-center px-4">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block">
            <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                  <div class="inline-flex justify-center w-full">
                    <div class="xl:flex-shrink-0 max-w-lg py-14 px-8 xl:pl-12 xl:pr-20 xl:mt-24 xl:mr-6 border border-gray-800 rounded">
                      <h4 class="font-heading text-3xl text-white mb-16">Can I change my plan?</h4>
                      <p class="text-gray-500">“A real nice tools and app. It comes with a few free plug-ins that will be more than enough for beginners. For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but Wressa makes it quite easy to set them up.”</p>
                    </div>
                    <div class="hidden xl:block flex-shrink-0 self-start max-w-lg py-14 pl-12 pr-20 border border-gray-800 rounded">
                      <h4 class="font-heading text-3xl text-white mb-16">How dou I change my account email?</h4>
                      <p class="text-gray-500">“For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but Wressa makes it quite easy to set them up.”</p>
                    </div>
                  </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                  <div class="inline-flex justify-center w-full">
                    <div class="xl:flex-shrink-0 max-w-lg py-14 px-8 xl:pl-12 xl:pr-20 xl:mt-24 xl:mr-6 border border-gray-800 rounded">
                      <h4 class="font-heading text-3xl text-white mb-16">Mastering the Basics</h4>
                      <p class="text-gray-500">“Unlocking the potential of your toolset. With its intuitive interface and built-in features, mastering the basics is a breeze. Dive into the free plug-ins included and discover a world of possibilities. Ready to elevate your skills?”</p>
                    </div>
                    <div class="hidden xl:block flex-shrink-0 self-start max-w-lg py-14 pl-12 pr-20 border border-gray-800 rounded">
                      <h4 class="font-heading text-3xl text-white mb-16">Expanding Your Toolkit</h4>
                      <p class="text-gray-500">“Enhance your creativity with supplementary plug-ins. Delve into the vast array of options available, tailored to suit every level of expertise. Whether you're a novice or seasoned user, Wressa offers a seamless pathway to expand your toolkit.”</p>
                    </div>
                  </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full">
                  <div class="inline-flex justify-center w-full">
                    <div class="inline-flex justify-center w-full whitespace-normal">
                        <div class="xl:flex-shrink-0 max-w-lg py-14 px-8 xl:pl-12 xl:pr-20 xl:mt-24 xl:mr-6 border border-gray-800 rounded">
                          <h4 class="font-heading text-3xl text-white mb-16">Maximizing Efficiency</h4>
                          <p class="text-gray-500">“Streamline your workflow with advanced plug-ins. Elevate your productivity and efficiency with specialized tools designed to meet your needs. Wressa facilitates seamless integration, allowing you to effortlessly enhance your workflow.”</p>
                        </div>
                        <div class="hidden xl:block flex-shrink-0 self-start max-w-lg py-14 pl-12 pr-20 border border-gray-800 rounded">
                          <h4 class="font-heading text-3xl text-white mb-16">Customizing Your Experience</h4>
                          <p class="text-gray-500">“Tailoring your toolkit to suit your unique requirements. Unleash your creativity with personalized plug-ins, meticulously curated to enhance your user experience. Whether you're a novice or expert, Wressa empowers you to customize your journey.”</p>
                        </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
        <div class="hidden md:block self-center px-4">
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
            <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
        <div class="w-full px-4 mt-16 text-center md:hidden">
          <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block mr-4">
            <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 18L1 10L9 2" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
          <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
            <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M2 2L11 10L2 18" stroke="white" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="hidden 3xl:block -mr-80 -mt-24 flex-shrink-0 max-w-lg py-14 pl-12 pr-20 border border-gray-800 rounded">
      <h4 class="font-heading text-3xl text-white mb-16">Can I change my plan?</h4>
      <p class="text-gray-500">“A real nice tools and app. It comes with a few free plug-ins that will be more than enough for beginners. For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but Wressa makes it quite easy to set them up.”</p>
    </div>
  </div>
  <div class="container px-4 mx-auto text-center"><a class="inline-block px-7 py-4 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Have other questions?</a></div>
</section>