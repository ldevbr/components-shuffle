<section class="relative" x-data="{ category: '', slideWidth: 0, activeSlide: 0, slideCount: 3 }" x-init="category = $refs.category1.textContent">
  <div class="py-24 bg-red-100 bg-no-repeat bg-cover bg-center" style="background-image: url('pstls-assets/images/portfolio/banner-colors.png');" >
    <div class="container px-4 mx-auto"><span class="text-indigo-200 font-bold uppercase" >Our works</span>
      <h1 class="text-5xl md:text-6xl font-heading mb-16 mt-2" >Discover our recent projects</h1>
      <ul class="md:flex md:flex-wrap items-center">
        <li class="flex items-center mb-6 lg:mb-0 md:mr-6 xl:mr-10">
            <a x-ref="category1" x-on:click.prevent="category = $refs.category1.textContent" class="text-2xl md:text-3xl font-heading text-indigo-200" :class="{ 'text-indigo-200': category == $refs.category1.textContent, 'text-black hover:text-gray-800': category != $refs.category1.textContent }" href="#" >All</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs font-bold bg-indigo-200 text-white rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category1.textContent, 'bg-indigo-100': category != $refs.category1.textContent }" >41</span>
          </li>
          <li class="flex items-center mb-6 lg:mb-0 md:mr-6 xl:mr-10">
            <a x-ref="category2" x-on:click.prevent="category = $refs.category2.textContent" class="text-2xl md:text-3xl font-heading text-black hover:text-gray-800" :class="{ 'text-indigo-200': category == $refs.category2.textContent, 'text-black hover:text-gray-800': category != $refs.category2.textContent }" href="#" >Art Direction</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs bg-indigo-100 rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category2.textContent, 'bg-indigo-100': category != $refs.category2.textContent }" >6</span>
          </li>
          <li class="flex items-center mb-6 lg:mb-0 md:mr-6 xl:mr-10">
            <a x-ref="category3" x-on:click.prevent="category = $refs.category3.textContent" class="text-2xl md:text-3xl font-heading text-black hover:text-gray-800" :class="{ 'text-indigo-200': category == $refs.category3.textContent, 'text-black hover:text-gray-800': category != $refs.category3.textContent }" href="#" >Branding</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs font-bold bg-indigo-100 rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category3.textContent, 'bg-indigo-100': category != $refs.category3.textContent }" >4</span>
          </li>
          <li class="flex items-center mb-6 lg:mb-0 md:mr-6 xl:mr-10">
            <a x-ref="category4" x-on:click.prevent="category = $refs.category4.textContent" class="text-2xl md:text-3xl font-heading text-black hover:text-gray-800" :class="{ 'text-indigo-200': category == $refs.category4.textContent, 'text-black hover:text-gray-800': category != $refs.category4.textContent }" href="#" >Video</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs font-bold bg-indigo-100 rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category4.textContent, 'bg-indigo-100': category != $refs.category4.textContent }" >12</span>
          </li>
          <li class="flex items-center mb-6 lg:mb-0 md:mr-6 xl:mr-10">
            <a x-ref="category5" x-on:click.prevent="category = $refs.category5.textContent" class="text-2xl md:text-3xl font-heading text-black hover:text-gray-800" :class="{ 'text-indigo-200': category == $refs.category5.textContent, 'text-black hover:text-gray-800': category != $refs.category5.textContent }" href="#" >Event</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs font-bold bg-indigo-100 rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category5.textContent, 'bg-indigo-100': category != $refs.category5.textContent }" >3</span>
          </li>
          <li class="flex items-center mb-6 lg:mb-0">
            <a x-ref="category6" x-on:click.prevent="category = $refs.category6.textContent" class="text-2xl md:text-3xl font-heading text-black hover:text-gray-800" :class="{ 'text-indigo-200': category == $refs.category6.textContent, 'text-black hover:text-gray-800': category != $refs.category6.textContent }" href="#" >Development</a><span class="flex ml-4 items-center justify-center w-6 h-6 text-xs font-bold bg-indigo-100 rounded-full" :class="{ 'bg-indigo-200 text-white': category == $refs.category6.textContent, 'bg-indigo-100': category != $refs.category6.textContent }" >16</span>
          </li>
      </ul>
    </div>
  </div>
  <div class="pt-32 pb-24 bg-black relative overflow-hidden">
    <div class="container px-4 mx-auto relative z-10">
      <div class="relative max-w-4xl mx-auto mb-12">
        <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out -m-5">
                <div x-ref="slide1" class="flex-shrink-0 w-full p-5">
                    <img class="mb-12 w-full" src="pstls-assets/images/portfolio/portfolio-2-carousel-item-2.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-4 text-white" >Digital tools analization for future projects</h2>
                    <p class="text-gray-300 leading-8" >If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                 </div>
                 <div x-ref="slide2" class="flex-shrink-0 w-full p-5">
                    <img class="mb-12 w-full" src="pstls-assets/images/portfolio/portfolio-2-carousel-item-2.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-4 text-white" >Analyzing Digital Solutions for Future Ventures</h2>
                    <p class="text-gray-300 leading-8" >Unlock the potential of your brand development journey. Discover cutting-edge tools to propel your business forward.</p>
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full p-5">
                    <img class="mb-12 w-full" src="pstls-assets/images/portfolio/portfolio-2-carousel-item-2.jpg" alt="" >
                    <h2 class="text-4xl font-heading mb-4 text-white" >Evaluating Tools for Future Endeavors</h2>
                    <p class="text-gray-300 leading-8" >Embark on a journey of business growth. Explore essential tools and strategies to elevate your brand to new heights.</p>
                </div>
            </div>
        </div>
        <div class="flex absolute bottom-40 mb-2 right-0">
            <button x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="w-20 h-20 flex items-center justify-center bg-indigo-100 hover:bg-purple-100">
                <img src="pstls-assets/icons/portfolio-2-carousel-left.svg" alt="">
            </button>
            <button x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="w-20 h-20 flex items-center justify-center bg-indigo-200 hover:bg-purple-300">
                <img src="pstls-assets/icons/portfolio-2-carousel-right.svg" alt="">
            </button>
        </div>
      </div>
    </div>
    <div class="hidden xl:block absolute bottom-0 left-0 p-20 2xl:p-40 bg-black"></div>
    <div class="hidden xl:block absolute top-0 right-0 mt-16 p-20 2xl:p-40 bg-black"></div>
    <img class="hidden xl:block absolute top-0 left-0 mt-20 -ml-24 p-20 2xl:p-40" src="pstls-assets/images/portfolio/portfolio-2-carousel-item-1.jpg" alt="" style="left: -780px;" ><img class="hidden xl:block absolute top-0 right-0 mt-40 -mr-24 p-20 2xl:p-40" src="pstls-assets/images/portfolio/portfolio-2-carousel-item-3.jpg" alt="" style="right: -780px;" >
  </div>
</section>