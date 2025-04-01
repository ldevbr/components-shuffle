<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full py-8">
  <div class="container px-4 mx-auto">
    <div class="py-6 px-6 lg:px-16 bg-white rounded-xl border-2 border-gray-100 shadow-4xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="max-w-2xl">
            <h5 class="font-bold mb-1">Privacy Settings</h5>
            <p class="text-gray-500 mb-6">This site uses third-party website tracking technologies to provide and continually improve our services, and to display advertisements according to users’ interests.</p>
            <div class="xs:flex items-center"><a class="inline-block mr-4 text-sm text-gray-500 hover:text-gray-900 font-semibold" href="#">Privacy Policy</a><a class="inline-block text-sm text-gray-500 hover:text-gray-900 font-semibold" href="#">Imprint</a></div>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-4 text-right">
          <div class="xs:flex items-center justify-end">
            <a x-on:click.prevent="modal = false" class="flex xs:inline-flex mb-3 xs:mb-0 xs:mr-4 items-center justify-center h-12 px-5 text-center text-base text-gray-700 hover:text-yellowGreen-700 font-semibold border border-gray-200 hover:border-yellowGreen-600 shadow-sm hover:shadow-none rounded-lg transition duration-200" href="#">Deny</a>
            <a x-on:click.prevent="modal = false" class="group relative block xs:inline-block p-px text-base font-bold text-white bg-gradient-to-br from-cyanGreen-800 to-cyan-800 rounded-lg transition-all duration-300" href="#">
              <div class="relative flex items-center justify-center px-5 h-12 bg-gradient-to-br from-cyanGreen-800 to-cyan-800 group-hover:text-green-200 rounded-lg transition duration-300">
                <span>Accept All</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>