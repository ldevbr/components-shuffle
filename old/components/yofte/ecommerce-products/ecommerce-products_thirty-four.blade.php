<section class="pt-20" x-data="{ slideWidth: 0, activeSlide: 0, slideCount: 4, tab: '' }" x-init="tab = $refs.tab1.textContent">
  <div class="container mx-auto px-4">
    <ul class="flex flex-wrap mb-8 items-center">
      <li class="mr-5">
        <a class="inline-block mr-5 text-xs font-bold font-heading uppercase text-gray-300" href="#">HOME</a>
        <span class="inline-block">
          <svg width="6" height="11" viewBox="0 0 6 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.131073 0.755835C-0.0436907 0.581885 -0.0436907 0.302414 0.131073 0.129744C0.305837 -0.0429273 0.588197 -0.0435662 0.76296 0.129744L5.86893 5.18707C6.04369 5.35975 6.04369 5.63922 5.86893 5.81317L0.762959 10.8705C0.588196 11.0432 0.305836 11.0432 0.131072 10.8705C-0.0436916 10.6972 -0.0436916 10.4171 0.131072 10.2444L4.78774 5.4998L0.131073 0.755835Z" fill="#151515"></path>
          </svg>
        </span>
      </li>
      <li class="mr-5">
        <a class="inline-block mr-5 text-xs font-bold font-heading uppercase text-gray-300" href="#">WATER FILTERS</a>
        <span class="inline-block">
          <svg width="6" height="11" viewBox="0 0 6 11" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.131073 0.755835C-0.0436907 0.581885 -0.0436907 0.302414 0.131073 0.129744C0.305837 -0.0429273 0.588197 -0.0435662 0.76296 0.129744L5.86893 5.18707C6.04369 5.35975 6.04369 5.63922 5.86893 5.81317L0.762959 10.8705C0.588196 11.0432 0.305836 11.0432 0.131072 10.8705C-0.0436916 10.6972 -0.0436916 10.4171 0.131072 10.2444L4.78774 5.4998L0.131073 0.755835Z" fill="#151515"></path>
          </svg>
        </span>
      </li>
      <li><a class="inline-block text-xs font-bold font-heading uppercase text-gray-300" href="#">BRILE WATER FILTER CARAFE</a></li>
    </ul>
    <div class="flex flex-wrap items-center -mx-4 mb-24 lg:mb-52">
      <div class="w-full lg:w-1/3 px-4 mb-10 lg:mb-0">
        <span class="text-gray-500">Brille</span>
        <h2 class="mt-2 mb-6 max-w-xl text-5xl md:text-6xl font-bold font-heading">BRILE water filter carafe</h2>
        <div class="mb-8">
          <button>
            <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
          </button>
          <button>
            <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
          </button>
          <button>
            <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
          </button>
          <button>
            <img class="h-6" src="yofte-assets/elements/star-gold.svg" alt="">
          </button>
          <button>
            <img class="h-6" src="yofte-assets/elements/star-gray.svg" alt="">
          </button>
        </div>
        <p class="inline-block mb-8 text-2xl font-bold font-heading text-blue-300">
          <span>$29.99</span>
          <span class="font-normal text-base text-gray-400 line-through">$33.69</span>
        </p>
        <p class="max-w-md text-gray-500">Maecenas commodo libero ut molestie dictum. Morbi placerat eros id porttitor sagittis.</p>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-40 lg:mb-0">
        <div class="relative" style="height: 564px;">
          <a x-on:click.prevent="activeSlide > 0 ? (activeSlide -= 1, slideWidth -= $refs['slide' + (activeSlide + 1)].offsetWidth) : null" class="absolute z-50 top-1/2 left-0 ml-8 transform translate-1/2" href="#">
            <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M9 16.0185C9.268 16.2905 9.268 16.7275 9 16.9975C8.732 17.2675 8.299 17.2685 8.031 16.9975L0.201 9.0895C-0.067 8.8195 -0.067 8.3825 0.201 8.1105L8.031 0.2025C8.299 -0.0675 8.732 -0.0675 9 0.2025C9.268 0.4735 9.268 0.9115 9 1.1815L1.859 8.6005L9 16.0185Z" fill="#1F40FF"></path>
            </svg>
          </a>
          <div class="overflow-hidden h-full">
            <div :style="'transform: translateX(-' + slideWidth + 'px)'" class="flex transition-transform duration-500 ease-in-out">
                <div x-ref="slide1" class="flex-shrink-0 w-full">
                    <img class="object-cover w-full h-full" src="yofte-assets/images/product-bottle.png" alt="">
                </div>
                <div x-ref="slide2" class="flex-shrink-0 w-full">
                    <img class="object-cover w-full h-full" src="yofte-assets/images/product-bottle2.png" alt="">
                </div>
                <div x-ref="slide3" class="flex-shrink-0 w-full">
                    <img class="object-cover w-full h-full" src="yofte-assets/images/product-bottle3.png" alt="">
                </div>
                <div x-ref="slide4" class="flex-shrink-0 w-full">
                    <img class="object-cover w-full h-full" src="yofte-assets/images/product-bottle4.png" alt="">
                </div>
            </div>
          </div>
          <a x-on:click.prevent="activeSlide < slideCount - 1 ? (activeSlide += 1, slideWidth += $refs['slide' + activeSlide].offsetWidth) : activeSlide = slideCount - 1" class="absolute z-50 top-1/2 right-0 mr-8 transform translate-1/2" href="#">
            <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M0.19922 1.1817C-0.0687795 0.909696 -0.0687794 0.472695 0.19922 0.202695C0.46722 -0.0673054 0.90022 -0.0683048 1.16822 0.202695L8.99822 8.11069C9.26622 8.3807 9.26622 8.81769 8.99822 9.08969L1.16822 16.9977C0.900219 17.2677 0.467218 17.2677 0.199219 16.9977C-0.0687809 16.7267 -0.0687808 16.2887 0.199219 16.0187L7.34022 8.5997L0.19922 1.1817Z" fill="#1F40FF"></path>
            </svg>
          </a>
          <div class="flex justify-center -mt-12 -mx-2">
            <a class="inline-block mr-4 h-28 w-1/4" href="#">
              <img class="w-full h-full object-cover" src="yofte-assets/images/product-bottle2.png" alt="">
            </a>
            <a class="inline-block h-28 w-1/4" href="#">
              <img class="w-full h-full object-cover" src="yofte-assets/images/product-bottle3.png" alt="">
            </a>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-1/3 px-4">
        <div class="flex mb-12 -mx-4">
          <div class="w-1/2 px-4">
            <span class="block mb-4 font-bold font-heading text-gray-400 uppercase">QTY</span>
            <div class="inline-flex items-center px-4 font-semibold font-heading text-gray-500 border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" x-data="{ quantity: 1 }">
                <button x-on:click="quantity > 1 ? quantity-- : quantity" class="py-2 hover:text-gray-700">
                  <svg width="12" height="2" viewBox="0 0 12 2" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="12" width="2" height="12" transform="rotate(90 12 0)" fill="currentColor"></rect></g></svg>
                </button>
                <input class="w-12 m-0 px-2 py-4 text-center md:text-right border-0 focus:ring-transparent focus:outline-none rounded-md" type="number" x-model="quantity" placeholder="1">
                <button x-on:click="quantity++" class="py-2 hover:text-gray-700">
                  <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><g opacity="0.35"><rect x="5" width="2" height="12" fill="currentColor"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="currentColor"></rect></g></svg>
                </button>
            </div>
          </div>
          <div class="w-1/2 px-4">
            <span class="block mb-4 font-bold font-heading text-gray-400 uppercase">Size</span>
            <select class="pl-6 pr-10 py-4 font-semibold font-heading text-gray-500 border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" name="" id="">
              <option value="1">Medium</option>
              <option value="2">Small</option>
              <option value="3">Large</option>
            </select>
          </div>
        </div>
        <div class="flex mb-14 items-center">
          <a class="inline-block w-full mr-6 bg-orange-300 hover:bg-orange-400 text-center text-white font-bold font-heading py-5 px-8 rounded-md uppercase transition duration-200" href="#">Add to cart</a>
          <a class="flex-shrink-0 inline-flex mr-4 items-center justify-center w-16 h-16 rounded-md border hover:border-gray-500" href="#">
            <svg width="27" height="27" viewBox="0 0 27 27" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M13.4993 26.2061L4.70067 16.9253C3.9281 16.1443 3.41815 15.1374 3.24307 14.0471C3.06798 12.9568 3.23664 11.8385 3.72514 10.8505V10.8505C4.09415 10.1046 4.63318 9.45803 5.29779 8.96406C5.96241 8.47008 6.73359 8.14284 7.54782 8.00931C8.36204 7.87578 9.19599 7.93978 9.98095 8.19603C10.7659 8.45228 11.4794 8.89345 12.0627 9.48319L13.4993 10.9358L14.9359 9.48319C15.5192 8.89345 16.2327 8.45228 17.0177 8.19603C17.8026 7.93978 18.6366 7.87578 19.4508 8.00931C20.265 8.14284 21.0362 8.47008 21.7008 8.96406C22.3654 9.45803 22.9045 10.1046 23.2735 10.8505V10.8505C23.762 11.8385 23.9306 12.9568 23.7556 14.0471C23.5805 15.1374 23.0705 16.1443 22.298 16.9253L13.4993 26.2061Z" stroke="black" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </a>
        </div>
        <div class="flex items-center">
          <span class="mr-8 text-gray-500 font-bold font-heading uppercase">SHARE IT</span>
          <a class="mr-1 w-8 h-8" href="#">
            <img src="yofte-assets/buttons/facebook-circle.svg" alt="">
          </a>
          <a class="mr-1 w-8 h-8" href="#">
            <img src="yofte-assets/buttons/instagram-circle.svg" alt="">
          </a>
          <a class="w-8 h-8" href="#">
            <img src="yofte-assets/buttons/twitter-circle.svg" alt="">
          </a>
        </div>
      </div>
    </div>
  </div>
  <div class="bg-gray-100">
    <div class="container mx-auto px-4">
      <div class="relative pt-12 pb-20 lg:pt-20">
        <ul class="lg:absolute top-0 lg:-mt-16 mb-8 lg:mb-0 flex flex-wrap">
          <li class="w-1/2 lg:w-auto text-center"><a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" class="inline-block px-2 md:px-10 text-gray-500 font-bold font-heading bg-white shadow-2xl py-8" :class="{ 'bg-white shadow-2xl py-8': tab == $refs.tab1.textContent, 'hover:text-gray-700 py-6': tab != $refs.tab1.textContent }" href="#">Description</a></li>
          <li class="w-1/2 lg:w-auto text-center"><a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" class="inline-block px-2 md:px-10 text-gray-500 font-bold font-heading hover:text-gray-700 py-6" :class="{ 'bg-white shadow-2xl py-8': tab == $refs.tab2.textContent, 'hover:text-gray-700 py-6': tab != $refs.tab2.textContent }" href="#">Customer reviews</a></li>
          <li class="w-1/2 lg:w-auto text-center"><a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" class="inline-block px-2 md:px-10 text-gray-500 font-bold font-heading hover:text-gray-700 py-6" :class="{ 'bg-white shadow-2xl py-8': tab == $refs.tab3.textContent, 'hover:text-gray-700 py-6': tab != $refs.tab3.textContent }" href="#">Shipping &amp; returns</a></li>
          <li class="w-1/2 lg:w-auto text-center"><a x-ref="tab4" x-on:click.prevent="tab = $refs.tab4.textContent" class="inline-block px-2 md:px-10 text-gray-500 font-bold font-heading hover:text-gray-700 py-6" :class="{ 'bg-white shadow-2xl py-8': tab == $refs.tab4.textContent, 'hover:text-gray-700 py-6': tab != $refs.tab4.textContent }" href="#">Brand</a></li>
        </ul>
        <h3 class="mb-8 text-3xl font-bold font-heading text-blue-300">Summer collection and laoreet get</h3>
        <p class="max-w-2xl text-gray-500">I had interdum at ante porta, eleifend feugiat nunc. In semper euismod mi a accums lorem sad. Morbi at auctor nibh. Aliquam tincidunt placerat mollis. Lorem euismod dignissim, felis tortor ollis eros, non ultricies turpis.</p>
      </div>
    </div>
  </div>
</section>