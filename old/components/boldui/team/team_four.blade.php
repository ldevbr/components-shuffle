<section class="py-24 bg-black overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
    <div class="relative container mx-auto px-4">
        <img class="absolute top-0 left-1/2 -mt-24 md:mt-0 transform -translate-x-1/2 scale-125" src="boldui-assets/elements/shadow-team-light-blue.svg" alt="">
        <div class="relative max-w-xl mx-auto text-center mb-12">
        <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
        <h2 class="mt-6 text-2xl text-white uppercase font-heading">Take quick action that increases your brand's regular profit.</h2>
        </div>
    </div>
    <div class="overflow-hidden pt-16">
        <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                <div class="relative flex flex-wrap lg:flex-nowrap justify-center -mx-4 mb-12">
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team4.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Benny Hill</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Web Developer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team2.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Peter Dimebag</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">General director</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:mt-16">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team3.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Tom Clarks</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Product manager</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team6.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Clara Osborne</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Product Designer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team5.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Craig Hoffmann</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">UI Designer</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                <div class="relative flex flex-wrap lg:flex-nowrap justify-center -mx-4 mb-12">
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team4.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Sarah Jenkins</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Web Developer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team2.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Alex Rodriguez</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Software Engineer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:mt-16">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team3.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Emily Chang</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">UX/UI Designer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team6.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Michael Patel</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Backend Developer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team5.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Jessica Nguyen</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Frontend Developer</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                <div class="relative flex flex-wrap lg:flex-nowrap justify-center -mx-4 mb-12">
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team4.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">David Thompson</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Data Analyst</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team2.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Rachel Lewis</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">UX Designer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:mt-16">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team3.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Jason Williams</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Cloud Engineer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team6.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Sophia Patel</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">AI Engineer</p>
                      </div>
                    </div>
                  </div>
                  <div class="flex-shrink-0 lg:flex-1 md:w-1/2 lg:w-1/3 px-4 lg:-mt-20">
                    <div class="flex items-center">
                      <img class="w-40 md:w-64" src="boldui-assets/images/team5.png" alt="">
                      <div class="max-w-xs lg:pr-10">
                        <h3 class="mb-2 text-lg text-white font-heading">Daniel Smith</h3>
                        <p class="text-sm font-semibold text-gray-500 uppercase tracking-widest">Cybersecurity Specialist</p>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
        </div>
    </div>
    <div class="relative container mx-auto px-4">
        <div class="relative flex flex-wrap justify-center items-center">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block order-first mr-4 md:mr-0 md:order-0 p-6 bg-black border hover:border-gray-400 rounded-full">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M4.49 4.08057H16.5V6.1639H4.49V9.2889L0.5 5.12223L4.49 0.955566V4.08057Z" fill="#FFEC3E"></path>
            </svg>
          </button>
          <a class="inline-flex w-full md:w-auto mt-6 md:mt-0 md:mx-10 items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
            <svg class="mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="black"></path>
            </svg>
            <span class="text-sm uppercase font-heading">About our team</span>
          </a>
          <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block order-first md:order-1 p-6 bg-black border hover:border-gray-400 rounded-full">
            <svg width="17" height="10" viewBox="0 0 17 10" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.51 4.08057H0.5V6.1639H12.51V9.2889L16.5 5.12223L12.51 0.955566V4.08057Z" fill="#FFEC3E"></path>
            </svg>
          </button>
        </div>
    </div>
</section>