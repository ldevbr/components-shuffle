<section class="py-16 bg-gray-50" x-data="{ pricing: 'annual' }">
  <div class="container px-4 mx-auto">
    <div class="flex flex-wrap justify-between items-center -mx-4 mb-12">
      <div class="w-full xl:w-1/2 px-4 mb-8 xl:mb-0">
        <span class="text-sm font-semibold uppercase">Pricing</span>
        <h2 class="max-w-xl font-heading text-3xl sm:text-4xl">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
      </div>
      <div class="w-full xl:w-auto px-4">
        <div class="flex flex-wrap items-center -mb-4">
          <label class="mb-4 mr-10" for="">
            <input type="radio" name="radio_06" value="annual" x-model="pricing">
            <span class="ml-3 mr-2 font-heading font-medium">Annual license</span>
            <div class="relative inline-flex items-center px-3 py-px rounded" :class="{ 'bg-green-50': pricing=='annual', 'bg-gray-100': pricing!='annual' }">
              <div class="absolute right-full top-1/2 w-1 h-1 transform translate-x-1/2 -translate-y-1/2 rotate-45" :class="{ 'bg-green-50': pricing=='annual', 'bg-gray-100': pricing!='annual' }"></div>
              <span class="text-sm font-medium">$99</span>
            </div>
          </label>
          <label class="mb-4" for="">
            <input type="radio" name="radio_06" value="monthly" x-model="pricing">
            <span class="ml-3 mr-2 font-heading">Monthly license</span>
            <div class="relative inline-flex items-center px-3 py-px rounded" :class="{ 'bg-green-50': pricing=='monthly', 'bg-gray-100': pricing!='monthly' }">
              <div class="absolute right-full top-1/2 w-1 h-1 transform translate-x-1/2 -translate-y-1/2 rotate-45" :class="{ 'bg-green-50': pricing=='monthly', 'bg-gray-100': pricing!='monthly' }"></div>
              <span class="text-sm font-medium">$24</span>
            </div>
          </label>
        </div>
      </div>
    </div>
    <div class="max-w-5xl mx-auto px-6 py-8 sm:px-8 bg-white rounded-md">
      <div class="flex flex-wrap items-start -mx-4">
        <div class="w-full md:w-1/2 px-4 mb-8 md:mb-0">
          <span class="text-sm font-semibold">STEP 2 - SIGN UP</span>
          <h3 class="font-heading text-3xl mt-2 mb-6">Finish your payment</h3>
          <form action="">
            <div class="mb-4">
              <label class="block mb-2 text-sm" for="">E-mail address</label>
              <input class="block w-full p-4 text-gray-500 placeholder-gray-200 bg-gray-50 rounded-sm outline-none" type="email" placeholder="Enter e-mail">
            </div>
            <div class="mb-6">
              <label class="block mb-2 text-sm" for="">Password</label>
              <input class="block w-full p-4 text-gray-500 placeholder-gray-200 bg-gray-50 rounded-sm outline-none" type="email" placeholder="Enter password">
            </div>
            <div class="flex mb-6">
              <input type="checkbox">
              <label class="ml-4 text-sm" for="">
                <span>By signing up, you agree to our</span>
                <a class="font-medium hover:underline" href="#">Terms,</a><a class="font-medium hover:underline" href="#">Data Policy,</a><a class="font-medium hover:underline" href="#">and Cookies Policy</a>
              </label>
            </div>
            <a class="block py-4 px-6 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Try it for free</a>
          </form>
        </div>
        <div class="w-full md:w-1/2 px-4">
          <img class="block w-full h-112 rounded object-cover" src="acros-assets/images/pricing/work.jpg" alt="">
        </div>
      </div>
    </div>
  </div>
</section>