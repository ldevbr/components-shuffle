<section x-data="{ category: 'all' }" class="relative py-12 md:py-24 bg-radial-dark-green">
  <div class="container px-4 mx-auto">
    <div class="text-center mb-24">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4">Blog &amp; Articles</h1>
      <p class="text-lg text-gray-500">Curated articles, resources, tips and trends from the Aurora team.</p>
    </div>
    <div class="flex flex-wrap -mx-4 mb-24 items-start">
      <div class="w-full lg:w-7/12 px-4 mb-16 lg:mb-0">
        <div>
          <a class="relative pt-18 pb-10 px-12 block rounded-xl bg-green-100 border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
            <img class="block mb-20 mx-auto" src="aurora-assets/blog/folders.png" alt="">
            <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-gray-900 font-medium bg-gray-100 rounded-full">Product</span>
            <h4 class="max-w-xl text-3xl font-semibold text-gray-900 mb-4">Effortless Asset Organization: Simplify with Bookmarking</h4>
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
          </a>
        </div>
      </div>
      <div class="w-full lg:w-5/12 px-4">
        <div>
          <a class="group block mb-6" href="#">
            <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-teal-800 rounded-full">Insights</span>
            <h4 class="text-lg font-semibold text-white group-hover:text-yellowGreen-600 mb-4">The Benefits of Bookmarking Your Marketing Assets</h4>
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-200">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-200">4 min read</span>
            </div>
          </a>
          <div class="w-full h-px mb-6 bg-teal-800"></div>
          <a class="group block mb-6" href="#">
            <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
            <h4 class="text-lg font-semibold text-white group-hover:text-yellowGreen-600 mb-4">Discover the Power of Bookmarking Platforms</h4>
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-200">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-200">4 min read</span>
            </div>
          </a>
          <div class="w-full h-px mb-6 bg-teal-800"></div>
          <a class="group block" href="#">
            <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Product</span>
            <h4 class="text-lg font-semibold text-white group-hover:text-yellowGreen-600 mb-4">Save, Share, and Succeed: Discover the Power of Bookmarking Platforms</h4>
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-200">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-200">4 min read</span>
            </div>
          </a>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full lg:w-3/12 px-4 mb-10 lg:mb-0">
        <div class="max-w-xs pr-10">
          <div class="flex h-12 py-3 px-4 mb-6 items-center bg-teal-800 rounded-lg">
            <button class="inline-block flex-shrink-0 mr-4 text-white hover:text-yellowGreen-600 focus:outline-none" type="submit">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M14.167 14.1667L17.5003 17.5001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                <path d="M2.5 9.16667C2.5 12.8486 5.48477 15.8333 9.16667 15.8333C11.0108 15.8333 12.6801 15.0846 13.887 13.8744C15.0897 12.6685 15.8333 11.0044 15.8333 9.16667C15.8333 5.48477 12.8486 2.5 9.16667 2.5C5.48477 2.5 2.5 5.48477 2.5 9.16667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </button>
            <input class="w-full text-gray-500 placeholder-gray-500 bg-transparent outline-none" type="search" placeholder="Search">
          </div>
          <ul class="pr-6">
            <li class="mb-3"><a x-on:click.prevent="category = 'all'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'all', 'font-normal text-gray-500 border-transparent': category != 'all'}" class="block px-6 text-white font-semibold border-l-2 border-yellowGreen-500" href="#">All</a></li>
            <li class="mb-3">
              <a x-on:click.prevent="category = 'featured'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'featured', 'font-normal text-gray-500 border-transparent': category != 'featured'}" class="relative group block px-6 text-gray-500 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-white bg-opacity-10"></div>
                <span class="relative">Featured</span>
              </a>
            </li>
            <li class="mb-3">
              <a x-on:click.prevent="category = 'tutorials'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'tutorials', 'font-normal text-gray-500 border-transparent': category != 'tutorials'}" class="relative group block px-6 text-gray-500 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-white bg-opacity-10"></div>
                <span class="relative">Tutorials</span>
              </a>
            </li>
            <li class="mb-3">
              <a x-on:click.prevent="category = 'product'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'product', 'font-normal text-gray-500 border-transparent': category != 'product'}" class="relative group block px-6 text-gray-500 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-white bg-opacity-10"></div>
                <span class="relative">Product</span>
              </a>
            </li>
            <li class="mb-3">
              <a x-on:click.prevent="category = 'tips'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'tips', 'font-normal text-gray-500 border-transparent': category != 'tips'}" class="relative group block px-6 text-gray-500 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-white bg-opacity-10"></div>
                <span class="relative">Tips</span>
              </a>
            </li>
            <li>
              <a x-on:click.prevent="category = 'insights'" :class="{'font-semibold text-white border-yellowGreen-500': category == 'insights', 'font-normal text-gray-500 border-transparent': category != 'insights'}" class="relative group block px-6 text-gray-500 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-white bg-opacity-10"></div>
                <span class="relative">Insights</span>
              </a>
            </li>
          </ul>
        </div>
      </div>
      <div class="w-full lg:w-9/12 px-4">
        <div class="flex flex-wrap -mx-4">
          <div x-show="category == 'featured' || category == 'all'" class="w-full sm:w-1/2 px-4 mb-16">
            <a class="group flex flex-col h-full rounded-xl" href="#">
              <div class="h-72 rounded-xl overflow-hidden">
                <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-2-medium2.png" alt="">
              </div>
              <div class="flex-grow-1 pt-6 pb-8">
                <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
                <h2 class="font-heading tracking-tight text-2xl text-white group-hover:text-yellowGreen-600 font-semibold mb-6">Save Time, Stay Organized: Uncover the Magic</h2>
                <div class="flex items-center">
                  <span class="text-sm text-gray-200">20 Jul 2023</span>
                  <span class="mx-3">
                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                  </span>
                  <span class="text-sm text-gray-200">4 min read</span>
                </div>
              </div>
            </a>
          </div>
          <div x-show="category == 'tutorials' || category == 'all'" class="w-full sm:w-1/2 px-4 mb-16">
            <a class="group flex flex-col h-full rounded-xl" href="#">
              <div class="h-72 rounded-xl overflow-hidden">
                <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-2-medium1.png" alt="">
              </div>
              <div class="flex-grow-1 pt-6 pb-8">
                <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
                <h2 class="font-heading tracking-tight text-2xl text-white group-hover:text-yellowGreen-600 font-semibold mb-6">How We Built AI-Collections: Wrapping Up</h2>
                <div class="flex items-center">
                  <span class="text-sm text-gray-200">20 Jul 2023</span>
                  <span class="mx-3">
                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                  </span>
                  <span class="text-sm text-gray-200">4 min read</span>
                </div>
              </div>
            </a>
          </div>
          <div x-show="category == 'product' || category == 'all'" class="w-full sm:w-1/2 px-4 mb-16">
            <a class="group flex flex-col h-full rounded-xl" href="#">
              <div class="h-72 rounded-xl overflow-hidden">
                <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element5.png" alt="">
              </div>
              <div class="flex-grow-1 pt-6 pb-8">
                <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
                <h2 class="font-heading tracking-tight text-2xl text-white group-hover:text-yellowGreen-600 font-semibold mb-6">Optimizing Loading Indicator</h2>
                <div class="flex items-center">
                  <span class="text-sm text-gray-200">20 Jul 2023</span>
                  <span class="mx-3">
                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                  </span>
                  <span class="text-sm text-gray-200">4 min read</span>
                </div>
              </div>
            </a>
          </div>
          <div x-show="category == 'tips' || category == 'all'" class="w-full sm:w-1/2 px-4 mb-16">
            <a class="group flex flex-col h-full rounded-xl" href="#">
              <div class="h-72 rounded-xl overflow-hidden">
                <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6.png" alt="">
              </div>
              <div class="flex-grow-1 pt-6 pb-8">
                <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
                <h2 class="font-heading tracking-tight text-2xl text-white group-hover:text-yellowGreen-600 font-semibold mb-6">Product Update July 2023</h2>
                <div class="flex items-center">
                  <span class="text-sm text-gray-200">20 Jul 2023</span>
                  <span class="mx-3">
                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                  </span>
                  <span class="text-sm text-gray-200">4 min read</span>
                </div>
              </div>
            </a>
          </div>
          <div x-show="category == 'insights' || category == 'all'" class="w-full sm:w-1/2 px-4 mb-16">
            <a class="group flex flex-col h-full rounded-xl" href="#">
              <div class="h-72 rounded-xl overflow-hidden">
                <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6.png" alt="">
              </div>
              <div class="flex-grow-1 pt-6 pb-8">
                <span class="inline-flex items-center mb-4 px-2 leading-loose text-xs text-white font-medium bg-white bg-opacity-10 rounded-full">Insights</span>
                <h2 class="font-heading tracking-tight text-2xl text-white group-hover:text-yellowGreen-600 font-semibold mb-6">Explanation our product</h2>
                <div class="flex items-center">
                  <span class="text-sm text-gray-200">20 Jul 2023</span>
                  <span class="mx-3">
                    <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                  </span>
                  <span class="text-sm text-gray-200">4 min read</span>
                </div>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>