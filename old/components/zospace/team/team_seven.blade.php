<section class="relative py-20 2xl:py-40 bg-gray-800 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="absolute top-0 left-0 -ml-64 -mt-96" src="zospace-assets/lines/circle.svg" alt="">
  <img class="absolute bottom-0 right-0 -mr-64 -mb-40" src="zospace-assets/lines/circle.svg" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-4xl mx-auto">
      <h2 class="mb-20 text-5xl font-bold font-heading text-white">Our Team</h2>
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-10">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap -mx-5 mb-20">
                  <div class="w-full lg:w-1/2 px-5 mb-10 lg:mb-0">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Lea Herrera</h3>
                          <p class="mb-10 text-lg text-white font-bold">UX Designer</p>
                          <p class="text-lg text-gray-300">The time, this accumsan augue, posuere posuere elit lorem.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 px-5">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Maxi Svennson</h3>
                          <p class="mb-10 text-lg text-white font-bold">Social Media</p>
                          <p class="text-lg text-gray-300">It’s over, maecenas tincidunt malesuada do sit amet.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap -mx-5 mb-20">
                  <div class="w-full lg:w-1/2 px-5 mb-10 lg:mb-0">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Mia Nguyen</h3>
                          <p class="mb-10 text-lg text-white font-bold">Product Designer</p>
                          <p class="text-lg text-gray-300">Vivamus gravida leo eget erat fermentum, nec maximus sapien consequat.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 px-5">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Alex Bennett</h3>
                          <p class="mb-10 text-lg text-white font-bold">User Experience Architect</p>
                          <p class="text-lg text-gray-300">Nullam vel eros sit amet ipsum feugiat malesuada.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap -mx-5 mb-20">
                  <div class="w-full lg:w-1/2 px-5 mb-10 lg:mb-0">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Carlos Santiago</h3>
                          <p class="mb-10 text-lg text-white font-bold">Interaction Designer</p>
                          <p class="text-lg text-gray-300">Integer aliquam felis vel nisi sagittis, eget molestie ipsum congue.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 px-5">
                    <div class="bg-gray-600 rounded-lg overflow-hidden">
                      <div class="px-12 pt-12 pb-4 text-right">
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                      <div class="flex items-center mb-32">
                        <img class="w-48 h-64 object-cover" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=640" alt="">
                        <div class="pl-12 pr-16">
                          <h3 class="mb-2 text-3xl text-white font-bold font-heading">Rachel Chen</h3>
                          <p class="mb-10 text-lg text-white font-bold">UI/UX Specialist</p>
                          <p class="text-lg text-gray-300">Sed at velit eu mi ullamcorper convallis ac vitae arcu.</p>
                        </div>
                      </div>
                      <button class="w-full py-5 bg-blue-500 hover:bg-blue-600 text-white font-bold transition duration-200">
                        <span>Learn more</span>
                        <span class="inline-block ml-4">
                          <svg class="w-5 h-4" width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M18.7383 1.47293L18.7383 10.93L17.5562 10.93L17.5562 2.89739L0.834948 19.6245L0.00154682 18.7911L16.7228 2.064L9.28125 2.064L9.28125 0.881867L18.1472 0.881866C18.4737 0.881866 18.7383 1.14648 18.7383 1.47293Z" fill="white"></path>
                          </svg>
                        </span>
                      </button>
                    </div>
                  </div>
                </div>
            </div>
        </div>
      </div>
      <div class="text-center">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-flex mr-2 items-center justify-center w-14 h-14 bg-blue-500 hover:bg-blue-600 rounded-full">
          <svg width="7" height="14" viewBox="0 0 7 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M6.84708 12.115C7.05097 12.3207 7.05097 12.6512 6.84708 12.8554C6.64319 13.0596 6.31377 13.0603 6.10987 12.8554L0.152917 6.87493C-0.0509739 6.67074 -0.0509738 6.34026 0.152917 6.13456L6.10988 0.154119C6.31377 -0.0500693 6.64319 -0.0500693 6.84708 0.154119C7.05097 0.359063 7.05097 0.690301 6.84708 0.894489L1.4143 6.50512L6.84708 12.115Z" fill="white"></path>
          </svg>
        </button>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-flex items-center justify-center w-14 h-14 bg-blue-500 hover:bg-blue-600 rounded-full">
          <svg width="7" height="13" viewBox="0 0 7 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.15292 0.901511C-0.0509709 0.696057 -0.0509709 0.365972 0.15292 0.16203C0.356811 -0.0419136 0.686232 -0.0426689 0.890123 0.16203L6.84708 6.13528C7.05097 6.33923 7.05097 6.66931 6.84708 6.87476L0.890121 12.848C0.686231 13.052 0.35681 13.052 0.152919 12.848C-0.050972 12.6433 -0.0509719 12.3125 0.152919 12.1085L5.5857 6.50465L0.15292 0.901511Z" fill="white"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>