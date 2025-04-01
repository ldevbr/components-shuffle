<section class="relative bg-black overflow-hidden" x-data="{ activeSlide: 1, slideCount: 3 }">
  <div class="absolute z-10 top-0 md:bottom-0 right-0 h-96 md:h-full w-full md:w-1/3 lg:w-1/2">
    <div class="flex md:flex-col">
      <img class="md:h-64 w-1/3 md:w-full object-cover" src="boldui-assets/images/article2.png" alt="">
      <div class="md:-ml-20 lg:-ml-0 xl:-ml-24 w-1/3 md:w-auto">
        <img class="h-full md:h-96 w-full object-cover" src="boldui-assets/images/article1.jpeg" alt="">
      </div>
      <img class="md:h-64 w-1/3 md:w-full object-cover" src="boldui-assets/images/article2.png" alt="">
    </div>
  </div>
  <div class="realtive container mx-auto px-4">
    <img class="absolute top-0 left-1/2 -mt-24 md:-mt-0 transform -translate-x-1/2" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
    <div class="w-full md:w-1/2 pb-20 pt-52 md:py-20">
      <div class="flex flex-wrap">
        <div class="w-1/2 md:w-full order-last md:order-first">
          <div class="inline-flex mb-8 items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
            <button x-on:click="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
              <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M3.51932 4.24317L3.51932 16.2532L5.61163 16.2532L5.61163 4.24317L8.75009 4.24317L4.56547 0.253174L0.380859 4.24317L3.51932 4.24317Z" fill="#FFEC3E"></path>
              </svg>
            </button>
          </div>
        </div>
        <div class="w-full max-w-md mb-8">
          <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
          <div class="overflow-hidden">
            <div :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'" class="whitespace-nowrap transition-transform duration-500 ease-in-out">
                <div class="inline-block w-full whitespace-normal">
                    <h2 class="mt-6 mb-4 text-2xl text-white uppercase font-heading">Increase your brand's regular profit</h2>
                    <p class="text-xl text-gray-500">If you have ever wondered how to develop your brand, this is the place for you. Take a big step forward in growing your business with this great tool.</p>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <h2 class="mt-6 mb-4 text-2xl text-white uppercase font-heading">BOOST YOUR BRAND'S PROFITS</h2>
                    <p class="text-xl text-gray-500">Looking to elevate your brand? You're in the right place. Make significant strides in expanding your business with this powerful resource.</p>
                </div>
                <div class="inline-block w-full whitespace-normal">
                    <h2 class="mt-6 mb-4 text-2xl text-white uppercase font-heading">MAXIMIZE YOUR BRAND'S EARNINGS</h2>
                    <p class="text-xl text-gray-500">Want to know the secrets to brand growth? Discover the tools you need to advance your business and increase profitability here.</p>
                </div>
            </div>
          </div>
        </div>
        <div class="w-1/2 md:w-full">
          <div class="inline-flex items-center justify-center h-40 lg:h-52 w-40 lg:w-52" style="background-image: url('boldui-assets/elements/ellipse.svg'); background-size: contain; background-repeat: no-repeat;">
            <button x-on:click="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
              <svg width="9" height="17" viewBox="0 0 9 17" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.42746 12.2517L5.42746 0.241699L3.33515 0.241699L3.33515 12.2517L0.196686 12.2517L4.3813 16.2417L8.56592 12.2517L5.42746 12.2517Z" fill="#FFEC3E"></path>
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>