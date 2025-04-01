<section x-data="{ toggle: true }" class="relative py-20 overflow-hidden">
  <img class="absolute top-0 right-0 -mr-32 md:-mr-0" src="saturn-assets/images/pricing/circle-star.png" alt="">
  <div class="relative container px-4 mx-auto">
    <div class="max-w-2xl lg:max-w-5xl mx-auto mb-18 text-center">
      <h1 class="font-heading text-4xl sm:text-6xl lg:text-7xl font-bold text-gray-900 mb-10">
        <span>Choose a plan for a more</span>
        <span class="font-serif italic">advanced</span>
        <span>business</span>
      </h1>
      <div class="flex flex-col sm:flex-row mb-10 items-center justify-center">
        <div class="flex mb-3 sm:mb-0 sm:mr-12 items-center">
          <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.6996 0.613392C18.5757 0.488421 18.4282 0.389228 18.2657 0.321536C18.1032 0.253845 17.929 0.218994 17.7529 0.218994C17.5769 0.218994 17.4027 0.253845 17.2402 0.321536C17.0777 0.389228 16.9302 0.488421 16.8063 0.613392L6.87294 10.5601L2.69961 6.37339C2.57092 6.24907 2.41899 6.15132 2.25252 6.08572C2.08605 6.02011 1.90828 5.98794 1.72937 5.99103C1.55047 5.99413 1.37392 6.03243 1.20982 6.10376C1.04571 6.17508 0.897262 6.27803 0.772944 6.40673C0.648626 6.53542 0.550874 6.68734 0.485269 6.85382C0.419663 7.02029 0.387489 7.19805 0.390585 7.37696C0.39368 7.55587 0.431984 7.73242 0.503308 7.89652C0.574633 8.06062 0.677582 8.20907 0.806277 8.33339L5.92628 13.4534C6.05023 13.5784 6.1977 13.6776 6.36018 13.7452C6.52265 13.8129 6.69693 13.8478 6.87294 13.8478C7.04896 13.8478 7.22323 13.8129 7.38571 13.7452C7.54819 13.6776 7.69566 13.5784 7.81961 13.4534L18.6996 2.57339C18.8349 2.44854 18.943 2.297 19.0168 2.12833C19.0907 1.95967 19.1289 1.77753 19.1289 1.59339C19.1289 1.40926 19.0907 1.22712 19.0168 1.05845C18.943 0.889784 18.8349 0.738248 18.6996 0.613392V0.613392Z" fill="#0BB678"></path>
          </svg>
          <span class="ml-2 text-lg font-semibold">Cancel Anytime</span>
        </div>
        <div class="flex items-center">
          <svg width="20" height="14" viewBox="0 0 20 14" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18.6996 0.613392C18.5757 0.488421 18.4282 0.389228 18.2657 0.321536C18.1032 0.253845 17.929 0.218994 17.7529 0.218994C17.5769 0.218994 17.4027 0.253845 17.2402 0.321536C17.0777 0.389228 16.9302 0.488421 16.8063 0.613392L6.87294 10.5601L2.69961 6.37339C2.57092 6.24907 2.41899 6.15132 2.25252 6.08572C2.08605 6.02011 1.90828 5.98794 1.72937 5.99103C1.55047 5.99413 1.37392 6.03243 1.20982 6.10376C1.04571 6.17508 0.897262 6.27803 0.772944 6.40673C0.648626 6.53542 0.550874 6.68734 0.485269 6.85382C0.419663 7.02029 0.387489 7.19805 0.390585 7.37696C0.39368 7.55587 0.431984 7.73242 0.503308 7.89652C0.574633 8.06062 0.677582 8.20907 0.806277 8.33339L5.92628 13.4534C6.05023 13.5784 6.1977 13.6776 6.36018 13.7452C6.52265 13.8129 6.69693 13.8478 6.87294 13.8478C7.04896 13.8478 7.22323 13.8129 7.38571 13.7452C7.54819 13.6776 7.69566 13.5784 7.81961 13.4534L18.6996 2.57339C18.8349 2.44854 18.943 2.297 19.0168 2.12833C19.0907 1.95967 19.1289 1.77753 19.1289 1.59339C19.1289 1.40926 19.0907 1.22712 19.0168 1.05845C18.943 0.889784 18.8349 0.738248 18.6996 0.613392V0.613392Z" fill="#0BB678"></path>
          </svg>
          <span class="ml-2 text-lg font-semibold">Free 14-day trial</span>
        </div>
      </div>
      <div class="flex items-center justify-center">
        <span class="text-sm sm:text-xl text-gray-900">Billed Monthly</span>
        <div x-on:click="toggle = !toggle" class="relative inline-flex mx-3 p-1 w-12 h-7 items-center justify-end bg-gray-100 rounded-full">
          <span :class="{'left-1/2': toggle}" class="absolute left-1 w-5 h-5 bg-orange-900 rounded-full transition-all duration-500"></span>
        </div>
        <span class="text-sm sm:text-xl text-gray-900">Billed Yearly</span>
      </div>
    </div>
    <div class="max-w-7xl mx-auto">
      <div class="flex flex-wrap -mx-4">
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-white border border-gray-100 rounded-3xl">
            <div class="text-center mb-6">
              <h5 class="text-2xl font-semibold text-gray-900 mb-3">Economy</h5>
              <span x-show="!toggle" class="block text-5xl font-bold text-gray-900 mb-3">$10</span>
              <span x-show="toggle" class="visibility-item block text-5xl font-bold text-gray-900 mb-3">$20</span>
              <span x-show="!toggle" class="block text-gray-500 font-medium mb-6">per user, per month</span>
              <span x-show="toggle" class="visibility-item block text-gray-500 font-medium mb-6">per user, per year</span>
              <a class="inline-block w-full py-4 px-6 text-center text-orange-900 border border-gray-200 hover:border-orange-900 font-semibold rounded-full transition duration-200" href="#">Start 7-days Trial</a>
            </div>
            <ul>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Unlimited Upload</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Advanced Statistic</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Profile Badge</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Access to the community</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                <span class="ml-2 text-gray-500 font-medium line-through">History of all Liked Photos</span>
              </li>
              <li class="flex items-center">
                <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                <span class="ml-2 text-gray-500 font-medium line-through">Directory Listing</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4 mb-8 lg:mb-0">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-gray-900 rounded-3xl">
            <div class="text-center mb-6">
              <h5 class="text-2xl font-semibold text-white mb-3">Economy</h5>
              <span x-show="!toggle" class="block text-5xl font-bold text-white mb-3">$10</span>
              <span x-show="toggle" class="visibility-item block text-5xl font-bold text-white mb-3">$20</span>
              <span x-show="!toggle" class="block text-gray-300 font-medium mb-6">per user, per month</span>
              <span x-show="toggle" class="visibility-item block text-gray-300 font-medium mb-6">per user, per year</span>
              <a class="relative group inline-block w-full py-4 px-6 text-center text-orange-50 hover:text-orange-900 bg-orange-900 font-semibold rounded-full overflow-hidden transition duration-200" href="#">
                <div class="absolute top-0 right-full w-full h-full bg-white transform group-hover:translate-x-full group-hover:scale-102 transition duration-500"></div>
                <span class="relative">Start 7-days Trial</span>
              </a>
            </div>
            <ul>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-white">Unlimited Upload</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-white">Advanced Statistic</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-white">Profile Badge</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-white">Access to the community</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/check-circle-grey.svg" alt="">
                <span class="ml-2 text-gray-500 line-through">History of all Liked Photos</span>
              </li>
              <li class="flex items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-white">Directory Listing</span>
              </li>
            </ul>
          </div>
        </div>
        <div class="w-full lg:w-1/3 px-4">
          <div class="max-w-sm lg:max-w-none mx-auto pt-10 px-10 pb-8 bg-white border border-gray-100 rounded-3xl">
            <div class="text-center mb-6">
              <h5 class="text-2xl font-semibold text-gray-900 mb-3">Executive</h5>
              <span x-show="!toggle" class="block text-5xl font-bold text-gray-900 mb-3">$100</span>
              <span x-show="toggle" class="visibility-item block text-5xl font-bold text-gray-900 mb-3">$200</span>
              <span x-show="!toggle" class="block text-gray-500 font-medium mb-6">per user, per month</span>
              <span x-show="toggle" class="visibility-item block text-gray-500 font-medium mb-6">per user, per year</span>
              <a class="inline-block w-full py-4 px-6 text-center text-orange-900 border border-gray-200 hover:border-orange-900 font-semibold rounded-full transition duration-200" href="#">Start 7-days Trial</a>
            </div>
            <ul>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Unlimited Upload</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Advanced Statistic</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Profile Badge</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Access to the community</span>
              </li>
              <li class="flex mb-4 items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">History of all Liked Photos</span>
              </li>
              <li class="flex items-center">
                <img src="saturn-assets/images/pricing/green-check.svg" alt="">
                <span class="ml-2 text-gray-900 font-medium">Directory Listing</span>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>