<section class="relative bg-blue-800 py-24" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap items-center mb-12 pb-16 border-b border-blue-500">
      <h2 class="mb-6 lg:mb-0 text-5xl font-bold text-white">Lorem ipsum</h2>
      <div class="ml-auto flex flex-row border-2 border-yellow-300">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-16 h-16 border-r-2 border-yellow-300 hover:bg-blue-900 text-yellow-300">
          <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M8.75 0L11.25 2.5L5.75 8L11.25 13.5L8.75 16L0.75 8L8.75 0Z" fill="currentColor"></path>
          </svg>
        </button>
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-16 h-16 hover:bg-blue-900 text-yellow-300">
          <svg class="mx-auto" width="12" height="16" viewBox="0 0 12 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.25 0L0.75 2.5L6.25 8L0.75 13.5L3.25 16L11.25 8L3.25 0Z" fill="currentColor"></path>
          </svg>
        </button>
      </div>
    </div>
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                <div class="flex flex-wrap -mx-5">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Take care to develop resources continually and integrity</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1593776805861-74972b600999?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Change of access</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Take care to develop resources continually and integrity</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1614648718611-0635f29016cb?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Frequent authentication</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <p class="mb-6 text-base text-blue-300">Take care to develop resources continually and integrity</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1536851101967-55988a52f455?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">List of regular users</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                <div class="flex flex-wrap -mx-5">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Embracing Growth: Nurturing Talent and Transparency</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1593776805861-74972b600999?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Frequent authentication</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Embracing Growth: Nurturing Talent and Transparency</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1614648718611-0635f29016cb?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Change of access</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <p class="mb-6 text-base text-blue-300">Embracing Growth: Nurturing Talent and Transparency</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1536851101967-55988a52f455?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">List of regular users</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                <div class="flex flex-wrap -mx-5">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Cultivating Innovation: Investing in Skills and Honesty</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1593776805861-74972b600999?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">List of regular users</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <p class="mb-6 text-base text-blue-300">Cultivating Innovation: Investing in Skills and Honesty</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1614648718611-0635f29016cb?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Change of access</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <p class="mb-6 text-base text-blue-300">Cultivating Innovation: Investing in Skills and Honesty</p>
                    <img class="w-full h-96" src="https://images.unsplash.com/photo-1536851101967-55988a52f455?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
                    <a class="flex items-center px-10 h-24 bg-white hover:bg-blue-50" href="#">
                      <h3 class="text-xl font-semibold uppercase text-blue-500 font-heading">Frequent authentication</h3>
                      <svg class="flex-shrink-0 ml-auto" width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8 16L6.59 14.59L12.17 9L3.93402e-07 9L3.0598e-07 7L12.17 7L6.58 1.42L8 -3.49691e-07L16 8L8 16Z" fill="#3C74F9"></path>
                      </svg>
                    </a>
                  </div>
                </div>
            </div>
        </div>
    </div>
  </div>
</section>