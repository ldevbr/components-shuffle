<section x-data="{ showContent: false }" class="py-12 md:py-24 bg-neutral-50">
  <div class="container mx-auto px-4">
    <div class="pb-14 mb-2 border-b border-neutral-900">
      <h1 class="text-6xl sm:text-9xl xl:text-11xl font-semibold font-heading">Blog</h1>
    </div>
    <p class="text-4xl font-semibold mb-10 tracking-tight">The most important news</p>
    <div class="flex flex-wrap -m-4 mb-8">
      <div class="w-full md:w-1/2 p-3">
        <div class="bg-white rounded-4xl px-6 md:px-12 py-12 h-full">
          <div class="flex flex-wrap items-center -m-4 mb-8 lg:mb-18">
            <div class="w-full lg:w-2/3 p-4">
              <span class="block text-neutral-600 text-xl font-semibold mb-6 tracking-tight">Big news</span>
              <a class="block text-neutral-800 text-3xl font-medium hover:underline mb-3 tracking-tight max-w-xs" href="#">The Rise of Video Marketing: Engage Your Audience Like Never Before!</a>
              <p class="text-neutral-600 text-lg font-medium mb-11 max-w-xs tracking-tight">Video marketing is taking the digital world by storm.</p>
              <div class="flex flex-wrap gap-6">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-green-100"></div>
                  <p class="text-neutral-600 font-medium tracking-tight">design</p>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-orange-200"></div>
                  <p class="text-neutral-600 font-medium tracking-tight">vid marketing</p>
                </div>
              </div>
            </div>
            <div class="w-full lg:w-1/3 p-4">
              <img class="mx-auto h-64 object-cover rounded-3xl" src="mirga-assets/images/blog/blog-picture1.png" alt="">
            </div>
          </div>
          <div class="flex items-center justify-between flex-wrap gap-4">
            <p class="text-neutral-600 text-xl font-semibold tracking-tight">Thu 12 Oct, 4 AM</p>
            <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Read more</a>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-3">
        <div class="bg-white rounded-4xl px-6 md:px-12 py-12 h-full">
          <div class="flex flex-wrap items-center -m-2 mb-8 lg:mb-18">
            <div class="w-full lg:w-2/3 p-4">
              <span class="block text-neutral-600 text-xl font-semibold mb-6 tracking-tight">Main room</span>
              <a class="block text-neutral-800 text-3xl font-medium hover:underline mb-3 tracking-tight max-w-xs" href="#">Email Marketing Done Right: Crafting Campaigns That Convert</a>
              <p class="text-neutral-600 text-lg font-medium mb-11 max-w-xs tracking-tight">Email marketing remains a powerful tool for conversions.</p>
              <div class="flex flex-wrap gap-6">
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-purple-50"></div>
                  <p class="text-neutral-600 font-medium tracking-tight">campaigns</p>
                </div>
                <div class="flex items-center gap-2">
                  <div class="w-3 h-3 bg-orange-200"></div>
                  <p class="text-neutral-600 font-medium tracking-tight">vid marketing</p>
                </div>
              </div>
            </div>
            <div class="w-full lg:w-1/3 p-4">
              <img class="mx-auto h-64 object-cover rounded-3xl" src="mirga-assets/images/blog/blog-picture2.png" alt="">
            </div>
          </div>
          <div class="flex items-center justify-between flex-wrap gap-4">
            <p class="text-neutral-600 text-xl font-semibold tracking-tight">Thu 11 Oct, 8 AM</p>
            <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Read more</a>
          </div>
        </div>
      </div>
      <div :class="{ 'hidden': !showContent }" class="hidden w-full md:w-1/2 p-3">
          <div class="bg-white rounded-4xl px-6 md:px-12 py-12 h-full">
              <div class="flex flex-wrap items-center -m-4 mb-8 lg:mb-18">
                <div class="w-full lg:w-2/3 p-4">
                  <span class="block text-neutral-600 text-xl font-semibold mb-6 tracking-tight">Big news</span>
                  <a class="block text-neutral-800 text-3xl font-medium hover:underline mb-3 tracking-tight max-w-xs" href="#">Unlocking the Power of SEO: Your Guide to Higher Search Rankings</a>
                  <p class="text-neutral-600 text-lg font-medium mb-11 max-w-xs tracking-tight">Video marketing is taking the digital world by storm.</p>
                  <div class="flex flex-wrap gap-6">
                    <div class="flex items-center gap-2">
                      <div class="w-3 h-3 bg-green-100"></div>
                      <p class="text-neutral-600 font-medium tracking-tight">design</p>
                    </div>
                    <div class="flex items-center gap-2">
                      <div class="w-3 h-3 bg-orange-200"></div>
                      <p class="text-neutral-600 font-medium tracking-tight">vid marketing</p>
                    </div>
                  </div>
                </div>
                <div class="w-full lg:w-1/3 p-4">
                  <img class="mx-auto h-64 object-cover rounded-3xl" src="mirga-assets/images/blog/blog-picture3.png" alt="">
                </div>
              </div>
              <div class="flex items-center justify-between flex-wrap gap-4">
                <p class="text-neutral-600 text-xl font-semibold tracking-tight">Thu 12 Oct, 4 AM</p>
                <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Read more</a>
              </div>
            </div>
      </div>
      <div :class="{ 'hidden': !showContent }" class="hidden w-full md:w-1/2 p-3">
          <div class="bg-white rounded-4xl px-6 md:px-12 py-12 h-full">
            <div class="flex flex-wrap items-center -m-2 mb-8 lg:mb-18">
              <div class="w-full lg:w-2/3 p-4">
                <span class="block text-neutral-600 text-xl font-semibold mb-6 tracking-tight">Main room</span>
                <a class="block text-neutral-800 text-3xl font-medium hover:underline mb-3 tracking-tight max-w-xs" href="#">Social Media Advertising Secrets: Boost Your Brand's Presence</a>
                <p class="text-neutral-600 text-lg font-medium mb-11 max-w-xs tracking-tight">Email marketing remains a powerful tool for conversions.</p>
                <div class="flex flex-wrap gap-6">
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 bg-purple-50"></div>
                    <p class="text-neutral-600 font-medium tracking-tight">campaigns</p>
                  </div>
                  <div class="flex items-center gap-2">
                    <div class="w-3 h-3 bg-orange-200"></div>
                    <p class="text-neutral-600 font-medium tracking-tight">vid marketing</p>
                  </div>
                </div>
              </div>
              <div class="w-full lg:w-1/3 p-4">
                <img class="mx-auto h-64 object-cover rounded-3xl" src="mirga-assets/images/blog/blog-picture4.png" alt="">
              </div>
            </div>
            <div class="flex items-center justify-between flex-wrap gap-4">
              <p class="text-neutral-600 text-xl font-semibold tracking-tight">Thu 11 Oct, 8 AM</p>
              <a class="inline-flex justify-center items-center text-center h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-white hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Read more</a>
            </div>
          </div>
      </div>
    </div>
    <a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">More articles</a>
  </div>
</section>