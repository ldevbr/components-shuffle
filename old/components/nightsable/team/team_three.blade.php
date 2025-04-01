<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative py-24 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading text-7xl lg:text-8xl text-white tracking-7xl lg:tracking-8xl">Our Team</h2>
    </div>
  </div>
  <div class="relative">
    <div class="container px-4 mx-auto">
      <div class="overflow-hidden">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
          <div x-ref="slide1" class="flex-shrink-0 w-full">
            <div class="flex flex-wrap justify-center -m-14">
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar1.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Olivia Harper</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar2.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Lucas Bennett</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar3.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Ava Reynolds</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar4.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Mia Patel</h3>
                </div>
              </div>
            </div>
          </div>
          <div x-ref="slide2" class="flex-shrink-0 w-full">
            <div class="flex flex-wrap -m-14">
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar1.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Olivia Harper</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar2.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Lucas Bennett</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar3.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Ava Reynolds</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar4.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Mia Patel</h3>
                </div>
              </div>
            </div>
          </div>
          <div x-ref="slide3" class="flex-shrink-0 w-full">
            <div class="flex flex-wrap -m-14">
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar1.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Olivia Harper</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar2.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Lucas Bennett</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar3.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Ava Reynolds</h3>
                </div>
              </div>
              <div class="w-full md:w-1/2 lg:w-1/4 p-14">
                <div class="text-center">
                  <img class="mb-9 mx-auto" src="nightsable-assets/images/team/avatar4.png" alt="">
                  <span class="inline-block mb-2 text-gray-300">CEO at Nightsable Studio</span>
                  <h3 class="text-3xl text-white">Mia Patel</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <a :class="{ 'hidden': activeSlide <= 0 }" x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="hidden absolute left-20 top-0 md:top-1/2 z-10 transform -translate-y-1/2 flex items-center justify-center bg-green-400 hover:bg-green-500 rounded-full transition duration-300" href="#" style="width: 87px; height:87px;">
        <img class="transform rotate-180" src="nightsable-assets/images/team/arrow-right.svg" alt="">
      </a>
      <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="absolute right-20 top-0 md:top-1/2 z-10 transform -translate-y-1/2 flex items-center justify-center bg-green-400 hover:bg-green-500 rounded-full transition duration-300" href="#" style="width: 87px; height:87px;">
        <img src="nightsable-assets/images/team/arrow-right.svg" alt="">
      </a>
      <div class="absolute top-0 right-0 w-56 bg-gradient-radial-darker2 h-full"></div>
    </div>
  </div>
</section>