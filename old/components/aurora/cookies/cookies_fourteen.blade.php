<div x-data="{ modal: true }" x-show="modal" class="fixed z-50 top-0 w-full py-8">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-radial-dark-green rounded-xl">
      <div class="flex flex-wrap items-center -mx-4">
        <div class="w-full lg:w-8/12 px-4 mb-8 lg:mb-0">
          <div class="max-w-2xl">
            <h5 class="font-bold text-white mb-1">Privacy Settings</h5>
            <p class="text-gray-200 mb-6">This site uses third-party website tracking technologies to provide and continually improve our services, and to display advertisements according to users’ interests.</p>
            <div class="xs:flex items-center"><a class="inline-block mr-4 text-sm text-white hover:text-gray-900 font-semibold" href="#">Privacy Policy</a><a class="inline-block text-sm text-white hover:text-gray-900 font-semibold" href="#">Imprint</a></div>
          </div>
        </div>
        <div class="w-full lg:w-4/12 px-4 text-right">
          <div class="xs:flex items-center justify-end">
            <a x-on:click.prevent="modal = false" class="flex xs:inline-flex mb-3 xs:mb-0 xs:mr-4 items-center justify-center h-12 px-5 text-center text-base text-white font-semibold border border-teal-200 border-opacity-10 hover:bg-white hover:bg-opacity-10 rounded-lg transition duration-200" href="#">Deny</a>
            <a x-on:click.prevent="modal = false" class="flex xs:inline-flex justify-center items-center h-12 px-5 text-center text-base text-white bg-white bg-opacity-20 hover:bg-opacity-30 border border-white border-opacity-20 font-semibold rounded-lg" href="#">
              <span>Accept All</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>