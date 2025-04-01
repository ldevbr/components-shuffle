<section class="py-24 bg-blue-800" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center">
      <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden lg:block w-16 h-16 border-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
        </svg>
      </button>
      <div class="max-w-3xl w-full mx-auto flex flex-wrap items-center">
        <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
              <div class="flex flex-wrap items-center">
                <div class="relative w-full lg:w-3/5 mb-6 lg:mb-0 flex flex-wrap items-center justify-between">
                  <div class="hidden lg:block absolute top-0 right-0 mr-20 mt-8">
                    <svg width="204" height="155" viewBox="0 0 204 155" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M119.221 155V91.6208L175.519 0H204L166.909 81.1123L195.721 82.7543V155H119.221ZM0 155V91.6208L56.6299 0H85.1104L48.0195 81.1123L76.5 82.7543V155H0Z" fill="#182885"></path>
                    </svg>
                  </div>
                  <div class="relative flex flex-wrap items-center">
                    <img class="h-52 w-52 mb-6 object-cover object-top" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="">
                    <div class="w-full md:w-auto md:ml-10">
                      <p class="mb-2 text-2xl font-semibold font-heading text-white">Esther Howards</p>
                      <p class="text-blue-300">Product Manager</p>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-2/5">
                    <p class="text-base text-gray-50 leading-relaxed">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Aenean dignissim quam ultricies, placerat tellus sed, laoreet orci. Duis luctus quam ac metus gravida sodales. Sed a ex accumsan, pellentesque sem eget, scelerisque dolor.</p>
                </div>
              </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
              <div class="flex flex-wrap items-center">
                <div class="relative w-full lg:w-3/5 mb-6 lg:mb-0 flex flex-wrap items-center justify-between">
                  <div class="hidden lg:block absolute top-0 right-0 mr-20 mt-8">
                    <svg width="204" height="155" viewBox="0 0 204 155" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M119.221 155V91.6208L175.519 0H204L166.909 81.1123L195.721 82.7543V155H119.221ZM0 155V91.6208L56.6299 0H85.1104L48.0195 81.1123L76.5 82.7543V155H0Z" fill="#182885"></path>
                    </svg>
                  </div>
                  <div class="relative flex flex-wrap items-center">
                    <img class="h-52 w-52 mb-6 object-cover object-top" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="">
                    <div class="w-full md:w-auto md:ml-10">
                      <p class="mb-2 text-2xl font-semibold font-heading text-white">Sarah Johnson</p>
                      <p class="text-blue-300">Graphic Designer</p>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-2/5">
                  <p class="text-base text-gray-50 leading-relaxed">Fusce efficitur libero vel magna posuere, eget blandit magna tincidunt. Sed in risus vel lorem congue feugiat nec sed velit. Vivamus nec dolor ut justo ullamcorper interdum sit amet sed purus. Nulla facilisi.</p>
                </div>
              </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
              <div class="flex flex-wrap items-center">
                <div class="relative w-full lg:w-3/5 mb-6 lg:mb-0 flex flex-wrap items-center justify-between">
                  <div class="hidden lg:block absolute top-0 right-0 mr-20 mt-8">
                    <svg width="204" height="155" viewBox="0 0 204 155" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M119.221 155V91.6208L175.519 0H204L166.909 81.1123L195.721 82.7543V155H119.221ZM0 155V91.6208L56.6299 0H85.1104L48.0195 81.1123L76.5 82.7543V155H0Z" fill="#182885"></path>
                    </svg>
                  </div>
                  <div class="relative flex flex-wrap items-center">
                    <img class="h-52 w-52 mb-6 object-cover object-top" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=700&amp;q=80" alt="">
                    <div class="w-full md:w-auto md:ml-10">
                      <p class="mb-2 text-2xl font-semibold font-heading text-white">Alex Miller</p>
                      <p class="text-blue-300">Web Developer</p>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-2/5">
                  <p class="text-base text-gray-50 leading-relaxed">Curabitur blandit felis ut eleifend ultricies. Integer et est sit amet eros fermentum bibendum. Fusce at nisi ac ligula consequat posuere. Vivamus non leo nec lacus consectetur tristique.</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="hidden lg:block w-16 h-16 border-2 border-yellow-300 hover:border-yellow-400 text-yellow-300 hover:text-yellow-400">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
    <div class="flex justify-center lg:hidden my-4 pt-4">
      <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-12 h-12 mr-2 border-2 border-yellow-500 text-yellow-500">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
        </svg>
      </button>
      <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-12 h-12 border-2 border-yellow-500 text-yellow-500">
        <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
        </svg>
      </button>
    </div>
  </div>
</section>