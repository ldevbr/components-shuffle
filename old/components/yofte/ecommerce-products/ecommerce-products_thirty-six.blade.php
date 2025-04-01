<section class="py-20 bg-gray-100" x-data="{ price: 50, size: 37, color: 1, grid: 3, showContent: false }">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-4 mb-20 items-center justify-between">
      <div class="w-full lg:w-auto px-4 mb-12 xl:mb-0">
        <h2 class="text-5xl font-bold font-heading">
          <span>Found 125 results for</span>
          <a class="relative text-blue-300 underline" href="#">Sports</a>
        </h2>
      </div>
      <div class="w-full lg:w-auto px-4 flex flex-wrap items-center">
        <div class="w-full sm:w-auto mb-4 sm:mb-0 mr-5">
          <select class="pl-8 py-4 bg-white text-lg border border-gray-200 focus:ring-blue-300 focus:border-blue-300 rounded-md" name="" id="">
            <option value="1">Sort by newest</option>
            <option value="2">Sort by price</option>
            <option value="3">Sort by most popular</option>
          </select>
        </div>
        <a x-on:click.prevent="grid = 3" class="inline-block mr-3 h-full bg-white hover:bg-white p-4 rounded-md border group" :class="{ 'bg-white': grid == 3, 'text-gray-200': grid !== 3 }" href="#">
            <svg class="text-blue-300 group-hover:text-blue-300" :class="{ 'text-blue-300': grid==3 }" width="20" height="24" viewBox="0 0 20 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" width="4" height="4" rx="2" fill="currentColor"></rect><rect y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect y="20" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" y="20" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" y="20" width="4" height="4" rx="2" fill="currentColor"></rect></svg>
        </a>
        <a x-on:click.prevent="grid = 4" class="inline-block h-full p-4 border hover:bg-white rounded-md group" :class="{ 'bg-white': grid == 4, 'text-gray-200': grid !== 4 }" href="#">
            <svg class="text-gray-200 group-hover:text-blue-300" :class="{ 'text-blue-300': grid==4 }" width="28" height="24" viewBox="0 0 28 24" fill="none" xmlns="http://www.w3.org/2000/svg"><rect width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="24" width="4" height="4" rx="2" fill="currentColor"></rect><rect y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="24" y="10" width="4" height="4" rx="2" fill="currentColor"></rect><rect y="20" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="8" y="20" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="16" y="20" width="4" height="4" rx="2" fill="currentColor"></rect><rect x="24" y="20" width="4" height="4" rx="2" fill="currentColor"></rect></svg>
        </a>
      </div>
    </div>
    <div class="flex flex-wrap -mx-3 mb-24">
      <div class="w-full lg:hidden px-3">
        <div class="flex flex-wrap -mx-2">
          <div class="w-1/2 md:w-1/3 px-2 mb-4">
            <div class="py-6 px-2 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Category</a>
              <ul class="hidden text-left mt-6">
                <li class="mb-4"><a href="#">New in</a></li>
                <li class="mb-4"><a href="#">Activewear</a></li>
                <li class="mb-4"><a href="#">Hoodies &amp; Sweatshirts</a></li>
                <li class="mb-4"><a href="#">Jackets</a></li>
                <li class="mb-4"><a href="#">Multipacks</a></li>
                <li class="mb-4"><a href="#">Bags</a></li>
                <li class="mb-4"><a href="#">Sports</a></li>
                <li class="mb-4"><a href="#">Gifts</a></li>
                <li><a href="#">Notes</a></li>
              </ul>
            </div>
          </div>
          <div class="w-1/2 md:w-1/3 px-2 mb-4" x-data="{ showCategory: false }">
            <div x-on:click.prevent="showCategory = !showCategory" class="py-6 px-2 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Colors</a>
              <div :class="{'hidden': !showCategory}" class="hidden mt-6 flex flex-wrap">
                <button x-on:click="color = 1" class="mr-4 mb-2 rounded-full border border-blue-300 p-1" :class="{ 'border-blue-300': color==1, 'border-transparent hover:border-gray-300': color!=1 }">
                  <div class="rounded-full bg-blue-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 2" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==2, 'border-transparent hover:border-gray-300': color!=2 }">
                  <div class="rounded-full bg-orange-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 3" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==3, 'border-transparent hover:border-gray-300': color!=3 }">
                  <div class="rounded-full bg-gray-900 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 4" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==4, 'border-transparent hover:border-gray-300': color!=4 }">
                  <div class="rounded-full bg-red-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 5" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==5, 'border-transparent hover:border-gray-300': color!=5 }">
                  <div class="rounded-full bg-green-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 6" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==6, 'border-transparent hover:border-gray-300': color!=6 }">
                  <div class="rounded-full bg-pink-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 7" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==7, 'border-transparent hover:border-gray-300': color!=7 }">
                  <div class="rounded-full bg-yellow-300 w-5 h-5"></div>
                </button>
                <button x-on:click="color = 8" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==8, 'border-transparent hover:border-gray-300': color!=8 }">
                  <div class="rounded-full bg-gray-100 w-5 h-5"></div>
                </button>
              </div>
            </div>
          </div>
          <div class="w-1/2 md:w-1/3 px-2 mb-4" x-data="{ showCategory: false }">
            <div x-on:click.prevent="showCategory = !showCategory" class="py-6 px-4 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Price</a>
              <div :class="{'hidden': !showCategory}" class="hidden mt-6">
                <input x-model="price" class="w-full mb-4 outline-none appearance-none bg-gray-100 h-1 rounded cursor-pointer" type="range" min="1" max="100" value="50">
                <div class="flex justify-between">
                  <span x-text="price + '$'" class="inline-block text-lg font-bold font-heading text-blue-300">$0</span>
                  <span class="inline-block text-lg font-bold font-heading text-blue-300">$289</span>
                </div>
              </div>
            </div>
          </div>
          <div class="w-1/2 md:w-1/3 px-2 mb-4" x-data="{ showCategory: false }">
            <div x-on:click.prevent="showCategory = !showCategory" class="py-6 px-4 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Size</a>
              <div :class="{'hidden': !showCategory}" class="hidden mt-6 flex flex-wrap -mx-2 -mb-2">
                  <button x-ref="size10" x-on:click="size = $refs.size10.textContent" class="relative mb-2 mr-1 w-16 border rounded-md" :class="{ 'hover:border-gray-400': size != $refs.size10.textContent }">
                      36
                      <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size10.textContent }"></span>
                  </button>
                  <button x-ref="size11" x-on:click="size = $refs.size11.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size11.textContent }">
                      37
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size11.textContent }"></span>
                  </button>
                  <button x-ref="size12" x-on:click="size = $refs.size12.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size12.textContent }">
                      38
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size12.textContent }"></span>
                  </button>
                  <button x-ref="size13" x-on:click="size = $refs.size13.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size13.textContent }">
                      39
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size13.textContent }"></span>
                  </button>
                  <button x-ref="size14" x-on:click="size = $refs.size14.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size14.textContent }">
                      40
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size14.textContent }"></span>
                  </button>
                  <button x-ref="size15" x-on:click="size = $refs.size15.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size15.textContent }">
                      41
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size15.textContent }"></span>
                  </button>
                  <button x-ref="size16" x-on:click="size = $refs.size16.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size16.textContent }">
                      42
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size16.textContent }"></span>
                  </button>
                  <button x-ref="size17" x-on:click="size = $refs.size17.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size17.textContent }">
                      43
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size17.textContent }"></span>
                  </button>
                  <button x-ref="size18" x-on:click="size = $refs.size18.textContent" class="relative mb-2 mr-1 w-16 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size18.textContent }">
                      44
                      <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size18.textContent }"></span>
                  </button>
              </div>
              <div class="hidden mt-4 text-right">
                <a class="inline-flex underline text-blue-300 hover:text-blue-400" href="#">
                  <span class="mr-2">Show all</span>
                  <svg width="14" height="27" viewBox="0 0 14 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M6.83901 26.2775L0.151884 19.5904L0.987775 18.7545L6.66766 24.4343L6.66347 0.782814L7.84208 0.782814L7.84626 24.4343L13.1082 19.1724L13.9441 20.0083L7.6749 26.2775C7.44407 26.5083 7.06985 26.5083 6.83901 26.2775Z" fill="#3C60D9"></path>
                  </svg>
                </a>
              </div>
            </div>
          </div>
          <div class="w-1/2 md:w-1/3 px-2 mb-4" x-data="{ showCategory: false }">
            <div x-on:click.prevent="showCategory = !showCategory" class="py-6 px-4 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Location</a>
              <div :class="{'hidden': !showCategory}" class="hidden mt-6">
                <label class="flex mb-3 items-center text-lg">
                  <input type="checkbox">
                  <span class="ml-2">Standard</span>
                </label>
                <label class="flex items-center text-lg">
                  <input type="checkbox">
                  <span class="ml-2">Next day (yes!)</span>
                </label>
              </div>
            </div>
          </div>
          <div class="w-1/2 md:w-1/3 px-2 mb-4" x-data="{ showCategory: false }">
            <div x-on:click.prevent="showCategory = !showCategory" class="py-6 px-4 text-center bg-gray-50">
              <a class="font-bold font-heading" href="#">Location</a>
              <input :class="{'hidden': !showCategory}" class="hidden mt-6 w-full px-8 py-4 bg-white border rounded-md" type="serach" placeholder="City">
            </div>
          </div>
        </div>
      </div>
      <div class="w-full lg:w-3/4 px-3">
        <div class="flex flex-wrap -mx-3">
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/waterbottle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">BRILE water filter</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$29.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/cycle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Bicycle S20</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$14.30</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$15.90</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-blue-300 rounded-full text-blue-300 bg-white">NEW</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/skateboard.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Kiteboard WH-004</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$19.90</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-10%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/backpack.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Backpack Travel</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$21.99</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$24.00</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/cycle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Bicycle S20</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$14.30</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$15.90</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/waterbottle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">BRILE water filter</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$29.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/cycle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Bicycle S20</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$14.30</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$15.90</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-blue-300 rounded-full text-blue-300 bg-white">NEW</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/skateboard.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Kiteboard WH-004</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$19.90</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-10%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/backpack.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Backpack Travel</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$21.99</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$24.00</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/cycle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Bicycle S20</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$14.30</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$15.90</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/waterbottle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">BRILE water filter</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$29.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1 text-xs font-bold font-heading border-2 border-red-500 rounded-full text-red-500 bg-white">-15%</span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/cycle.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Bicycle S20</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$14.30</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$15.90</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8 hidden" :class="{'lg:w-1/4': grid == 4}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8 hidden" :class="{'lg:w-1/4': grid == 4, 'hidden': !showContent}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8 hidden" :class="{'lg:w-1/4': grid == 4, 'hidden': !showContent}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
          <div class="w-full sm:w-1/2 md:w-1/3 px-3 mb-8" :class="{'lg:w-1/4': grid == 4, 'hidden': !showContent}">
            <div class="p-6 bg-gray-50 h-full">
              <span class="px-2 py-1"></span>
              <a class="block px-6 mt-6 mb-2" href="#">
                <img class="mb-5 mx-auto h-56 w-full object-contain" src="yofte-assets/images/basketball.png" alt="">
                <h3 class="mb-2 text-xl font-bold font-heading">Nike basketball ball</h3>
                <p class="text-lg font-bold font-heading text-blue-500">
                  <span>$34.89</span>
                  <span class="text-xs text-gray-500 font-semibold font-heading line-through">$33.69</span>
                </p>
              </a>
              <a class="ml-auto mr-2 flex items-center justify-center w-12 h-12 border rounded-lg hover:border-gray-500" href="#">
                <svg width="12" height="12" viewBox="0 0 12 12" fill="none" xmlns="http://www.w3.org/2000/svg"><rect x="5" width="2" height="12" fill="#161616"></rect><rect x="12" y="5" width="2" height="12" transform="rotate(90 12 5)" fill="#161616"></rect></svg>
              </a>
            </div>
          </div>
        </div>
      </div>
      <div class="hidden lg:block w-1/4 pr-8 pl-8">
        <div class="mb-6 py-10 border-b border-gray-900">
          <h3 class="mb-8 text-2xl font-bold font-heading">Category</h3>
          <ul>
            <li class="mb-4"><a class="text-lg" href="#">New in</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Activewear</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Hoodies &amp; Sweatshirts</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Jackets</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Multipacks</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Bags</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Sports</a></li>
            <li class="mb-4"><a class="text-lg" href="#">Gifts</a></li>
            <li><a class="text-lg" href="#">Notes</a></li>
          </ul>
        </div>
        <div class="mb-6 py-10 border-b border-gray-900">
          <h3 class="mb-8 text-2xl font-bold font-heading">Colors</h3>
          <div class="flex flex-wrap">
            <button x-on:click="color = 1" class="mr-4 mb-2 rounded-full border border-blue-300 p-1" :class="{ 'border-blue-300': color==1, 'border-transparent hover:border-gray-300': color!=1 }">
              <div class="rounded-full bg-blue-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 2" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==2, 'border-transparent hover:border-gray-300': color!=2 }">
              <div class="rounded-full bg-orange-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 3" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==3, 'border-transparent hover:border-gray-300': color!=3 }">
              <div class="rounded-full bg-gray-900 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 4" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==4, 'border-transparent hover:border-gray-300': color!=4 }">
              <div class="rounded-full bg-red-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 5" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==5, 'border-transparent hover:border-gray-300': color!=5 }">
              <div class="rounded-full bg-green-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 6" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==6, 'border-transparent hover:border-gray-300': color!=6 }">
              <div class="rounded-full bg-pink-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 7" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==7, 'border-transparent hover:border-gray-300': color!=7 }">
              <div class="rounded-full bg-yellow-300 w-5 h-5"></div>
            </button>
            <button x-on:click="color = 8" class="mr-4 mb-2 rounded-full border border-transparent hover:border-gray-300 p-1" :class="{ 'border-blue-300': color==8, 'border-transparent hover:border-gray-300': color!=8 }">
              <div class="rounded-full bg-gray-100 w-5 h-5"></div>
            </button>
          </div>
        </div>
        <div class="mb-6 py-10 border-b border-gray-900">
          <h3 class="mb-8 text-2xl font-bold font-heading">Price</h3>
          <div>
            <input x-model="price" class="w-full mb-4 outline-none appearance-none bg-gray-200 h-1 rounded cursor-pointer" type="range" min="1" max="289">
            <div class="flex justify-between">
              <span x-text="price + '$'" class="inline-block text-lg font-bold font-heading text-blue-300">$0</span>
              <span class="inline-block text-lg font-bold font-heading text-blue-300">$289</span>
            </div>
          </div>
        </div>
        <div class="mb-6 py-10 border-b border-gray-900">
          <h3 class="mb-8 text-2xl font-bold font-heading">Size</h3>
          <div class="flex flex-wrap -mx-2 -mb-2">
            <button x-ref="size1" x-on:click="size = $refs.size1.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size1.textContent }">
                36
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size1.textContent }"></span>
            </button>
            <button x-ref="size2" x-on:click="size = $refs.size2.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size2.textContent }">
                37
                <span class="absolute bottom-0 left-0 w-full py-px" :class="{ 'bg-blue-300': size == $refs.size2.textContent }"></span>
            </button>
            <button x-ref="size3" x-on:click="size = $refs.size3.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size3.textContent }">
                38
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size3.textContent }"></span>
            </button>
            <button x-ref="size4" x-on:click="size = $refs.size4.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size4.textContent }">
                39
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size4.textContent }"></span>
            </button>
            <button x-ref="size5" x-on:click="size = $refs.size5.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size5.textContent }">
                40
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size5.textContent }"></span>
            </button>
            <button x-ref="size6" x-on:click="size = $refs.size6.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size6.textContent }">
                41
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size6.textContent }"></span>
            </button>
            <button x-ref="size7" x-on:click="size = $refs.size7.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size7.textContent }">
                42
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size7.textContent }"></span>
            </button>
            <button x-ref="size8" x-on:click="size = $refs.size8.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size8.textContent }">
                43
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size8.textContent }"></span>
            </button>
            <button x-ref="size9" x-on:click="size = $refs.size9.textContent" class="relative mb-2 mr-1 w-16 py-1 border rounded-md hover:border-gray-400" :class="{ 'hover:border-gray-400': size != $refs.size9.textContent }">
                44
                <span class="absolute bottom-0 left-0 w-full py-px bg-blue-300" :class="{ 'bg-blue-300': size == $refs.size9.textContent }"></span>
            </button>
          </div>
          <div class="mt-4 text-right">
            <a class="inline-flex underline text-blue-300 hover:text-blue-400" href="#">
              <span class="mr-2">Show all</span>
              <svg width="14" height="27" viewBox="0 0 14 27" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M6.83901 26.2775L0.151884 19.5904L0.987775 18.7545L6.66766 24.4343L6.66347 0.782814L7.84208 0.782814L7.84626 24.4343L13.1082 19.1724L13.9441 20.0083L7.6749 26.2775C7.44407 26.5083 7.06985 26.5083 6.83901 26.2775Z" fill="#3C60D9"></path>
              </svg>
            </a>
          </div>
        </div>
        <div class="mb-6 py-10 border-b border-gray-900">
          <h3 class="mb-6 text-2xl font-bold font-heading">Location</h3>
          <label class="flex mb-3 items-center text-lg">
            <input type="checkbox">
            <span class="ml-2">Standard</span>
          </label>
          <label class="flex items-center text-lg">
            <input type="checkbox">
            <span class="ml-2">Next day (yes!)</span>
          </label>
        </div>
        <div class="mb-6 py-10">
          <h3 class="mb-6 text-2xl font-bold font-heading">Location</h3>
          <input class="w-full px-8 py-4 bg-white border rounded-md" type="serach" placeholder="City">
        </div>
      </div>
    </div>
    <div :class="{'hidden': showContent}" class="text-center">
      <a x-on:click.prevent="showContent = true" class="inline-block bg-orange-300 hover:bg-orange-400 text-white font-bold font-heading py-6 px-8 rounded-md uppercase" href="#">Show More</a>
    </div>
  </div>
</section>