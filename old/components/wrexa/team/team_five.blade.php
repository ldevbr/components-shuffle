<section class="pt-24 pb-24 md:pb-40 bg-gray-100" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-6">
      <span class="font-heading text-xl">02</span>
      <div class="mx-4 rounded-full bg-gray-200 h-1 w-1"></div>
      <span class="font-heading text-xl">Creative team</span>
    </div>
    <div class="flex flex-wrap -mx-4 mb-20">
      <div class="w-full md:w-1/2 px-4 mb-6 md:mb-0">
        <h1 class="font-heading text-5xl sm:text-6xl">Creative team</h1>
      </div>
      <div class="w-full md:w-1/2 px-4 md:text-right">
        <a class="inline-block" href="#">
          <img class="w-16 h-16" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
        </a>
      </div>
    </div>
    <div class="flex flex-wrap justify-center -mx-4 relative">
      <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="z-50 hidden lg:inline-block absolute top-1/2 left-0 ml-2 2xl:ml-4">
        <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M9 18L1 10L9 2" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </button>
      <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="z-50 hidden lg:inline-block absolute top-1/2 right-0 mr-2 2xl:mr-4">
        <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M2 2L11 10L2 18" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
        </svg>
      </button>
      <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
            <div x-ref="slide1" class="flex-shrink-0 w-full">
                <div class="inline-flex flex-wrap justify-center w-full">
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                    <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/men-blue-short.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Ethan Orio O. Son</h4>
                          <span class="text-indigo-500">Design Director</span>
                          <p class="mt-8 font-light">The house by the pond cras ornare, some chords for a three moments, like a sense of truth. The lorem ipsum house by the pond cras ornare, some chords for a three moments, like.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">London, UK</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                    <div class="max-w-md mx-auto relative">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/smiling-young-woman.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Olivia Milner</h4>
                          <span class="text-indigo-500">Co-Founder</span>
                          <p class="mt-8 font-light">The house by the pond cras ornare, some chords for a three moments, like a sense of truth. The lorem ipsum house by the pond cras ornare, some chords for a three moments, like.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">Leeds, UK</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full">
              <div class="inline-flex flex-wrap justify-center w-full">
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                    <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/men-blue-short.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Ethan Patel</h4>
                          <span class="text-indigo-500">Creative Director</span>
                          <p class="mt-8 font-light">Crafting narratives that resonate, painting strokes of imagination onto the canvas of reality. Etiam ut posuere lectus, eget convallis justo. Integer vitae augue a purus sagittis vulputate.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">London, UK</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                    <div class="max-w-md mx-auto relative">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/smiling-young-woman.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Sophia Chen</h4>
                          <span class="text-indigo-500">Lead Developer</span>
                          <p class="mt-8 font-light">Building bridges between code and creativity, engineering solutions that empower innovation. Nullam sit amet ultricies justo. Fusce vitae efficitur ante. Integer nec vestibulum purus.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">San Francisco, USA</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full">
              <div class="inline-flex flex-wrap justify-center w-full">
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                    <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/men-blue-short.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Marcus Thompson</h4>
                          <span class="text-indigo-500">Marketing Strategist</span>
                          <p class="mt-8 font-light">Orchestrating symphonies of brand resonance, harmonizing messages with audience desires. Sed suscipit magna sit amet placerat fermentum. Nam gravida, nisi id bibendum dictum.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">Sydney, Australia</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                  <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                    <div class="max-w-md mx-auto relative">
                      <div class="absolute top-0 left-0 -mt-2 w-full">
                        <div class="mx-5 rounded-t-xl h-4 bg-gray-200"></div>
                      </div>
                      <div class="relative bg-white rounded-md">
                        <img class="block w-full h-96 object-cover rounded-md" src="wrexa-assets/images/smiling-young-woman.png" alt="">
                        <div class="pt-12 pb-16 px-6 sm:px-12">
                          <h4 class="text-2xl mb-2">Isabella Santos</h4>
                          <span class="text-indigo-500">Product Manager</span>
                          <p class="mt-8 font-light">Architecting experiences that inspire, sculpting user journeys with empathy and precision. Maecenas convallis nulla eget tincidunt venenatis. Nam nec dui in elit ultrices ultrices at vitae sapien.</p>
                        </div>
                        <div class="pt-6 pb-7 px-6 sm:px-12 border-t border-gray-200">
                          <div class="flex items-center">
                            <img class="w-10 h-10 mr-4" src="wrexa-assets/logos/logo-wrexa.svg" alt="">
                            <span class="text-gray-300">Barcelona, Spain</span>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
              </div>
            </div>
          </div>
      </div>
      <div class="lg:hidden mt-16 text-center">
        <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="inline-block mr-6">
          <svg width="11" height="20" viewBox="0 0 11 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M9 18L1 10L9 2" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
          </svg>
        </button>
        <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block">
          <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M2 2L11 10L2 18" stroke="#232126" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="square" stroke-linejoin="round"></path>
          </svg>
        </button>
      </div>
    </div>
  </div>
</section>