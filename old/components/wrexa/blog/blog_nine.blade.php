<section class="py-24 md:py-40 bg-gray-100" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-12">
      <span class="font-heading text-xl">07</span>
      <div class="mx-4 rounded-full bg-gray-200 h-1 w-1"></div>
      <span class="font-heading text-xl">Our Blog</span>
    </div>
    <div class="text-center mb-24">
      <span class="inline-block px-5 py-2 mb-12 text-sm bg-white rounded-full">Latest articles</span>
      <h2 class="font-heading text-4xl sm:text-5xl mb-24">Designed by experts, inspired by real life</h2>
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
            <div x-ref="slide1" class="flex flex-wrap flex-shrink-0 w-full">
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                  <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/swing.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">We’re excited to reveal a brand new take on a Wrexa Set.</h4>
                          <p class="mb-10">The house by the pond cras ornare, some chords for a three moments, like a sense of truth.</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiodesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#design</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar-women1.png" alt="">
                        <span class="text-gray-400">Pora Kakkeren</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                  <div class="max-w-md mx-auto relative">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/chair.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">Update, february: Only with us you will learn the real trends</h4>
                          <p class="mb-10">The house by the pond cras ornare, some chords for a three moments, like a sense of truth.</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiodesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#design</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
                        <span class="text-gray-400">Ethan O. Son</span>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide2" class="flex flex-wrap flex-shrink-0 w-full">
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                  <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/swing.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">Unveiling an Innovative Spin on Traditional Decor by Lakeside Living</h4>
                          <p class="mb-10">Exploring the Intersection of Classic Elegance and Modern Sensibility.</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiordesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#modernclassic</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar-women1.png" alt="">
                        <span class="text-gray-400">Waterside Retreat</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                  <div class="max-w-md mx-auto relative">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/chair.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">Introducing a Fresh Interpretation of the Wrexa Collection</h4>
                          <p class="mb-10">Harmonizing Elements of Earth and Water to Create Timeless Spaces</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiordesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#natureinspired</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
                        <span class="text-gray-400">Tranquil Haven</span>
                      </div>
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex flex-wrap flex-shrink-0 w-full">
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12 mb-16 lg:mb-0 lg:border-r">
                  <div class="max-w-md mx-auto relative pb-16 lg:pb-0 border-b lg:border-b-0">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/swing.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">Revolutionizing Interior Aesthetics: Redefining the Wrexa Set for Contemporary Living</h4>
                          <p class="mb-10">Crafting a Symphony of Elements, Blending Comfort with Sophistication.</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiordesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#contemporary</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar-women1.png" alt="">
                        <span class="text-gray-400">John Doe</span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-1/2 3xl:w-auto px-4 3xl:px-12">
                  <div class="max-w-md mx-auto relative">
                    <div class="bg-white rounded-b">
                      <img class="block w-full h-64 mb-12 rounded" src="wrexa-assets/images/chair.png" alt="">
                      <div class="pb-10 px-8 lg:px-12 border-b">
                        <a class="block" href="#">
                          <h4 class="text-3xl mb-5">Embarking on a Design Journey: Reinventing the Wrexa Ensemble with Pora Kakkeren</h4>
                          <p class="mb-10">Elevating Everyday Living Through Thoughtful Design Choices and Aesthetic Brilliance.</p>
                          </a><a class="inline-block mr-5 text-indigo-500 hover:text-indigo-600" href="#">#interiordesign</a><a class="inline-block text-indigo-500 hover:text-indigo-600" href="#">#designcollaboration</a>
                        
                      </div>
                      <div class="flex items-center px-12 pt-5 pb-6">
                        <img class="w-10 h-10 mr-4 rounded-full" src="wrexa-assets/images/avatar2.png" alt="">
                        <span class="text-gray-400">Pora Kakkeren</span>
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