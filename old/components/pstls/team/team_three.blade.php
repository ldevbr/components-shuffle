<section class="py-24 overflow-hidden" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 3 }">
  <div class="container px-4 mx-auto relative">
    <div class="p-10 md:p-20 lg:p-32 absolute top-0 left-0 xl:-mt-32 xl:-ml-32 bg-red-100"></div>
    <div class="p-10 md:p-20 lg:p-32 absolute top-0 right-0 xl:-mt-32 xl:-mr-32 bg-indigo-100"></div>
    <div class="relative">
        <div class="hidden xl:flex absolute top-20 mt-2 -ml-6">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="relative z-10 flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
          <img src="pstls-assets/icons/testimonials-arrow-left.svg" alt=""></button>
        </div>
        <div class="hidden xl:flex absolute top-20 mt-2 right-0 -mr-6">
          <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="relative z-10 flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900">
          <img src="pstls-assets/icons/testimonials-arrow-right.svg" alt=""></button>
        </div>
        <div class="overflow-hidden">
          <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
            <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
              <div class="flex flex-wrap -mx-4">
                
                <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                  <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                    <img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo.jpg" alt="" >
                  </div>
                </div>
                
                <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                  <div class="mx-auto max-w-xs px-7 xl:px-4">
                    <img class="block w-full h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-2.jpg" alt="" >
                    <div class="bg-black p-6">
                      <h5 class="text-xl font-heading text-white mb-1" >Sophie Kowalsky</h5><span class="text-gray-500 text-sm" >CTO at Shuffle</span>
                      <div class="flex mt-6 mb-6 xl:pl-2"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
                      <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
                    </div>
                  </div>
                </div>
                
                <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 md:mb-0">
                  <div class="mx-auto max-w-xs px-7 xl:px-4">
                    <img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-3.jpg" alt="" >
                  </div>
                </div>
                
                <div class="w-full md:w-1/2 xl:w-1/4 px-4">
                  <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                    <img class="h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-4.jpg" alt="" >
                  </div>
                </div>
              </div>
            </div>
            <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                <div class="flex flex-wrap -mx-4">
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                      <img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-4.jpg" alt="" >
                    </div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 md:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-4"><img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-3.jpg" alt="" ></div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-4"><img class="block w-full h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-2.jpg" alt="" >
                      <div class="bg-black p-6">
                        <h5 class="text-xl font-heading text-white mb-1" >Sophie Kowalsky</h5><span class="text-gray-500 text-sm" >CTO at Shuffle</span>
                        <div class="flex mt-6 mb-6 xl:pl-2"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
                        <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4">
                    <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                        <img class="h-64 object-cover" src="pstls-assets/images/teams/team-1-photo.jpg" alt="" >
                    </div>
                  </div>
                </div>
            </div>
            <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                <div class="flex flex-wrap -mx-4">
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                        <img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-3.jpg" alt="" >
                    </div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 xl:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-4"><img class="block w-full h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-2.jpg" alt="" >
                      <div class="bg-black p-6">
                        <h5 class="text-xl font-heading text-white mb-1" >Sophie Kowalsky</h5><span class="text-gray-500 text-sm" >CTO at Shuffle</span>
                        <div class="flex mt-6 mb-6 xl:pl-2"><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/twitter.svg" alt="" ></a><a class="mr-7 inline-block" href="#"><img src="pstls-assets/logos/google.svg" alt="" ></a><a class="inline-block" href="#"><img src="pstls-assets/logos/facebook.svg" alt="" ></a></div>
                        <p class="text-sm text-white" >"Art is not a handicraft, it is the transmission of feeling the artist has experienced."</p>
                      </div>
                    </div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4 mb-14 md:mb-0">
                    <div class="mx-auto max-w-xs px-7 xl:px-4"><img class="block mx-auto h-64 object-cover" src="pstls-assets/images/teams/team-1-photo.jpg" alt="" ></div>
                  </div>
                  
                  <div class="w-full md:w-1/2 xl:w-1/4 px-4">
                    <div class="mx-auto max-w-xs px-7 xl:px-0 relative">
                      <img class="h-64 object-cover" src="pstls-assets/images/teams/team-1-photo-4.jpg" alt="" >
                    </div>
                  </div>
                </div>
            </div>
          </div>
        </div>
        <div class="flex xl:hidden -mx-4 justify-center">
          <button x-on:click="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="flex mr-6 items-center justify-center w-14 h-14 bg-black"><img src="pstls-assets/icons/testimonials-arrow-left.svg" alt=""></button>
          <button x-on:click="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="flex items-center justify-center w-14 h-14 bg-black hover:bg-gray-900"><img src="pstls-assets/icons/testimonials-arrow-right.svg" alt=""></button>
        </div>
    </div>
  </div>
</section>