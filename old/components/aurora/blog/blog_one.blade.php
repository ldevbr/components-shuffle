<section x-data="{ category: 'all' }" class="relative py-12 md:py-24 bg-white">
  <div class="container px-4 mx-auto">
    <div class="text-center border-b mb-16">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold mb-24">Blog &amp; Articles</h1>
      <div class="flex -mx-4 w-full lg:w-auto flex-wrap items-bottom justify-center">
        <div class="px-4"><a x-on:click.prevent="category = 'all'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'all', 'font-normal text-gray-500 border-transparent': category != 'all'}" class="inline-block px-2 sm:px-8 pb-8 leading-none font-semibold text-gray-900 sm:border-b-2 border-yellowGreen-500" href="#">All</a></div>
        <div class="px-4"><a x-on:click.prevent="category = 'featured'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'featured', 'font-normal text-gray-500 border-transparent': category != 'featured'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Featured</a></div>
        <div class="px-4"><a x-on:click.prevent="category = 'tutorials'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tutorials', 'font-normal text-gray-500 border-transparent': category != 'tutorials'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Tutorials</a></div>
        <div class="px-4"><a x-on:click.prevent="category = 'tips'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tips', 'font-normal text-gray-500 border-transparent': category != 'tips'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Tips</a></div>
        <div class="px-4"><a x-on:click.prevent="category = 'insights'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'insights', 'font-normal text-gray-500 border-transparent': category != 'insights'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Insights</a></div>
        <div class="px-4"><a x-on:click.prevent="category = 'other'" :class="{'font-semibold text-gray-900 border-yellowGreen-500':category == 'other', 'font-normal text-gray-500 border-transparent': category != 'other'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Other</a></div>
      </div>
    </div>
    <div x-show="category == 'featured' || category == 'all'" class="relative rounded-xl shadow-xl mb-16 border border-gray-200 bg-radial-dark-green overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full md:w-7/12">
          <div class="py-12 px-6 lg:py-24 lg:pl-20 lg:pr-24">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <div class="max-w-md lg:max-w-xl">
              <h2 class="font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Effortless Asset Organization: Simplify with Bookmarking</h2>
              <p class="text-lg text-gray-200 mb-4">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools...</p>
              <div class="flex items-center mb-8">
                <span class="text-sm text-gray-200">By</span>
                <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                <span class="text-sm font-medium text-white">Max Ranver</span>
              </div>
              <a class="group relative flex xs:inline-flex h-10 px-4 items-center justify-center text-sm font-semibold text-gray-700 hover:text-white hover:bg-teal-800 bg-white rounded-lg transition duration-300" href="#">
                <span class="mr-2">Read more</span>
                <span class="transform group-hover:translate-x-1">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full md:w-5/12">
          <div class="flex h-full w-full items-center justify-end">
            <img class="block w-full" src="aurora-assets/blog/blog-element-main-green.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div x-show="category == 'tutorials' || category == 'all'" class="relative rounded-xl shadow-xl mb-16 border border-gray-200 bg-radial-dark-green overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full md:w-7/12">
          <div class="py-12 px-6 lg:py-24 lg:pl-20 lg:pr-24">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <div class="max-w-md lg:max-w-xl">
              <h2 class="font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Unified Hub:</h2>
              <p class="text-lg text-gray-200 mb-4">Consolidate all your crucial assets into one unified hub. No more toggling between tools – bookmarking creates a central repository for seamless navigation.</p>
              <div class="flex items-center mb-8">
                <span class="text-sm text-gray-200">By</span>
                <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                <span class="text-sm font-medium text-white">Max Ranver</span>
              </div>
              <a class="group relative flex xs:inline-flex h-10 px-4 items-center justify-center text-sm font-semibold text-gray-700 hover:text-white hover:bg-teal-800 bg-white rounded-lg transition duration-300" href="#">
                <span class="mr-2">Read more</span>
                <span class="transform group-hover:translate-x-1">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full md:w-5/12">
          <div class="flex h-full w-full items-center justify-end">
            <img class="block w-full" src="aurora-assets/blog/blog-element-main-green.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div x-show="category == 'tips' || category == 'all'" class="relative rounded-xl shadow-xl mb-16 border border-gray-200 bg-radial-dark-green overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full md:w-7/12">
          <div class="py-12 px-6 lg:py-24 lg:pl-20 lg:pr-24">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <div class="max-w-md lg:max-w-xl">
              <h2 class="font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Swift Retrieval:</h2>
              <p class="text-lg text-gray-200 mb-4">Wave goodbye to the time-consuming search for documents. Bookmarking enables instant retrieval, saving you precious time and eliminating frustration.</p>
              <div class="flex items-center mb-8">
                <span class="text-sm text-gray-200">By</span>
                <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                <span class="text-sm font-medium text-white">Max Ranver</span>
              </div>
              <a class="group relative flex xs:inline-flex h-10 px-4 items-center justify-center text-sm font-semibold text-gray-700 hover:text-white hover:bg-teal-800 bg-white rounded-lg transition duration-300" href="#">
                <span class="mr-2">Read more</span>
                <span class="transform group-hover:translate-x-1">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full md:w-5/12">
          <div class="flex h-full w-full items-center justify-end">
            <img class="block w-full" src="aurora-assets/blog/blog-element-main-green.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div x-show="category == 'insights' || category == 'all'" class="relative rounded-xl shadow-xl mb-16 border border-gray-200 bg-radial-dark-green overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full md:w-7/12">
          <div class="py-12 px-6 lg:py-24 lg:pl-20 lg:pr-24">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <div class="max-w-md lg:max-w-xl">
              <h2 class="font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Tailored Tags:</h2>
              <p class="text-lg text-gray-200 mb-4">Customize your organization system with ease using personalized tags. Categorize and label assets effortlessly for a refined and efficient workflow.</p>
              <div class="flex items-center mb-8">
                <span class="text-sm text-gray-200">By</span>
                <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                <span class="text-sm font-medium text-white">Max Ranver</span>
              </div>
              <a class="group relative flex xs:inline-flex h-10 px-4 items-center justify-center text-sm font-semibold text-gray-700 hover:text-white hover:bg-teal-800 bg-white rounded-lg transition duration-300" href="#">
                <span class="mr-2">Read more</span>
                <span class="transform group-hover:translate-x-1">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full md:w-5/12">
          <div class="flex h-full w-full items-center justify-end">
            <img class="block w-full" src="aurora-assets/blog/blog-element-main-green.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div x-show="category == 'insights' || category == 'other'" class="relative rounded-xl shadow-xl mb-16 border border-gray-200 bg-radial-dark-green overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full md:w-7/12">
          <div class="py-12 px-6 lg:py-24 lg:pl-20 lg:pr-24">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <div class="max-w-md lg:max-w-xl">
              <h2 class="font-heading tracking-tight text-3xl md:text-4xl text-white font-semibold mb-6">Team Collaboration Boost:</h2>
              <p class="text-lg text-gray-200 mb-4">Amplify team collaboration by effortlessly sharing bookmarked resources. Keep your entire team on the same page with a simplified, shared system that fosters seamless cooperation.</p>
              <div class="flex items-center mb-8">
                <span class="text-sm text-gray-200">By</span>
                <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
                <span class="text-sm font-medium text-white">Max Ranver</span>
              </div>
              <a class="group relative flex xs:inline-flex h-10 px-4 items-center justify-center text-sm font-semibold text-gray-700 hover:text-white hover:bg-teal-800 bg-white rounded-lg transition duration-300" href="#">
                <span class="mr-2">Read more</span>
                <span class="transform group-hover:translate-x-1">
                  <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.00016 8H12.3335M12.3335 8L8.3335 4M12.3335 8L8.3335 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                  </svg>
                </span>
              </a>
            </div>
          </div>
        </div>
        <div class="w-full md:w-5/12">
          <div class="flex h-full w-full items-center justify-end">
            <img class="block w-full" src="aurora-assets/blog/blog-element-main-green.png" alt="">
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element3-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Save Time, Stay Organized: Uncover the Magic</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element4-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">How We Built AI-Collections: Wrapping Up</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element5-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">5 Common Mistakes while Bookmarking Assets</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element7-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Optimizing Loading Indicator</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element6-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Product Update July 2023</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full md:w-1/2 lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full md:max-w-sm rounded-xl bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500" href="#">
          <div class="flex-shrink-0 h-68 rounded-t-lg overflow-hidden">
            <img class="block w-full" src="aurora-assets/blog/blog-element6-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5 shadow-xl border-gray-200 border-l border-b border-r rounded-b-xl">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-400">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-400">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Product Update July 2023</h2>
            <div class="flex items-center">
              <span class="text-sm text-gray-400">By</span>
              <img class="block w-5 h-5 mx-2 rounded-full" src="aurora-assets/blog/avatar-medium.png" alt="">
              <span class="text-sm font-medium">Max Ranver</span>
            </div>
          </div>
        </a>
      </div>
    </div>
    <div>
      <nav>
        <ul class="flex items-center justify-center">
          <li class="mr-2">
            <a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md border border-gray-200 shadow-sm hover:bg-gray-50" href="#">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12.5 5L7.5 10L12.5 15" stroke="#3B5444" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </a>
          </li>
          <li class="mx-px"><a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md hover:bg-gray-50" href="#">1</a></li>
          <li class="mx-px"><a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-900 font-semibold rounded-md bg-gray-50" href="#">2</a></li>
          <li class="mx-px"><a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md hover:bg-gray-50" href="#">3</a></li>
          <li class="mx-px"><a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md hover:bg-gray-50" href="#">...</a></li>
          <li class="mx-px"><a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md hover:bg-gray-50" href="#">10</a></li>
          <li class="ml-2">
            <a class="inline-flex items-center justify-center w-9 h-9 text-sm text-gray-500 rounded-md border border-gray-200 shadow-sm hover:bg-gray-50" href="#">
              <svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M7.5 5L12.5 10L7.5 15" stroke="#3B5444" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              </svg>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</section>