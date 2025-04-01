<section x-data="{ category: '', showContent: false }" x-init="category = $refs.category1.textContent">
  <div class="py-24 bg-orange-50 border-b-3 border-indigo-900">
    <div class="container px-4 mx-auto">
      <div class="max-w-4xl">
        <span class="text-lg font-extrabold text-indigo-500">Section label</span>
        <h1 class="text-3xl md:text-4xl font-extrabold font-heading mt-2 mb-4">Our mission is to make knowledge and news accessible for everyone.</h1>
        <p class="max-w-3xl text-xl font-extrabold leading-8">With our integrated CRM, project management, collaboration and invoicing capabilities, you can manage your business in one secure platform.</p>
      </div>
    </div>
  </div>
  <div class="pt-12 pb-24 bg-orange-200 relative">
    <img class="absolute top-0 left-0 w-full mt-4 md:mt-12" src="nigodo-assets/background-elements/pattern-dots-2-orange-left.svg" alt="">
    <img class="absolute bottom-0 right-0 mb-10 w-3/4" src="nigodo-assets/background-elements/pattern-smash-rotate-orange-right.svg" alt="">
    <div class="container px-4 mx-auto relative">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-16 lg:mb-0">
          <div class="inline-flex max-w-md bg-white p-4 mb-12 items-center border-2 border-indigo-900 rounded shadow">
            <a class="text-indigo-900 hover:text-indigo-800" href="#">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M21.71 20.29L18 16.61C19.4401 14.8144 20.1375 12.5353 19.9488 10.2413C19.7601 7.94731 18.6997 5.81279 16.9855 4.27665C15.2714 2.74051 13.0338 1.91951 10.7329 1.98247C8.43203 2.04543 6.24272 2.98757 4.61514 4.61515C2.98756 6.24273 2.04543 8.43204 1.98247 10.7329C1.91951 13.0338 2.7405 15.2714 4.27664 16.9855C5.81278 18.6997 7.9473 19.7601 10.2413 19.9488C12.5353 20.1375 14.8144 19.4401 16.61 18L20.29 21.68C20.383 21.7737 20.4936 21.8481 20.6154 21.8989C20.7373 21.9497 20.868 21.9758 21 21.9758C21.132 21.9758 21.2627 21.9497 21.3846 21.8989C21.5064 21.8481 21.617 21.7737 21.71 21.68C21.8902 21.4935 21.991 21.2443 21.991 20.985C21.991 20.7257 21.8902 20.4765 21.71 20.29ZM11 18C9.61553 18 8.26215 17.5895 7.111 16.8203C5.95986 16.0511 5.06265 14.9579 4.53284 13.6788C4.00303 12.3997 3.8644 10.9922 4.1345 9.63437C4.4046 8.2765 5.07128 7.02922 6.05025 6.05026C7.02922 5.07129 8.2765 4.4046 9.63436 4.13451C10.9922 3.86441 12.3997 4.00303 13.6788 4.53285C14.9579 5.06266 16.0511 5.95987 16.8203 7.11101C17.5895 8.26216 18 9.61553 18 11C18 12.8565 17.2625 14.637 15.9497 15.9498C14.637 17.2625 12.8565 18 11 18Z" fill="#171952"></path>
              </svg>
            </a>
            <input class="bg-transparent px-3 text-lg font-extrabold text-indigo-900 placeholder-indigo-900 outline-none" type="search" placeholder="Search">
          </div>
          <ul>
            <li class="mb-8"><a x-ref="category1" x-on:click.prevent="category = $refs.category1.textContent" class="inline-block text-xl font-extrabold" :class="{ 'text-orange-400 hover:text-orange-500': category!= $refs.category1.textContent }" href="#">All Categories</a></li>
            <li class="mb-8"><a x-ref="category2" x-on:click.prevent="category = $refs.category2.textContent" class="inline-block text-xl text-orange-400 hover:text-orange-500 font-extrabold" :class="{ 'text-orange-400 hover:text-orange-500': category!= $refs.category2.textContent }" href="#">Technology</a></li>
            <li class="mb-8"><a x-ref="category3" x-on:click.prevent="category = $refs.category3.textContent" class="inline-block text-xl text-orange-400 hover:text-orange-500 font-extrabold" :class="{ 'text-orange-400 hover:text-orange-500': category!= $refs.category3.textContent }" href="#">Development</a></li>
            <li class="mb-8"><a x-ref="category4" x-on:click.prevent="category = $refs.category4.textContent" class="inline-block text-xl text-orange-400 hover:text-orange-500 font-extrabold" :class="{ 'text-orange-400 hover:text-orange-500': category!= $refs.category4.textContent }" href="#">Marketing</a></li>
            <li><a x-ref="category5" x-on:click.prevent="category = $refs.category5.textContent" class="inline-block text-xl text-orange-400 hover:text-orange-500 font-extrabold" :class="{ 'text-orange-400 hover:text-orange-500': category!= $refs.category5.textContent }" href="#">Startup</a></li>
          </ul>
        </div>
        <div class="w-full lg:w-2/3 px-4">
          <div class="flex flex-wrap -mx-4 -mb-8">
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/office2.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/office1.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/office3.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/laptops.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/laptops2.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 mb-8">
              <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/office2.jpeg" alt="">
                <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                  <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                  <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                  <div class="flex items-center">
                    <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                    <div class="ml-3">
                      <h5 class="text-xl font-bold leading-7">John Doe</h5>
                      <span class="text-xl font-bold leading-7">12 October 2021</span>
                    </div>
                  </div>
                </div>
              </a>
            </div>
            <div class="w-full sm:w-1/2 px-4 hidden" :class="{ 'hidden': !showContent }">
                <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                  <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/laptops2.jpeg" alt="">
                  <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                    <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                    <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                    <div class="flex items-center">
                      <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                      <div class="ml-3">
                        <h5 class="text-xl font-bold leading-7">John Doe</h5>
                        <span class="text-xl font-bold leading-7">12 October 2021</span>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
              <div class="w-full sm:w-1/2 px-4 hidden" :class="{ 'hidden': !showContent }">
                <a class="block bg-white border-3 border-indigo-900 shadow-md rounded-2xl overflow-hidden" href="#">
                  <img class="h-72 w-full block object-cover" src="nigodo-assets/blog/office2.jpeg" alt="">
                  <div class="px-6 py-8 md:p-10 border-t-3 border-indigo-900">
                    <h2 class="text-2xl font-extrabold mb-6">A small business is only as good as its tools and it is totally true.</h2>
                    <p class="text-xl font-bold mb-6">We've all experienced the chaos of multiple spreadsheets, tracking and insight tools, and scrambling for the right data at the right time.</p>
                    <div class="flex items-center">
                      <img class="block w-16 h-16" src="nigodo-assets/blog/avatar-author.png" alt="">
                      <div class="ml-3">
                        <h5 class="text-xl font-bold leading-7">John Doe</h5>
                        <span class="text-xl font-bold leading-7">12 October 2021</span>
                      </div>
                    </div>
                  </div>
                </a>
              </div>
          </div>
          <div class="mt-20 text-center"><a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block py-4 px-12 text-center leading-6 text-lg text-white font-extrabold bg-indigo-800 hover:bg-indigo-900 border-3 border-indigo-900 shadow rounded transition duration-200" href="#">Show more</a></div>
        </div>
      </div>
    </div>
  </div>
</section>