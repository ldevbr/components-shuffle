<section :class="{ 'hidden': !modal }" x-data="{ 
    search: '', 
    modal: true, 
    filtersFollowers(input){ 
      return input.toLowerCase().startsWith(this.search.toLowerCase())
    } 
  }" class="z-40 fixed top-0 left-0 flex items-center justify-center w-full h-full bg-black bg-opacity-30">
  <div class="relative p-4 max-w-3xl w-full">
    <div class="relative bg-blueGray-900 bg-opacity-30 overflow-hidden rounded-5xl">
      <div class="px-11 pt-10 pb-8">
        <div class="flex flex-wrap items-end -m-2 mb-5">
          <div class="w-auto p-2">
            <h3 class="text-3xl text-white font-medium tracking-3xl">Followers</h3>
          </div>
          <div class="w-auto p-2">
            <p class="text-gray-300 text-opacity-50 font-medium tracking-2xl">(13022 members)</p>
          </div>
        </div>
        <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
          <img class="absolute top-1/2 left-6 transform -translate-y-1/2" src="nightsable-assets/images/modals/search.svg" alt="">
          <input x-model="search" class="pl-14 pr-6 py-4 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="password" placeholder="Search contacts">
        </div>
      </div>
      <div class="flex flex-col overflow-y-auto" style="height: 448px;">
        <div x-show="filtersFollowers('Devon Lane')" class="w-full">
          <div class="py-4 px-10 border-b border-t border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar1.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Devon Lane</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="group inline-flex justify-center items-center w-28 h-10 px-5 py-2 border-2 border-white hover:border-green-400 hover:bg-green-500 focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <div class="inline-block mr-1">
                      <svg class="text-white group-hover:text-body" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 12H18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 18V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-white group-hover:text-body font-medium tracking-2xl">Follow</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-show="filtersFollowers('Courtney Henry')" class="w-full">
          <div class="py-4 px-10 border-b border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar2.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Courtney Henry</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="group inline-flex justify-center items-center w-28 h-10 px-5 py-2 border-2 border-white hover:border-green-400 hover:bg-green-500 focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <div class="inline-block mr-1">
                      <svg class="text-white group-hover:text-body" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 12H18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 18V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-white group-hover:text-body font-medium tracking-2xl">Follow</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-show="filtersFollowers('Ralph Edwards')" class="w-full">
          <div class="py-4 px-10 border-b border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar3.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Ralph Edwards</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="inline-flex justify-center items-center w-28 h-10 p-2 border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <span class="text-sm font-medium tracking-2xl">Following</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-show="filtersFollowers('Esther Howard')" class="w-full">
          <div class="py-4 px-10 border-b border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar4.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Esther Howard</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="group inline-flex justify-center items-center w-28 h-10 px-5 py-2 border-2 border-white hover:border-green-400 hover:bg-green-500 focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <div class="inline-block mr-1">
                      <svg class="text-white group-hover:text-body" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 12H18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 18V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-white group-hover:text-body font-medium tracking-2xl">Follow</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-show="filtersFollowers('Eleanor Pena')" class="w-full">
          <div class="py-4 px-10 border-b border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar5.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Eleanor Pena</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="group inline-flex justify-center items-center w-28 h-10 px-5 py-2 border-2 border-white hover:border-green-400 hover:bg-green-500 focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <div class="inline-block mr-1">
                      <svg class="text-white group-hover:text-body" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 12H18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 18V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-white group-hover:text-body font-medium tracking-2xl">Follow</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div x-show="filtersFollowers('Cameron Williamson')" class="w-full">
          <div class="py-4 px-10 border-b border-gray-900">
            <div class="flex flex-wrap justify-between -m-2">
              <div class="w-auto p-2">
                <div class="flex flex-wrap -m-3">
                  <div class="w-auto p-3">
                    <img src="nightsable-assets/images/modals/avatar2.png" alt="">
                  </div>
                  <div class="w-auto p-3">
                    <h3 class="text-white font-medium">Cameron Williamson</h3>
                    <p class="text-gray-300">Amet minim mollit non deserunt ullamco</p>
                  </div>
                </div>
              </div>
              <div class="w-auto p-2">
                <div class="max-w-max md:ml-auto">
                  <a class="group inline-flex justify-center items-center w-28 h-10 px-5 py-2 border-2 border-white hover:border-green-400 hover:bg-green-500 focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">
                    <div class="inline-block mr-1">
                      <svg class="text-white group-hover:text-body" width="25" height="24" viewBox="0 0 25 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.5 12H18.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        <path d="M12.5 18V6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                      </svg>
                    </div>
                    <span class="text-sm text-white group-hover:text-body font-medium tracking-2xl">Follow</span>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <a x-on:click.prevent="modal = false" class="absolute top-10 right-10" href="#">
      <img src="nightsable-assets/images/modals/close-icon.png">
    </a>
  </div>
</section>