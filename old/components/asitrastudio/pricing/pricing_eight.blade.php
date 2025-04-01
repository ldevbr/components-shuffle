<section class="py-12 md:py-24 bg-black" x-data="{ toggle: false }">
  <div class="container mx-auto px-4">
    <div class="max-w-2xl mx-auto mb-20 text-center">
      <h1 class="font-heading text-6xl sm:text-8xl lg:text-10xl text-white tracking-tighter mb-12">Premium Membership</h1>
      <div class="flex flex-col xs:flex-row mb-10 items-center justify-center">
        <span :class="{'text-coolGray-500': toggle, 'text-white': !toggle}" class="text-xl text-white">Billed monthly</span>
        <div class="inline-flex p-0.5 my-4 xs:my-0 xs:mx-4 lg:mx-8 bg-blue-500 rounded-full">
          <button :class="{'bg-white': !toggle, 'bg-transparent': toggle }" class="inline-block w-7 h-7 bg-white rounded-full" x-on:click="toggle = !toggle"></button>
          <button :class="{'bg-white': toggle, 'bg-transparent': !toggle }" class="inline-block w-7 h-7 rounded-full" x-on:click="toggle = !toggle"></button>
        </div>
        <div class="inline-flex items-center">
          <span :class="{'text-coolGray-500': !toggle, 'text-white': toggle}" class="inline-block mr-3 text-xl text-coolGray-500">Billed yearly</span>
          <span class="inline-block py-1.5 px-3 text-xs text-white border-1.5 border-white rounded-full">20% SAVE</span>
        </div>
      </div>
    </div>
    <div class="max-w-lg lg:max-w-3xl xl:max-w-5xl mx-auto bg-coolGray-900 rounded-4xl overflow-hidden">
      <div class="flex flex-wrap">
        <div class="w-full lg:w-1/2 border-b lg:border-b-0 lg:border-r border-coolGray-800">
          <div class="h-full pt-10 pb-12 lg:pb-24 px-8">
            <div class="max-w-sm mx-auto text-center">
              <span class="block mb-2 text-xl font-medium text-white">Starter plan</span>
              <h3 class="text-7xl tracking-tighter text-white mb-4">Free</h3>
              <span class="block mb-4 text-sm text-coolGray-500">Switch to annual plan to save 15%</span>
              <p class="text-white mb-10">During this phase the design is developed to meet the required technical standards to</p>
              <a class="block mb-6 py-5 px-4 text-center leading-none font-medium text-white hover:text-black border-1.5 border-white hover:bg-white rounded-full transition duration-150" href="#">Get started</a><a class="inline-block underline hover:no-underline text-white" href="#">Learn more about Free</a>
            </div>
          </div>
        </div>
        <div class="w-full lg:w-1/2">
          <div class="h-full pt-12 lg:pt-10 pb-24 px-8">
            <div class="max-w-sm mx-auto text-center">
              <span class="block mb-2 text-xl font-medium text-white">Professional plan</span>
              <h3 :class="{'block': !toggle, 'hidden': toggle}" class="text-7xl text-white tracking-tighter mb-4">$59</h3>
              <h3 :class="{'block': toggle, 'hidden': !toggle}" class="text-7xl text-white tracking-tighter mb-4">$699</h3>
              <span class="block mb-4 text-sm text-coolGray-500">Switch to annual plan to save 15%</span>
              <p class="text-white mb-10">During this phase the design is developed to meet the required technical standards to</p>
              <a class="block mb-6 py-5 px-4 text-center leading-none font-medium text-black hover:text-white bg-white hover:bg-blue-500 rounded-full transition duration-150" href="#">Get started</a><a class="inline-block underline hover:no-underline text-white" href="#">Learn more about Professional</a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>