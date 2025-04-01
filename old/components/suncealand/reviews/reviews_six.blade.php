<section class="py-20 md:py-40 bg-yellowGray-50 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="max-w-md mx-auto mb-20 text-center">
      <div class="inline-flex items-center px-5 py-2 bg-white rounded-full mb-8">
        <span class="block w-2 h-2 mr-2 rounded-full bg-blue-500"></span>
        <span class="uppercase text-sm font-medium tracking-tight">CUSTOMER REVIEWS</span>
      </div>
      <h1 class="font-heading text-6xl font-semibold mb-10">New customer reviews</h1>
    </div>
    <div class="flex flex-wrap md:flex-nowrap justify-center -mx-4">
      <div class="w-full md:w-1/4 xl:w-auto px-4 mb-12 md:mb-0">
        <div class="flex flex-wrap md:flex-col items-center justify-center">
          <a x-on:click.prevent="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-flex items-center justify-center transform hover:scale-125 w-20 h-20 rounded-full border border-gray-50 transition duration-300" :class="{ 'w-20 h-20 rounded-full border border-gray-50': activeSlide == 0 }" href="#">
            <img class="rounded-full object-cover w-16 h-16" :class="{ 'w-12 h-12': activeSlide != 0, 'w-16 h-16': activeSlide == 0 }" src="suncealand-assets/images/avatar-review-man.png" alt="">
          </a>
          <div class="inline-block md:hidden mx-1 sm:mx-2 h-1 w-4 sm:w-5 bg-gray-50 rounded-md"></div>
          <div class="hidden md:inline-block my-2 w-1 h-5 bg-gray-50 rounded-md"></div>
          <a x-on:click.prevent="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-flex items-center justify-center transform hover:scale-125 transition duration-300" :class="{ 'w-20 h-20 rounded-full border border-gray-50': activeSlide == 1 }" href="#">
            <img class="rounded-full object-cover w-12 h-12" :class="{ 'w-12 h-12': activeSlide != 1 , 'w-16 h-16': activeSlide == 1 }" src="suncealand-assets/images/avatar-circle-column-reviews1.png" alt="">
          </a>
          <div class="inline-block md:hidden mx-1 sm:mx-2 h-1 w-4 sm:w-5 bg-gray-50 rounded-md"></div>
          <div class="hidden md:inline-block my-2 w-1 h-5 bg-gray-50 rounded-md"></div>
          <a x-on:click.prevent="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-flex items-center justify-center transform hover:scale-125 transition duration-300" :class="{ 'w-20 h-20 rounded-full border border-gray-50': activeSlide == 2 }" href="#">
            <img class="rounded-full object-cover w-12 h-12" :class="{ 'w-12 h-12': activeSlide != 2, 'w-16 h-16': activeSlide == 2 }" src="suncealand-assets/images/avatar-circle-column-reviews3.png" alt="">
          </a>
          <div class="hidden md:inline-block mx-1 sm:mx-2 h-1 w-4 sm:w-5 bg-gray-50 rounded-md"></div>
        </div>
      </div>
      <div class="w-full md:w-3/4 xl:w-auto px-4">
        <div class="bg-white rounded-3xl">
          <div class="pt-10 pb-4 px-6 sm:px-16 border-b border-yellowGray-50">
            <div :class="{ 'hidden': activeSlide != 0 }" class="flex items-center">
              <h4 class="mr-6 text-2xl font-medium">Glen Harres</h4>
              <span class="text-xs">Spotify, Junior Designer</span>
            </div>
            <div :class="{ 'hidden': activeSlide != 1 }" class="hidden flex items-center">
              <h4 class="mr-6 text-2xl font-medium">Jenna Park</h4>
              <span class="text-xs">Adobe, Marketing Coordinator</span>
            </div>
            <div :class="{ 'hidden': activeSlide != 2 }" class="hidden flex items-center">
              <h4 class="mr-6 text-2xl font-medium">Marcus Wong</h4>
              <span class="text-xs">Microsoft, Software Engineer</span>
            </div>
          </div>
          <div class="pt-8 pb-14 px-6 sm:px-16 border-b border-yellowGray-50">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -mx-4">
                    <div x-ref="slide1" class="flex-shrink-0 w-full px-4">
                        <div class="flex flex-wrap items-start">
                          <div class="w-full xl:w-2/3 mb-12 xl:mb-0">
                            <div class="relative pt-12 md:pt-0 md:pl-16 md:pr-20">
                              <span class="absolute top-0 left-0">
                                <svg width="29" height="41" viewBox="0 0 29 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M22.536 9.016C23.64 9.016 24.576 9.256 25.344 9.736C26.16 10.168 26.832 10.744 27.36 11.464C27.888 12.232 28.248 13.12 28.44 14.128C28.68 15.136 28.8 16.12 28.8 17.08C28.8 19.432 28.176 21.616 26.928 23.632C25.728 25.648 23.856 27.256 21.312 28.456L20.664 27.16C22.056 26.536 23.256 25.624 24.264 24.424C25.32 23.176 25.92 21.88 26.064 20.536C26.256 19.672 26.256 18.856 26.064 18.088C25.104 19.048 23.856 19.528 22.32 19.528C20.832 19.528 19.584 19.072 18.576 18.16C17.568 17.248 17.064 15.952 17.064 14.272C17.064 12.736 17.568 11.488 18.576 10.528C19.632 9.52 20.952 9.016 22.536 9.016ZM8.568 9.016C9.672 9.016 10.608 9.256 11.376 9.736C12.192 10.168 12.864 10.744 13.392 11.464C13.92 12.232 14.28 13.12 14.472 14.128C14.712 15.136 14.832 16.12 14.832 17.08C14.832 19.432 14.208 21.616 12.96 23.632C11.76 25.648 9.888 27.256 7.344 28.456L6.696 27.16C8.088 26.536 9.288 25.624 10.296 24.424C11.352 23.176 11.952 21.88 12.096 20.536C12.288 19.672 12.288 18.856 12.096 18.088C11.136 19.048 9.888 19.528 8.352 19.528C6.864 19.528 5.616 19.072 4.608 18.16C3.6 17.248 3.096 15.952 3.096 14.272C3.096 12.736 3.6 11.488 4.608 10.528C5.664 9.52 6.984 9.016 8.568 9.016Z" fill="#9CD0FF"></path>
                                </svg>
                              </span>
                              <div class="max-w-lg">
                                <p class="text-2xl leading-9 mb-8">Tried a lot, find the best Tried a lot. Choose this one. A real nice tools and app. It comes with a few free plug-ins that will be more than enough for beginners.</p>
                                <p class="text-xs">Donec non 24 september For more advansed users, you'll need to get a few more plug-ins for an extra cost on 3rd party websites, but suncealand makes it quite easy to set them up.</p>
                              </div>
                            </div>
                          </div>
                          <div class="w-full xl:w-1/3">
                            <div class="flex items-center justify-center">
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <span class="ml-6 text-2xl font-semibold">4.9</span>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full px-4">
                        <div class="flex flex-wrap items-start">
                          <div class="w-full xl:w-2/3 mb-12 xl:mb-0">
                            <div class="relative pt-12 md:pt-0 md:pl-16 md:pr-20">
                              <span class="absolute top-0 left-0">
                                <svg width="29" height="41" viewBox="0 0 29 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M22.536 9.016C23.64 9.016 24.576 9.256 25.344 9.736C26.16 10.168 26.832 10.744 27.36 11.464C27.888 12.232 28.248 13.12 28.44 14.128C28.68 15.136 28.8 16.12 28.8 17.08C28.8 19.432 28.176 21.616 26.928 23.632C25.728 25.648 23.856 27.256 21.312 28.456L20.664 27.16C22.056 26.536 23.256 25.624 24.264 24.424C25.32 23.176 25.92 21.88 26.064 20.536C26.256 19.672 26.256 18.856 26.064 18.088C25.104 19.048 23.856 19.528 22.32 19.528C20.832 19.528 19.584 19.072 18.576 18.16C17.568 17.248 17.064 15.952 17.064 14.272C17.064 12.736 17.568 11.488 18.576 10.528C19.632 9.52 20.952 9.016 22.536 9.016ZM8.568 9.016C9.672 9.016 10.608 9.256 11.376 9.736C12.192 10.168 12.864 10.744 13.392 11.464C13.92 12.232 14.28 13.12 14.472 14.128C14.712 15.136 14.832 16.12 14.832 17.08C14.832 19.432 14.208 21.616 12.96 23.632C11.76 25.648 9.888 27.256 7.344 28.456L6.696 27.16C8.088 26.536 9.288 25.624 10.296 24.424C11.352 23.176 11.952 21.88 12.096 20.536C12.288 19.672 12.288 18.856 12.096 18.088C11.136 19.048 9.888 19.528 8.352 19.528C6.864 19.528 5.616 19.072 4.608 18.16C3.6 17.248 3.096 15.952 3.096 14.272C3.096 12.736 3.6 11.488 4.608 10.528C5.664 9.52 6.984 9.016 8.568 9.016Z" fill="#9CD0FF"></path>
                                </svg>
                              </span>
                              <div class="max-w-lg">
                                <p class="text-2xl leading-9 mb-8">After extensive research and experimentation, I found the ultimate solution. This tool surpasses all others with its intuitive interface and powerful features.</p>
                                <p class="text-xs">Nullam tincidunt, ante at faucibus tincidunt, sem est dignissim risus, eget bibendum justo ligula eu dolor</p>
                              </div>
                            </div>
                          </div>
                          <div class="w-full xl:w-1/3">
                            <div class="flex items-center justify-center">
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <span class="ml-6 text-2xl font-semibold">4.2</span>
                            </div>
                          </div>
                        </div>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full px-4">
                        <div class="flex flex-wrap items-start">
                          <div class="w-full xl:w-2/3 mb-12 xl:mb-0">
                            <div class="relative pt-12 md:pt-0 md:pl-16 md:pr-20">
                              <span class="absolute top-0 left-0">
                                <svg width="29" height="41" viewBox="0 0 29 41" fill="none" xmlns="http://www.w3.org/2000/svg">
                                  <path d="M22.536 9.016C23.64 9.016 24.576 9.256 25.344 9.736C26.16 10.168 26.832 10.744 27.36 11.464C27.888 12.232 28.248 13.12 28.44 14.128C28.68 15.136 28.8 16.12 28.8 17.08C28.8 19.432 28.176 21.616 26.928 23.632C25.728 25.648 23.856 27.256 21.312 28.456L20.664 27.16C22.056 26.536 23.256 25.624 24.264 24.424C25.32 23.176 25.92 21.88 26.064 20.536C26.256 19.672 26.256 18.856 26.064 18.088C25.104 19.048 23.856 19.528 22.32 19.528C20.832 19.528 19.584 19.072 18.576 18.16C17.568 17.248 17.064 15.952 17.064 14.272C17.064 12.736 17.568 11.488 18.576 10.528C19.632 9.52 20.952 9.016 22.536 9.016ZM8.568 9.016C9.672 9.016 10.608 9.256 11.376 9.736C12.192 10.168 12.864 10.744 13.392 11.464C13.92 12.232 14.28 13.12 14.472 14.128C14.712 15.136 14.832 16.12 14.832 17.08C14.832 19.432 14.208 21.616 12.96 23.632C11.76 25.648 9.888 27.256 7.344 28.456L6.696 27.16C8.088 26.536 9.288 25.624 10.296 24.424C11.352 23.176 11.952 21.88 12.096 20.536C12.288 19.672 12.288 18.856 12.096 18.088C11.136 19.048 9.888 19.528 8.352 19.528C6.864 19.528 5.616 19.072 4.608 18.16C3.6 17.248 3.096 15.952 3.096 14.272C3.096 12.736 3.6 11.488 4.608 10.528C5.664 9.52 6.984 9.016 8.568 9.016Z" fill="#9CD0FF"></path>
                                </svg>
                              </span>
                              <div class="max-w-lg">
                                <p class="text-2xl leading-9 mb-8">With a plethora of options on the market, I meticulously evaluated each one before finding the gem among them.</p>
                                <p class="text-xs">Tested the Waters, Anchored with the Best</p>
                              </div>
                            </div>
                          </div>
                          <div class="w-full xl:w-1/3">
                            <div class="flex items-center justify-center">
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg class="mr-1" width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 8.70844H13.6583L11 0.458435L8.34166 8.70844H0L6.80168 13.5484L4.19835 21.5418L11 16.5918L17.8017 21.5418L15.1983 13.5484L22 8.70844Z" fill="#9CCFFF"></path>
                                <defs><rect width="22" height="22" fill="white"></rect></defs>
                              </svg>
                              <span class="ml-6 text-2xl font-semibold">4.5</span>
                            </div>
                          </div>
                        </div>
                    </div>
                </div>
            </div>
          </div>
          <div class="flex py-8 items-center justify-center">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="group inline-flex items-center justify-center h-6 w-6 rounded-full">
              <div class="p-1 transform group-hover:scale-150 bg-blueGray-50 group-hover:bg-indigo-200 rounded-full">
                <div class="group-hover:block w-1.5 h-1.5 bg-indigo-500 rounded-full"></div>
              </div>
            </button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="group inline-flex items-center justify-center h-6 w-6 rounded-full">
              <div class="p-1 transform group-hover:scale-150 bg-blueGray-50 group-hover:bg-indigo-200 rounded-full">
                <div class="group-hover:block w-1.5 h-1.5 bg-indigo-500 rounded-full"></div>
              </div>
            </button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="group inline-flex items-center justify-center h-6 w-6 rounded-full">
              <div class="p-1 transform group-hover:scale-150 bg-blueGray-50 group-hover:bg-indigo-200 rounded-full">
                <div class="group-hover:block w-1.5 h-1.5 bg-indigo-500 rounded-full"></div>
              </div>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>