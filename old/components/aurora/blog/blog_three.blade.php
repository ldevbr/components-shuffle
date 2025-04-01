<section x-data="{ category: 'all' }" class="relative py-12 md:py-24 bg-gray-50">
  <div class="container px-4 mx-auto">
    <div class="border-b mb-16">
      <h1 class="font-heading tracking-tight text-4xl sm:text-5xl lg:text-6xl font-bold mb-24">Blog &amp; Articles</h1>
      <div class="flex flex-wrap justify-between">
        <div class="flex -mx-4 w-full lg:w-auto flex-wrap items-bottom">
          <div class="px-4"><a x-on:click.prevent="category = 'all'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'all', 'font-normal text-gray-500 border-transparent': category != 'all'}" class="inline-block px-2 sm:px-8 pb-8 leading-none font-semibold text-gray-900 sm:border-b-2 border-yellowGreen-500" href="#">All</a></div>
          <div class="px-4"><a x-on:click.prevent="category = 'featured'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'featured', 'font-normal text-gray-500 border-transparent': category != 'featured'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Featured</a></div>
          <div class="px-4"><a x-on:click.prevent="category = 'tutorials'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tutorials', 'font-normal text-gray-500 border-transparent': category != 'tutorials'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Tutorials</a></div>
          <div class="px-4"><a x-on:click.prevent="category = 'tips'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'tips', 'font-normal text-gray-500 border-transparent': category != 'tips'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Tips</a></div>
          <div class="px-4"><a x-on:click.prevent="category = 'insights'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'insights', 'font-normal text-gray-500 border-transparent': category != 'insights'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Insights</a></div>
          <div class="px-4"><a x-on:click.prevent="category = 'other'" :class="{'font-semibold text-gray-900 border-yellowGreen-500': category == 'other', 'font-normal text-gray-500 border-transparent': category != other'}" class="inline-block px-2 pb-8 leading-none text-gray-500 hover:text-gray-900 sm:border-b-2 border-transparent hover:border-yellowGreen-500" href="#">Other</a></div>
        </div>
        <div class="relative flex w-full lg:w-auto justify-end pb-8 lg:pb-0 order-first lg:order-last">
          <input class="h-9 animate-searchInput hidden py-1 px-3 text-sm mr-4 bg-transparent text-gray-400 placeholder-gray-400 border border-gray-200 focus:border-yellowGreen-500 rounded-full outline-none ring-2 ring-transparent focus:ring-yellowGreen-500" type="search" placeholder="Search...">
          <button class="h-8 py-1 searchButton inline-block cursor-pointer text-gray-900 hover:text-yellowGreen-500 focus:outline-none" type="button">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M17 17L21 21" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
              <path d="M3 11C3 15.4183 6.58172 19 11 19C13.213 19 15.2161 18.1015 16.6644 16.6493C18.1077 15.2022 19 13.2053 19 11C19 6.58172 15.4183 3 11 3C6.58172 3 3 6.58172 3 11Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
          </button>
        </div>
      </div>
    </div>
    <div class="mb-16">
      <a x-show="category == 'featured' || category == 'all'" class="group flex flex-wrap -mx-4 items-center mb-8" href="#">
        <div class="w-full md:w-1/2 lg:w-7/12 px-4 mb-8 md:mb-0">
          <div class="flex h-full w-full items-center">
            <img class="block w-full h-full object-cover rounded-3xl group-hover:border-yellowGreen-500 border shadow-lg ring ring-transparent group-hover:ring-yellowGreen-500 group-hover:shadow-none" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 px-4">
          <div class="max-w-md md:ml-auto">
            <div class="flex mb-4 items-center">
              <span class="inline-flex items-center h-6 px-2 text-sm text-gray-700 font-medium bg-gray-100 rounded-full">Product</span>
              <span class="inline-block mx-4">
                <svg width="1" height="24" viewBox="0 0 1 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.5" y1="2.18558e-08" x2="0.499999" y2="24" stroke="#E3E8E5"></line></svg>
              </span>
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-4xl text-gray-900 group-hover:text-yellowGreen-600 font-semibold mb-6">Effortless Asset Organization: Simplify with Bookmarking</h2>
            <p class="text-lg text-gray-500 mb-4">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools...</p>
            <div class="flex items-center mb-8">
              <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </div>
      </a>
      <a x-show="category == 'tutorials' || category == 'all'" class="group flex flex-wrap -mx-4 items-center mb-8" href="#">
        <div class="w-full md:w-1/2 lg:w-7/12 px-4 mb-8 md:mb-0">
          <div class="flex h-full w-full items-center">
            <img class="block w-full h-full object-cover rounded-3xl group-hover:border-yellowGreen-500 border shadow-lg ring ring-transparent group-hover:ring-yellowGreen-500 group-hover:shadow-none" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 px-4">
          <div class="max-w-md md:ml-auto">
            <div class="flex mb-4 items-center">
              <span class="inline-flex items-center h-6 px-2 text-sm text-gray-700 font-medium bg-gray-100 rounded-full">Product</span>
              <span class="inline-block mx-4">
                <svg width="1" height="24" viewBox="0 0 1 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.5" y1="2.18558e-08" x2="0.499999" y2="24" stroke="#E3E8E5"></line></svg>
              </span>
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-4xl text-gray-900 group-hover:text-yellowGreen-600 font-semibold mb-6">Unified Hub:</h2>
            <p class="text-lg text-gray-500 mb-4">Consolidate all your crucial assets into one unified hub. No more toggling between tools – bookmarking creates a central repository for seamless navigation.</p>
            <div class="flex items-center mb-8">
              <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </div>
      </a>
      <a x-show="category == 'tips' || category == 'all'" class="group flex flex-wrap -mx-4 items-center mb-8" href="#">
        <div class="w-full md:w-1/2 lg:w-7/12 px-4 mb-8 md:mb-0">
          <div class="flex h-full w-full items-center">
            <img class="block w-full h-full object-cover rounded-3xl group-hover:border-yellowGreen-500 border shadow-lg ring ring-transparent group-hover:ring-yellowGreen-500 group-hover:shadow-none" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 px-4">
          <div class="max-w-md md:ml-auto">
            <div class="flex mb-4 items-center">
              <span class="inline-flex items-center h-6 px-2 text-sm text-gray-700 font-medium bg-gray-100 rounded-full">Product</span>
              <span class="inline-block mx-4">
                <svg width="1" height="24" viewBox="0 0 1 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.5" y1="2.18558e-08" x2="0.499999" y2="24" stroke="#E3E8E5"></line></svg>
              </span>
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-4xl text-gray-900 group-hover:text-yellowGreen-600 font-semibold mb-6">Swift Retrieval:</h2>
            <p class="text-lg text-gray-500 mb-4">Wave goodbye to the time-consuming search for documents. Bookmarking enables instant retrieval, saving you precious time and eliminating frustration.</p>
            <div class="flex items-center mb-8">
              <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </div>
      </a>
      <a x-show="category == 'insights' || category == 'all'" class="group flex flex-wrap -mx-4 items-center mb-8" href="#">
        <div class="w-full md:w-1/2 lg:w-7/12 px-4 mb-8 md:mb-0">
          <div class="flex h-full w-full items-center">
            <img class="block w-full h-full object-cover rounded-3xl group-hover:border-yellowGreen-500 border shadow-lg ring ring-transparent group-hover:ring-yellowGreen-500 group-hover:shadow-none" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 px-4">
          <div class="max-w-md md:ml-auto">
            <div class="flex mb-4 items-center">
              <span class="inline-flex items-center h-6 px-2 text-sm text-gray-700 font-medium bg-gray-100 rounded-full">Product</span>
              <span class="inline-block mx-4">
                <svg width="1" height="24" viewBox="0 0 1 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.5" y1="2.18558e-08" x2="0.499999" y2="24" stroke="#E3E8E5"></line></svg>
              </span>
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-4xl text-gray-900 group-hover:text-yellowGreen-600 font-semibold mb-6">Tailored Tags:</h2>
            <p class="text-lg text-gray-500 mb-4">Customize your organization system with ease using personalized tags. Categorize and label assets effortlessly for a refined and efficient workflow.</p>
            <div class="flex items-center mb-8">
              <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </div>
      </a>
      <a x-show="category == 'other' || category == 'other'" class="group flex flex-wrap -mx-4 items-center" href="#">
        <div class="w-full md:w-1/2 lg:w-7/12 px-4 mb-8 md:mb-0">
          <div class="flex h-full w-full items-center">
            <img class="block w-full h-full object-cover rounded-3xl group-hover:border-yellowGreen-500 border shadow-lg ring ring-transparent group-hover:ring-yellowGreen-500 group-hover:shadow-none" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
        </div>
        <div class="w-full md:w-1/2 lg:w-5/12 px-4">
          <div class="max-w-md md:ml-auto">
            <div class="flex mb-4 items-center">
              <span class="inline-flex items-center h-6 px-2 text-sm text-gray-700 font-medium bg-gray-100 rounded-full">Product</span>
              <span class="inline-block mx-4">
                <svg width="1" height="24" viewBox="0 0 1 24" fill="none" xmlns="http://www.w3.org/2000/svg"><line x1="0.5" y1="2.18558e-08" x2="0.499999" y2="24" stroke="#E3E8E5"></line></svg>
              </span>
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-4xl text-gray-900 group-hover:text-yellowGreen-600 font-semibold mb-6">Team Collaboration Boost:</h2>
            <p class="text-lg text-gray-500 mb-4">Amplify team collaboration by effortlessly sharing bookmarked resources. Keep your entire team on the same page with a simplified, shared system that fosters seamless cooperation.</p>
            <div class="flex items-center mb-8">
              <img class="block w-12 h-12 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </div>
      </a>
    </div>
    <h4 class="text-2xl font-semibold text-gray-900 mb-8">Tutorials</h4>
    <div class="flex flex-wrap -mx-4 -mb-16">
      <div class="w-full lg:w-1/2 px-4 mb-16">
        <a class="group flex flex-col h-full rounded-xl shadow-lg bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500 overflow-hidden border-gray-200 border-l border-b border-r rounded-b-xl" href="#">
          <div class="flex-shrink-0 h-72 rounded-t-lg overflow-hidden">
            <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-2-medium2-green.png" alt="">
          </div>
          <div class="h-full pt-6 pb-8 px-6">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-2xl text-gray-900 font-semibold mb-4">Save Time, Stay Organized: Uncover the Magic</h2>
            <div class="flex items-center">
              <img class="block w-8 h-8 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-medium">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-1/2 px-4 mb-16">
        <a class="group flex flex-col h-full rounded-xl shadow-lg bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500 overflow-hidden border-gray-200 border-l border-b border-r rounded-b-xl" href="#">
          <div class="flex-shrink-0 h-72 rounded-t-lg overflow-hidden">
            <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-2-medium3-green.png" alt="">
          </div>
          <div class="h-full pt-6 pb-8 px-6">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-2xl text-gray-900 font-semibold mb-4">How We Built AI-Collections: Wrapping Up</h2>
            <div class="flex items-center">
              <img class="block w-8 h-8 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-medium">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
    <h4 class="text-2xl font-semibold text-gray-900 mt-16 mb-8">Insights</h4>
    <div class="flex flex-wrap -mx-4 -mb-16">
      <div class="w-full lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full rounded-xl shadow-lg bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500 overflow-hidden border-gray-200 border-l border-b border-r rounded-b-xl" href="#">
          <div class="flex-shrink-0 h-72 rounded-t-lg overflow-hidden">
            <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element7-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Optimizing Loading Indicator</h2>
            <div class="flex items-center">
              <img class="block w-8 h-8 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full rounded-xl shadow-lg bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500 overflow-hidden border-gray-200 border-l border-b border-r rounded-b-xl" href="#">
          <div class="flex-shrink-0 h-72 rounded-t-lg overflow-hidden">
            <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Product Update July 2023</h2>
            <div class="flex items-center">
              <img class="block w-8 h-8 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-4 mb-16">
        <a class="group flex flex-col h-full rounded-xl shadow-lg bg-white border border-transparent hover:border-yellowGreen-500 ring ring-transparent hover:ring-yellowGreen-500 overflow-hidden border-gray-200 border-l border-b border-r rounded-b-xl" href="#">
          <div class="flex-shrink-0 h-72 rounded-t-lg overflow-hidden">
            <img class="block w-full h-full object-cover" src="aurora-assets/blog/blog-element6-green.png" alt="">
          </div>
          <div class="h-full py-10 md:pt-6 md:pb-8 px-5">
            <div class="flex mb-4 items-center">
              <span class="text-sm text-gray-500">20 Jul 2023</span>
              <span class="mx-3">
                <svg width="4" height="4" viewBox="0 0 4 4" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="2" cy="2" r="2" fill="#D2DAD5"></circle></svg>
              </span>
              <span class="text-sm text-gray-500">4 min read</span>
            </div>
            <h2 class="font-heading tracking-tight text-xl text-gray-900 font-semibold mb-4">Product Update June 2023</h2>
            <div class="flex items-center">
              <img class="block w-8 h-8 rounded-full object-contain" src="aurora-assets/blog/avatar-medium.png" alt="">
              <div class="ml-3">
                <span class="block text-sm font-semibold">Max Ranver</span>
                <span class="block text-sm font-medium text-gray-500">Content Writer, Aurora</span>
              </div>
            </div>
          </div>
        </a>
      </div>
    </div>
  </div>
</section>