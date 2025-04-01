<section class="fixed inset-0 py-24" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4 }">
  <div class="container px-4 mx-auto relative z-10">
    <div class="max-w-xl mx-auto text-center bg-white py-12 md:py-16 px-6 md:px-14">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-3">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-3">
                    <img class="block mx-auto mb-8" src="pstls-assets/images/modals/modal-preview.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-3" >Welcome to our project</h2>
                    <p class="max-w-md mx-auto leading-8 mb-6" >We’re glad to have you onboard. Here are some quick tips to get you up and running.</p>
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full p-3">
                    <img class="block mx-auto mb-8" src="pstls-assets/images/modals/modal-preview.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-3" >New Member Orientation</h2>
                    <p class="max-w-md mx-auto leading-8 mb-6" >Welcome to the Team! Here’s Your Quick Start Guide.</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-3">
                    <img class="block mx-auto mb-8" src="pstls-assets/images/modals/modal-preview.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-3" >Getting Started: A Guide for Newcomers</h2>
                    <p class="max-w-md mx-auto leading-8 mb-6" >Your Journey Begins Here – Essential Tips for Success.</p>
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full p-3">
                    <img class="block mx-auto mb-8" src="pstls-assets/images/modals/modal-preview.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-3" >Welcome Packet: Your Introduction to Our Project</h2>
                    <p class="max-w-md mx-auto leading-8 mb-6" >Start Strong with These Pro Tips for New Team Members.</p>
                </div>
            </div>
        </div>
      <div class="flex mb-6 items-center justify-center">
        <button x-on:click="activeSlide = 0, slideWidth = $refs['slide1'].offsetWidth * 0" class="w-6 h-6 mr-2 bg-black rounded-full" :class="{ 'bg-black': activeSlide == 0, 'bg-gray-100': activeSlide != 0 }" href="#" style="width: 6px; height: 6px;"></button>
        <button x-on:click="activeSlide = 1, slideWidth = $refs['slide2'].offsetWidth * 1" class="w-6 h-6 mr-2 bg-gray-100 rounded-full" :class="{ 'bg-black': activeSlide == 1, 'bg-gray-100': activeSlide != 1 }" href="#" style="width: 6px; height: 6px;"></button>
        <button x-on:click="activeSlide = 2, slideWidth = $refs['slide3'].offsetWidth * 2" class="w-6 h-6 mr-2 bg-gray-100 rounded-full" :class="{ 'bg-black': activeSlide == 2, 'bg-gray-100': activeSlide != 2 }" href="#" style="width: 6px; height: 6px;"></button>
        <button x-on:click="activeSlide = 3, slideWidth = $refs['slide4'].offsetWidth * 3" class="w-6 h-6 bg-gray-100 rounded-full" :class="{ 'bg-black': activeSlide == 3, 'bg-gray-100': activeSlide != 3 }" href="#" style="width: 6px; height: 6px;"></button>
    </div>
      <div>
        <a class="inline-block w-full md:w-auto px-10 py-3 mb-4 md:mb-0 md:mr-4 text-black font-bold border border-gray-200 hover:border-gray-300" href="#" >Skip</a>
        <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="inline-block w-full md:w-auto px-10 py-3 text-white font-bold bg-black hover:bg-gray-900" href="#" >Next</a></div>
    </div>
  </div>
  <div class="absolute top-0 left-0 h-full w-full bg-black bg-opacity-50"></div>
</section>