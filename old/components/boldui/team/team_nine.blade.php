<section class="relative py-24 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <img class="absolute top-0 left-0 mt-64 lg:mt-0 object-contain" src="boldui-assets/elements/shadow-team-light-blue.svg" alt="">
  <div class="relative container mx-auto px-4">
    <div class="flex flex-wrap items-center justify-center -mx-4">
      <div class="hidden md:inline-flex flex-shrink-0 order-first items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null">
          <svg width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3.99 3.13846H16V5.23077H3.99V8.36923L0 4.18462L3.99 0V3.13846Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
      <div class="w-full lg:w-auto text-center mx-auto">
        <span class="text-lg font-semibold text-blue-400">Meet our team</span>
        <div class="mt-8 max-w-md mx-auto">
            <div class="overflow-hidden">
                <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                    <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                        <img class="h-96 mx-auto" src="boldui-assets/images/team-5.png" alt="">
                        <h3 class="text-lg text-white font-heading mb-1">Clara Osborne</h3>
                        <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">Product Designer</p>
                        <div class="flex justify-center mb-4">
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/facebook-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/twitter-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/instagram-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/github-yellow.svg" alt="">
                          </a>
                          <a href="#">
                            <img src="boldui-assets/brands/small-logos/linkedin-yellow.svg" alt="">
                          </a>
                        </div>
                        <p class="mb-10 text-lg text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                    </div>
                    <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                        <img class="h-96 mx-auto" src="boldui-assets/images/team-5.png" alt="">
                        <h3 class="text-lg text-white font-heading mb-1">Mark Thompson</h3>
                        <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">DIGITAL MARKETING SPECIALIST</p>
                        <div class="flex justify-center mb-4">
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/facebook-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/twitter-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/instagram-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/github-yellow.svg" alt="">
                          </a>
                          <a href="#">
                            <img src="boldui-assets/brands/small-logos/linkedin-yellow.svg" alt="">
                          </a>
                        </div>
                        <p class="mb-10 text-lg text-gray-500">Discover innovative strategies to elevate your online presence. Unlock the potential of your brand with cutting-edge marketing techniques and tools.</p>
                    </div>
                    <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                        <img class="h-96 mx-auto" src="boldui-assets/images/team-5.png" alt="">
                        <h3 class="text-lg text-white font-heading mb-1">Sarah Lee</h3>
                        <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">UX/UI DESIGNER</p>
                        <div class="flex justify-center mb-4">
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/facebook-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/twitter-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/instagram-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/github-yellow.svg" alt="">
                          </a>
                          <a href="#">
                            <img src="boldui-assets/brands/small-logos/linkedin-yellow.svg" alt="">
                          </a>
                        </div>
                        <p class="mb-10 text-lg text-gray-500">Transform user experiences with intuitive and engaging designs. Learn how to create visually stunning interfaces that captivate and retain users.</p>
                    </div>
                    <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                        <img class="h-96 mx-auto" src="boldui-assets/images/team-5.png" alt="">
                        <h3 class="text-lg text-white font-heading mb-1">James Foster</h3>
                        <p class="mb-6 text-sm text-gray-500 uppercase font-semibold tracking-widest">CONTENT STRATEGIST</p>
                        <div class="flex justify-center mb-4">
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/facebook-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/twitter-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/instagram-yellow.svg" alt="">
                          </a>
                          <a class="mr-10" href="#">
                            <img src="boldui-assets/brands/small-logos/github-yellow.svg" alt="">
                          </a>
                          <a href="#">
                            <img src="boldui-assets/brands/small-logos/linkedin-yellow.svg" alt="">
                          </a>
                        </div>
                        <p class="mb-10 text-lg text-gray-500">Master the art of storytelling to boost your brand’s impact. Develop compelling content that resonates with your audience and drives engagement.</p>
                    </div>
                </div>
            </div>
          <div class="relative text-center">
            <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="inline-block w-3 h-3 mr-6 bg-blue-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 0, 'bg-gray-500': activeSlide != 0 }"></button>
            <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="inline-block w-3 h-3 mr-6 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 1, 'bg-gray-500': activeSlide != 1 }"></button>
            <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="inline-block w-3 h-3 mr-6 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 2, 'bg-gray-500': activeSlide != 2 }"></button>
            <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="inline-block w-3 h-3 bg-gray-500 rounded-full" :class="{ 'bg-blue-500': activeSlide == 3, 'bg-gray-500': activeSlide != 3 }"></button>
          </div>
        </div>
      </div>
      <div class="hidden md:inline-flex flex-shrink-0 order-first lg:order-last items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
        <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1">
          <svg width="17" height="9" viewBox="0 0 17 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.9902 3.70731H0.980225V5.79962H12.9902V8.93808L16.9802 4.75346L12.9902 0.568848V3.70731Z" fill="#FFEC3E"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>