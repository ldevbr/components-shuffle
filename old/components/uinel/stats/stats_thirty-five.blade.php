<section class="py-8 bg-blueGray-50" x-data="{ tab: ''}" x-init="tab = $refs.nav1.textContent">
  <div class="container px-4 mx-auto">
    <div class="relative px-10 py-12 xl:py-16 xl:px-20 mb-8 sm:mb-14 bg-indigo-600 overflow-hidden rounded-3xl">
      <img class="absolute right-0 sm:right-12 md:right-24 top-1/2 transform -translate-y-1/2 scale-150 md:scale-100" src="uinel-assets/images/dashboard-content/header.png" alt="">
      <div class="relative z-10">
        <h2 class="mb-5 text-5xl md:text-7xl text-white font-heading font-semibold">Are u looging for answers?</h2>
        <p class="text-white max-w-xs font-medium">We have prepared the most frequently asked questions for you.</p>
      </div>
    </div>
    <div class="flex flex-wrap -mx-4">
      <div class="w-full sm:w-1/2 lg:w-1/3 px-4 mb-8 sm:mb-0">
        <div class="p-10 bg-white rounded-2xl">
          <a x-on:click.prevent="tab = $refs.nav1.textContent" class="flex items-center py-3 px-9 leading-7 font-heading font-medium text-white bg-indigo-600 rounded-4xl" href="#">
            <img class="mr-8" src="uinel-assets/elements/dashboard-content/dashboard.svg" alt="">
            <span x-ref="nav1">Dashboard</span>
          </a>
          <a x-on:click.prevent="tab = $refs.nav2.textContent" class="flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-purple-50" href="#">
            <img class="mr-8" src="uinel-assets/elements/dashboard-content/users.svg" alt="">
            <span x-ref="nav2">Users</span>
          </a>
          <a x-on:click.prevent="tab = $refs.nav3.textContent" class="flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-purple-50" href="#">
            <img class="mr-8" src="uinel-assets/elements/dashboard-content/chat.svg" alt="">
            <span x-ref="nav3">Chat</span>
          </a>
          <a x-on:click.prevent="tab = $refs.nav4.textContent" class="flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-purple-50" href="#">
            <img class="mr-8" src="uinel-assets/elements/dashboard-content/messages.svg" alt="">
            <span x-ref="nav4">Messages</span>
          </a>
          <a x-on:click.prevent="tab = $refs.nav5.textContent" class="flex items-center py-3 px-9 leading-7 font-heading font-medium rounded-4xl hover:bg-purple-50" href="#">
            <img class="mr-8" src="uinel-assets/elements/dashboard-content/catalog.svg" alt="">
            <span x-ref="nav5">Catalog</span>
          </a>
        </div>
      </div>
      <div class="w-full sm:w-1/2 lg:w-2/3 px-4">
        <div class="mb-6">
          <div class="flex flex-wrap items-start p-10 xl:px-20 xl:py-12 bg-white rounded-2xl">
            <div class="w-full sm:w-auto mb-2 sm:mb-0">
              <img class="sm:relative sm:top-2 mr-8" src="uinel-assets/elements/dashboard-content/dashboard-indigo.svg" alt="">
            </div>
            <div class="w-full sm:flex-1">
              <div>
                <h3 class="mb-2 text-3xl font-heading font-medium" x-text="tab">Dashboard</h3>
                <p class="text-darkBlueGray-400">Aon mi aliquam, finibus hart bibendum molestie suscipit.</p>
              </div>
            </div>
          </div>
        </div>
        <button class="relative block mb-6 p-10 xl:px-20 xl:py-7 bg-white w-full rounded-2xl border border-transparent hover:border-darkBlueGray-50 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div x-show="accordion" class="absolute top-0 w-5/12 bg-indigo-500" style="height:3px;"></div>
            <div class="flex flex-wrap items-center">
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left">How should i develop my workflow over time?</h2>
            </div>
            <div class="w-auto">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-darkBlueGray-400 text-left mt-4 max-w-md">The nulla commodo, commodo Aon mi aliquam, finibus hart bibendum molestie suscipit eros a, tristique lectus.</p>
          </div>
        </button>
        <div class="mb-6">
            <button class="relative block p-10 xl:px-20 xl:py-7 bg-white w-full rounded-2xl border border-transparent hover:border-darkBlueGray-50 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
                <div x-show="accordion" class="absolute top-0 w-5/12 bg-indigo-500" style="height:3px;"></div>
                <div class="flex flex-wrap items-center">
                <div class="flex-1">
                  <h2 class="text-xl font-heading font-medium text-left">Can i pay by credit card?</h2>
                </div>
                <div class="w-auto">
                    <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                        <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                          <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                        </svg>
                    </span>
                </div>
              </div>
              <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="text-darkBlueGray-400 text-left mt-4 max-w-md">The nulla commodo, commodo Aon mi aliquam, finibus hart bibendum molestie suscipit eros a, tristique lectus.</p>
              </div>
            </button>
        </div>
        <button class="relative block mb-6 p-10 xl:px-20 xl:py-7 bg-white w-full rounded-2xl border border-transparent hover:border-darkBlueGray-50 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div x-show="accordion" class="absolute top-0 w-5/12 bg-indigo-500" style="height:3px;"></div>
            <div class="flex flex-wrap items-center">
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left">Helpdesk</h2>
            </div>
            <div class="w-auto">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-darkBlueGray-400 text-left mt-4 max-w-md">The nulla commodo, commodo Aon mi aliquam, finibus hart bibendum molestie suscipit eros a, tristique lectus.</p>
          </div>
        </button>
        <button class="relative block p-10 xl:px-20 xl:py-7 bg-white w-full rounded-2xl border border-transparent hover:border-darkBlueGray-50 cursor-pointer" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <div x-show="accordion" class="absolute top-0 w-5/12 bg-indigo-500" style="height:3px;"></div>
            <div class="flex flex-wrap items-center">
            <div class="flex-1">
              <h2 class="text-xl font-heading font-medium text-left">New users - Introduction</h2>
            </div>
            <div class="w-auto">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg width="12" height="8" viewBox="0 0 12 8" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M10.4594 0.289848C10.8128 -0.096616 11.3841 -0.096616 11.7349 0.289848C12.0871 0.676312 12.0897 1.30071 11.7349 1.68718L6.63794 7.21015C6.28579 7.59662 5.71584 7.59662 5.36108 7.21015L0.264109 1.68718C-0.0880363 1.30215 -0.0880363 0.676312 0.264109 0.289848C0.617558 -0.096616 1.18882 -0.096616 1.53966 0.289848L6.00147 4.81927L10.4594 0.289848Z" fill="black"></path>
                    </svg>
                </span>
            </div>
          </div>
          <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="text-darkBlueGray-400 text-left mt-4 max-w-md">The nulla commodo, commodo Aon mi aliquam, finibus hart bibendum molestie suscipit eros a, tristique lectus.</p>
          </div>
        </button>
      </div>
    </div>
  </div>
</section>