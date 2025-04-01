<section class="py-12 md:py-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/3 px-4 mt-12 md:mt-0 order-last md:order-first">
        <div class="flex flex-row order-last md:order-first justify-center md:justify-start">
          <div class="flex flex-col justify-center space-y-2 mr-8">
            <button class="inline-block rounded-full bg-blue-600 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 0, 'bg-blue-600': activeSlide == 0 }" x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0"></button>
            <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 1, 'bg-blue-600': activeSlide == 1 }" x-on:click="activeSlide = 1, slideWidth = $refs['slide1'].offsetWidth * 1"></button>
            <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2 mr-2" :class="{ 'bg-blueGray-200': activeSlide != 2, 'bg-blue-600': activeSlide == 2 }" x-on:click="activeSlide = 2, slideWidth = $refs['slide1'].offsetWidth * 2"></button>
            <button class="inline-block rounded-full bg-blueGray-200 h-2 w-2" :class="{ 'bg-blueGray-200': activeSlide != 3, 'bg-blue-600': activeSlide == 3 }" x-on:click="activeSlide = 3, slideWidth = $refs['slide1'].offsetWidth * 3"></button>
          </div>
          <div class="relative">
            <div class="absolute bg-blue-600" style="top: 3%; left: 7%; width: 87%; height: 94%;">
              <img class="object-cover w-full h-full" src="metis-assets/placeholders/metis-mobile.png" alt="">
            </div>
            <img class="relative mx-auto" src="metis-assets/elements/iphone.png" alt="">
          </div>
        </div>
      </div>
      <div class="w-full md:w-2/3 lg:max-w-lg px-4">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-10">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-10">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor</h2>
                          <p class="leading-loose text-blueGray-400">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis. Quisque vitae nulla malesuada, auctor arcu vitae, luctus nisi.</p>
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            <img class="rounded-lg" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=80">
                            <div class="absolute inset-0 flex items-center justify-center">
                              <a class="flex items-center justify-center w-8 h-8 bg-white rounded-full text-blue-600" href="#">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </a>
                            </div>
                          </div>
                          <div class="ml-8 w-3/5">
                            <p class="text-blueGray-400 leading-relaxed">5 Simple Knowledge <b>Base SEO Tips</b> Anyone Can Follow</p>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-10">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading">Vivamus auctor lacus non ligula rutrum</h2>
                          <p class="leading-loose text-blueGray-400">Vivamus auctor lacus non ligula rutrum, sed consectetur libero tempor. Nullam vel tristique enim.</p>
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            <img class="rounded-lg" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=80">
                            <div class="absolute inset-0 flex items-center justify-center">
                              <a class="flex items-center justify-center w-8 h-8 bg-white rounded-full text-blue-600" href="#">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </a>
                            </div>
                          </div>
                          <div class="ml-8 w-3/5">
                            <p class="text-blueGray-400 leading-relaxed">Effortless Ways to Boost <b>Your Knowledge</b> Base SEO</p>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-10">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading">Integer posuere mauris eget enim consequat</h2>
                          <p class="leading-loose text-blueGray-400">Integer posuere mauris eget enim consequat, sed cursus lorem volutpat. Duis sit amet turpis auctor, blandit magna nec.</p>
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            <img class="rounded-lg" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=80">
                            <div class="absolute inset-0 flex items-center justify-center">
                              <a class="flex items-center justify-center w-8 h-8 bg-white rounded-full text-blue-600" href="#">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </a>
                            </div>
                          </div>
                          <div class="ml-8 w-3/5">
                            <p class="text-blueGray-400 leading-relaxed">Maximizing Knowledge Base Visibility: <b>SEO Tips</b> for Beginners</p>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-10">
                    <div class="flex h-full">
                      <div class="my-auto">
                        <div class="mb-8">
                          <h2 class="mb-6 text-3xl md:text-4xl font-bold font-heading">Fusce dapibus sem ac leo consequat</h2>
                          <p class="leading-loose text-blueGray-400">Fusce dapibus sem ac leo consequat, sed dignissim justo congue. Sed ornare quam non ipsum rhoncus.</p>
                        </div>
                        <div class="flex items-center">
                          <div class="relative w-2/5">
                            <img class="rounded-lg" src="https://images.unsplash.com/photo-1551434678-e076c223a692?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=80">
                            <div class="absolute inset-0 flex items-center justify-center">
                              <a class="flex items-center justify-center w-8 h-8 bg-white rounded-full text-blue-600" href="#">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                              </a>
                            </div>
                          </div>
                          <div class="ml-8 w-3/5">
                            <p class="text-blueGray-400 leading-relaxed">Simple Steps to <b>Improve Knowledge</b> Base SEO</p>
                          </div>
                        </div>
                      </div>
                    </div>
                </div>
            </div>
        </div>
      </div>
    </div>
  </div>
</section>