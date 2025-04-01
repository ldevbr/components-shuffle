<section class="relative py-20 2xl:py-40 bg-gray-800 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <img class="absolute top-0 left-0 -mt-80 -ml-96" src="zospace-assets/lines/circle.svg" alt="">
  <img class="absolute bottom-0 right-0 h-full -mb-40 -mr-96" src="zospace-assets/lines/circle.svg" alt="">
  <div class="relative container px-4 mx-auto">
    <h2 class="mb-24 text-center text-5xl font-bold font-heading text-white">Our Team</h2>
    <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap justify-center -mx-5 mb-20">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-top" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Léa Herrera</h3>
                      <p class="mb-10 text-white">UX Designer</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">The time, this accumsan sad augue, posuere posuere elit lorem see!</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Maxi Svennson</h3>
                      <p class="mb-10 text-white">Social Media</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">The time, this accumsan sad augue, posuere posuere elit lorem see!</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.unsplash.com/photo-1615803795804-06a0c2a0030e?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Oliver Haller</h3>
                      <p class="mb-10 text-white">Co-Founder</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">The time, this accumsan sad augue, posuere posuere elit lorem see!</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap justify-center -mx-5 mb-20">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-top" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Mia Nguyen</h3>
                      <p class="mb-10 text-white">Product Designer</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Vivamus gravida leo eget erat fermentum, nec maximus sapien consequat.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Alex Bennett</h3>
                      <p class="mb-10 text-white">User Experience Architect</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Nullam vel eros sit amet ipsum feugiat malesuada.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.unsplash.com/photo-1615803795804-06a0c2a0030e?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Carlos Santiago</h3>
                      <p class="mb-10 text-white">Interaction Designer</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Integer aliquam felis vel nisi sagittis, eget molestie ipsum congue.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-10">
                <div class="flex flex-wrap justify-center -mx-5 mb-20">
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-top" src="https://images.pexels.com/photos/5325840/pexels-photo-5325840.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Rachel Chen</h3>
                      <p class="mb-10 text-white">UI/UX Specialist</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Sed at velit eu mi ullamcorper convallis ac vitae arcu.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5 mb-10 lg:mb-0">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.pexels.com/photos/5325885/pexels-photo-5325885.jpeg?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Emily Patel</h3>
                      <p class="mb-10 text-white">Visual Experience Designer</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Fusce ut ipsum eget ligula porta tristique.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/3 px-5">
                    <img class="w-full h-112 lg:h-80 object-cover object-center" src="https://images.unsplash.com/photo-1615803795804-06a0c2a0030e?q=80&amp;fm=jpg&amp;crop=faces&amp;cs=tinysrgb&amp;fit=crop&amp;h=940&amp;w=940" alt="">
                    <div class="py-10 px-16 bg-gray-700 rounded-b-lg text-center">
                      <h3 class="mb-2 text-3xl text-white font-bold font-heading">Lucas Garcia</h3>
                      <p class="mb-10 text-white">Digital Product Designer</p>
                      <div class="py-px mb-8 bg-gray-500"></div>
                      <p class="mb-14 text-lg text-gray-200">Morbi consequat velit sed turpis malesuada, ac condimentum arcu consequat.</p>
                      <div>
                        <a class="inline-block mr-2" href="#">
                          <img class="h-12" src="zospace-assets/logos/instagram.svg" alt="">
                        </a>
                        <a class="inline-block" href="#">
                          <img class="h-12" src="zospace-assets/logos/twitter.svg" alt="">
                        </a>
                      </div>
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
</section>