<section x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }" class="relative py-20 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading text-7xl lg:text-8xl text-white tracking-7xl lg:tracking-8xl">Open positions</h2>
    </div>
  </div>
  <div class="mb-16 overflow-hidden">
    <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
      <div x-ref="slide1" class="flex-shrink-0 w-full">
        <div class="flex flex-wrap justify-between px-6 -m-5 lg:-m-10">
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Product Manager, Instagram Camera</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden bg-gradient-radial-dark border border-gray-900 border-opacity-30 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Designer</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Senior Product Designer</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Customer Success Manager</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
        </div>
      </div>
      <div x-ref="slide2" class="flex-shrink-0 w-full">
        <div class="flex flex-wrap justify-between px-6 -m-5 lg:-m-10">
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Software engineering</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Backend Developer</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden bg-gradient-radial-dark border border-gray-900 border-opacity-30 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Design</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Senior Product Designer</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Customer Success Manager</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
        </div>
      </div>
      <div x-ref="slide3" class="flex-shrink-0 w-full">
        <div class="flex flex-wrap justify-between px-6 -m-5 lg:-m-10">
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Product Manager, Instagram Camera</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden bg-gradient-radial-dark border border-gray-900 border-opacity-30 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Design</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Senior Product Designer</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
          <div class="w-full md:w-1/3 p-5 lg:p-10">
            <div class="relative text-center h-full px-11 py-14 overflow-hidden border border-gray-900 rounded-5xl">
              <a class="inline-block mb-4 py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 uppercase border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a>
              <a class="group block mb-40 max-w-xs mx-auto" href="#">
                <h3 class="text-3xl text-white tracking-3xl group-hover:underline">Customer Success Manager</h3>
              </a>
              <ul class="relative z-10 flex flex-wrap justify-center -m-2">
                <li class="flex flex-wrap items-center p-2">
                  <span class="mr-4 text-white">Miami</span>
                  <svg width="2" height="3" viewBox="0 0 2 3" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M1.806 2.5H0.574V0.554H1.806V2.5Z" fill="white"></path>
                  </svg>
                </li>
                <li class="flex flex-wrap items-center p-2">
                  <span class="text-white">Full Time</span>
                </li>
              </ul>
              <img class="absolute bottom-0 right-0" src="nightsable-assets/images/career/shadow.svg" alt="">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="flex flex-wrap justify-center -m-4">
    <div class="w-auto p-4">
      <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex items-center justify-center hover:bg-gray-400 border border-gray-900 rounded-full transition duration-300" href="#" style="width: 87px; height: 87px;">
        <svg width="10" height="17" viewBox="0 0 10 17" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M8.20312 15.4298L2.49812 9.72482C1.82437 9.05107 1.82437 7.94857 2.49812 7.27482L8.20312 1.56982" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
    <div class="w-auto p-4">
      <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center hover:bg-gray-400 border border-gray-900 rounded-full transition duration-300" href="#" style="width: 87px; height: 87px;">
        <svg width="10" height="17" viewBox="0 0 10 17" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M1.79688 15.4298L7.50188 9.72482C8.17563 9.05107 8.17563 7.94857 7.50188 7.27482L1.79688 1.56982" stroke="white" stroke-width="2" stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </a>
    </div>
  </div>
</section>