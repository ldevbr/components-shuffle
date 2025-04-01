<section x-data="{ category: 'all' }">
  <div class="py-12 md:py-24 bg-radial-dark-green">
    <div class="container px-4 pb-12 lg:pb-24 mx-auto">
      <div class="text-center mb-24">
        <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold text-white mb-4">Blog &amp; Articles</h1>
        <p class="text-lg text-gray-400">Articles about tips, resources, and strategy.</p>
      </div>
      <a class="group block" href="#">
        <div class="flex flex-wrap -mx-4 items-center">
          <div class="w-full md:w-1/2 lg:w-5/12 px-4 mt-10 lg:mt-0 order-last md:order-first">
            <div class="max-w-sm">
              <div class="flex mb-4 items-center">
                <span class="text-sm text-gray-400">20 Jul 2023</span>
                <span class="mx-3">
                  <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                </span>
                <span class="text-sm text-gray-400">4 min read</span>
              </div>
              <h2 class="group-hover:text-yellowGreen-600 font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Effortless Asset Organization: Simplify with Bookmarking</h2>
              <p class="text-lg text-gray-300 mb-4">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools...</p>
              <div class="flex items-center">
                <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
                <div class="ml-3">
                  <span class="block text-sm font-semibold text-white">Max Ranver</span>
                  <span class="block text-sm font-medium text-gray-300">Content Writer, Aurora</span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-full md:w-1/2 lg:w-7/12 px-4">
            <div class="flex h-full w-full items-center justify-end">
              <img class="block w-full object-cover rounded-3xl group-hover:border-yellowGreen-500 ring ring-transparent group-hover:ring-yellowGreen-500" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
            </div>
          </div>
        </div>
      </a>
    </div>
  </div>
  <div class="py-12 md:py-24 bg-white">
    <div class="container px-4 mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-3/12 px-4 mb-10 lg:mb-0">
          <div class="max-w-xs pr-10">
            <div class="flex h-12 py-3 px-4 mb-6 items-center bg-gray-50 bg-opacity-50 border rounded-lg">
              <button class="inline-block flex-shrink-0 mr-4 text-gray-900 hover:text-yellowGreen-600 focus:outline-none" type="submit">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <path d="M14.167 14.1667L17.5003 17.5001" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  <path d="M2.5 9.16667C2.5 12.8486 5.48477 15.8333 9.16667 15.8333C11.0108 15.8333 12.6801 15.0846 13.887 13.8744C15.0897 12.6685 15.8333 11.0044 15.8333 9.16667C15.8333 5.48477 12.8486 2.5 9.16667 2.5C5.48477 2.5 2.5 5.48477 2.5 9.16667Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                </svg>
              </button>
              <input class="w-full text-gray-400 placeholder-gray-500 bg-transparent outline-none" type="search" placeholder="Search">
            </div>
            <ul class="pr-6">
              <li class="mb-3"><a x-on:click.prevent="category = 'all'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'all', 'font-normal text-gray-400 border-transparent': category != 'all'}" class="block px-6 text-gray-900 font-semibold border-l-2 border-yellowGreen-500" href="#">All</a></li>
              <li class="mb-3">
                <a x-on:click.prevent="category = 'featured'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'featured', 'font-normal text-gray-400 border-transparent': category != 'featured'}" class="relative group block px-6 text-gray-400 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                  <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-gray-50"></div>
                  <span class="relative">Featured</span>
                </a>
              </li>
              <li class="mb-3">
                <a x-on:click.prevent="category = 'tutorials'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tutorials', 'font-normal text-gray-400 border-transparent': category != 'tutorials'}" class="relative group block px-6 text-gray-400 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                  <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-gray-50"></div>
                  <span class="relative">Tutorials</span>
                </a>
              </li>
              <li class="mb-3">
                <a x-on:click.prevent="category = 'product'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'product', 'font-normal text-gray-400 border-transparent': category != 'product'}" class="relative group block px-6 text-gray-400 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                  <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-gray-50"></div>
                  <span class="relative">Product</span>
                </a>
              </li>
              <li class="mb-3">
                <a x-on:click.prevent="category = 'tips'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tips', 'font-normal text-gray-400 border-transparent': category != 'tips'}" class="relative group block px-6 text-gray-400 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                  <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-gray-50"></div>
                  <span class="relative">Tips</span>
                </a>
              </li>
              <li>
                <a x-on:click.prevent="category = 'insights'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'insights', 'font-normal text-gray-400 border-transparent': category != 'insights'}" class="relative group block px-6 text-gray-400 font-base border-l-2 border-transparent hover:border-yellowGreen-500" href="#">
                  <div class="group-hover:animate-fill absolute top-0 left-0 h-full bg-gray-50"></div>
                  <span class="relative">Insights</span>
                </a>
              </li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-9/12 px-4">
          <div class="flex flex-wrap -mx-4">
            <div x-show="category == 'featured' || category == 'all'" class="w-full md:w-1/2 px-4 mb-16">
              <a class="flex flex-col h-full p-2 bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
                <div class="h-64 w-full rounded-xl overflow-hidden">
                  <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-2-medium2-green.png" alt="">
                </div>
                <div class="flex-grow-1 pt-6 pb-8 px-6">
                  <div class="flex mb-2 items-center">
                    <span class="text-sm text-gray-400">20 Jul 2023</span>
                    <span class="mx-3">
                      <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                    </span>
                    <span class="text-sm text-gray-400">4 min read</span>
                  </div>
                  <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-6">Save Time, Stay Organized: Uncover the Magic</h2>
                  <p class="text-sm text-gray-400 mb-4">Discover transformative hacks that will revolutionize your productivity</p>
                  <div class="flex items-center">
                    <span class="text-sm text-gray-400">By</span>
                    <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                    <span class="text-sm font-medium">Max Ranver</span>
                  </div>
                </div>
              </a>
            </div>
            <div x-show="category == 'tutorials' || category == 'all'" class="w-full md:w-1/2 px-4 mb-16">
              <a class="flex flex-col h-full p-2 bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
                <div class="h-64 rounded-xl overflow-hidden">
                  <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-3-medium3-green.png" alt="">
                </div>
                <div class="flex-grow-1 pt-6 pb-8 px-6">
                  <div class="flex mb-2 items-center">
                    <span class="text-sm text-gray-400">20 Jul 2023</span>
                    <span class="mx-3">
                      <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                    </span>
                    <span class="text-sm text-gray-400">4 min read</span>
                  </div>
                  <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-6">How We Built AI-Collections: Wrapping Up</h2>
                  <p class="text-sm text-gray-400 mb-4">Remarkable journey behind AI-Collections as we reflect on the challenges and invaluable lessons</p>
                  <div class="flex items-center">
                    <span class="text-sm text-gray-400">By</span>
                    <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                    <span class="text-sm font-medium">Max Ranver</span>
                  </div>
                </div>
              </a>
            </div>
            <div x-show="category == 'product' || category == 'all'" class="w-full md:w-1/2 px-4 mb-16">
              <a class="flex flex-col h-full p-2 bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
                <div class="h-64 rounded-xl overflow-hidden">
                  <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6-green.png" alt="">
                </div>
                <div class="flex-grow-1 pt-6 pb-8 px-6">
                  <div class="flex mb-2 items-center">
                    <span class="text-sm text-gray-400">20 Jul 2023</span>
                    <span class="mx-3">
                      <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                    </span>
                    <span class="text-sm text-gray-400">4 min read</span>
                  </div>
                  <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-6">How We Built AI-Collections: Wrapping Upc</h2>
                  <p class="text-sm text-gray-400 mb-4">Remarkable journey behind AI-Collections as we reflect on the challenges and invaluable lessons</p>
                  <div class="flex items-center">
                    <span class="text-sm text-gray-400">By</span>
                    <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                    <span class="text-sm font-medium">Max Ranver</span>
                  </div>
                </div>
              </a>
            </div>
            <div x-show="category == 'tips' || category == 'all'" class="w-full md:w-1/2 px-4 mb-16">
              <a class="flex flex-col h-full p-2 bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
                <div class="h-64 rounded-xl overflow-hidden">
                  <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6-green.png" alt="">
                </div>
                <div class="flex-grow-1 pt-6 pb-8 px-6">
                  <div class="flex mb-2 items-center">
                    <span class="text-sm text-gray-400">20 Jul 2023</span>
                    <span class="mx-3">
                      <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                    </span>
                    <span class="text-sm text-gray-400">4 min read</span>
                  </div>
                  <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-6">Product Update June 2023</h2>
                  <p class="text-sm text-gray-400 mb-4">Discover transformative hacks that will revolutionize your productivity</p>
                  <div class="flex items-center">
                    <span class="text-sm text-gray-400">By</span>
                    <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                    <span class="text-sm font-medium">Max Ranver</span>
                  </div>
                </div>
              </a>
            </div>
            <div x-show="category == 'insights' || category == 'all'" class="w-full md:w-1/2 px-4 mb-16">
              <a class="flex flex-col h-full p-2 bg-white rounded-xl shadow-xl overflow-hidden border border-gray-100 hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
                <div class="h-64 rounded-xl overflow-hidden">
                  <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6-green.png" alt="">
                </div>
                <div class="flex-grow-1 pt-6 pb-8 px-6">
                  <div class="flex mb-2 items-center">
                    <span class="text-sm text-gray-400">20 Jul 2023</span>
                    <span class="mx-3">
                      <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
                    </span>
                    <span class="text-sm text-gray-400">4 min read</span>
                  </div>
                  <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-6">Explanation our product</h2>
                  <p class="text-sm text-gray-400 mb-4">Discover transformative hacks that will revolutionize your productivity</p>
                  <div class="flex items-center">
                    <span class="text-sm text-gray-400">By</span>
                    <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                    <span class="text-sm font-medium">Max Ranver</span>
                  </div>
                </div>
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>