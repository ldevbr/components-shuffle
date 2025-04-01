<section x-data="{ toggle: false }" class="py-12 md:py-24">
  <div class="container mx-auto px-4">
    <div class="mb-24 text-center max-w-6xl mx-auto">
      <h1 class="mb-6 text-6xl sm:text-9xl font-semibold font-heading">Pricing</h1>
      <p class="mb-12 text-xl font-medium text-neutral-600 tracking-tight">Your journey to digital excellence starts here.</p>
      <div class="max-w-max mx-auto p-3 border border-neutral-100 rounded-2xl md:rounded-full">
        <div class="flex flex-wrap gap-4">
          <div class="w-full sm:w-auto">
            <a x-on:click.prevent="toggle = false" :class="{'border-orange-500': !toggle}" class="block px-9 text-center border border-transparent hover:border-orange-800 rounded-full transition duration-200" href="#">
              <div class="flex items-center justify-center h-14">
                <svg class="inline-block mr-4" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                <span :class="{'text-neutral-500': toggle}" class="text-lg font-medium tracking-tight">Annualy</span>
              </div>
            </a>
          </div>
          <div class="w-full sm:w-auto">
            <a x-on:click.prevent="toggle = true" :class="{'border-orange-500': toggle}" class="block px-9 text-center border border-transparent hover:border-orange-800 rounded-full transition duration-200" href="#">
              <div class="flex items-center justify-center h-14">
                <svg class="inline-block mr-4" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                <span :class="{'text-neutral-500': !toggle}" class="text-lg font-medium tracking-tight">Monthly</span>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
    <div class="flex flex-wrap items-end -m-2 mb-20">
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="p-10 bg-white rounded-4xl border border-neutral-100">
          <p class="mb-4 text-4xl font-semibold tracking-tight">Free</p>
          <p class="mb-12 flex items-center">
            <span class="mr-3 text-5xl font-semibold tracking-tight">$0</span>
            <span x-show="!toggle" class="text-neutral-500 font-medium tracking-tight">/annualy</span>
            <span x-show="toggle" class="visibility-item text-neutral-500 font-medium tracking-tight">/per mo</span>
          </p>
          <ul class="mb-16 md:mb-36">
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private board sharing</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private mode</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">1 user</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">No commercial rights</span>
            </li>
          </ul>
          <a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Try it now</a>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="bg-white overflow-hidden rounded-4xl border border-neutral-100">
          <div class="py-2 px-10 bg-orange-500">
            <p class="text-lg font-medium tracking-tight">The most popular</p>
          </div>
          <div class="p-10">
            <p class="mb-4 text-4xl font-semibold tracking-tight">Starter</p>
            <p class="mb-12 flex items-center">
              <span x-show="!toggle" class="mr-3 text-5xl font-semibold tracking-tight">$239.99</span>
              <span x-show="!toggle" class="text-neutral-500 font-medium tracking-tight">/annualy</span>
              <span x-show="toggle" class="visibility-item mr-3 text-5xl font-semibold tracking-tight">$19.99</span>
              <span x-show="toggle" class="visibility-item text-neutral-500 font-medium tracking-tight">/per mo</span>
            </p>
            <ul class="mb-16 md:mb-36">
              <li class="mb-2.5 flex items-center">
                <div class="mr-4">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                </div>
                <span class="text-neutral-600 font-medium tracking-tight">Private board sharing</span>
              </li>
              <li class="mb-2.5 flex items-center">
                <div class="mr-4">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                </div>
                <span class="text-neutral-600 font-medium tracking-tight">Private mode</span>
              </li>
              <li class="mb-2.5 flex items-center">
                <div class="mr-4">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                </div>
                <span class="text-neutral-600 font-medium tracking-tight">1 user</span>
              </li>
              <li class="mb-2.5 flex items-center">
                <div class="mr-4">
                  <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
                </div>
                <span class="text-neutral-600 font-medium tracking-tight">No commercial rights</span>
              </li>
            </ul>
            <a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Try it now</a>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="p-10 bg-white rounded-4xl border border-neutral-100">
          <p class="mb-4 text-4xl font-semibold tracking-tight">Student</p>
          <p class="mb-12 flex items-center">
            <span x-show="!toggle" class="mr-3 text-5xl font-semibold tracking-tight">$266.52</span>
            <span x-show="!toggle" class="text-neutral-500 font-medium tracking-tight">/annualy</span>
            <span x-show="toggle" class="visibility-item mr-3 text-5xl font-semibold tracking-tight">$22.21</span>
            <span x-show="toggle" class="visibility-item text-neutral-500 font-medium tracking-tight">/per mo</span>
          </p>
          <ul class="mb-16 md:mb-36">
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private board sharing</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private mode</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">1 user</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">No commercial rights</span>
            </li>
          </ul>
          <a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Try it now</a>
        </div>
      </div>
      <div class="w-full md:w-1/2 xl:w-1/4 p-2">
        <div class="p-10 bg-white rounded-4xl border border-neutral-100">
          <p class="mb-4 text-4xl font-semibold tracking-tight">Pro</p>
          <p class="mb-12 flex items-center">
            <span x-show="!toggle" class="mr-3 text-5xl font-semibold tracking-tight">$463.92</span>
            <span x-show="!toggle" class="text-neutral-500 font-medium tracking-tight">/annualy</span>
            <span x-show="toggle" class="visibility-item mr-3 text-5xl font-semibold tracking-tight">$38.66</span>
            <span x-show="toggle" class="visibility-item text-neutral-500 font-medium tracking-tight">/per mo</span>
          </p>
          <ul class="mb-16 md:mb-36">
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private board sharing</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">Private mode</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">1 user</span>
            </li>
            <li class="mb-2.5 flex items-center">
              <div class="mr-4">
                <svg width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
              </div>
              <span class="text-neutral-600 font-medium tracking-tight">No commercial rights</span>
            </li>
          </ul>
          <a class="inline-flex justify-center items-center text-center w-full h-16 p-5 font-semibold tracking-tight text-xl hover:text-white focus:text-white bg-transparent hover:bg-neutral-900 focus:bg-neutral-900 border border-neutral-900 rounded-lg focus:ring-4 focus:ring-neutral-400 transition duration-200" href="#">Try it now</a>
        </div>
      </div>
    </div>
    <div class="w-full max-w-8xl mx-auto overflow-x-auto">
      <table class="w-full min-w-max">
        <tbody><tr class="text-left">
          <th class="p-0">
            <div class="pb-9 px-9">
              <p class="text-4xl font-semibold tracking-tight">Features</p>
            </div>
          </th>
          <th class="p-0">
            <div class="pb-9 px-12">
              <p class="text-lg text-center font-medium tracking-tight">Free</p>
            </div>
          </th>
          <th class="p-0">
            <div class="pb-9 px-12">
              <p class="text-lg text-center font-medium tracking-tight">Starter</p>
            </div>
          </th>
          <th class="p-0">
            <div class="pb-9 px-12">
              <p class="text-lg text-center font-medium tracking-tight">Student</p>
            </div>
          </th>
          <th class="p-0">
            <div class="pb-9 px-12">
              <p class="text-lg text-center font-medium tracking-tight">Professional</p>
            </div>
          </th>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-green-100 rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">Free forever</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100 rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-white rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">Unlimited boards</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-green-100 rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">30 team members</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100 rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-white rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">Mirga Smart Diagramming</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-green-100 rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">Custom templates</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-green-100 rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
        <tr>
          <td>
            <div class="flex items-center px-9 bg-white rounded-l-lg" style="height: 56px;">
              <p class="font-medium text-xl text-neutral-600 tracking-tight">Font pack starter</p>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white" style="height: 56px;"></div>
          </td>
          <td>
            <div class="flex justify-center items-center px-12 bg-white rounded-r-lg" style="height: 56px;">
              <svg class="inline-block" width="28" height="28" viewBox="0 0 28 28" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="14" cy="14" r="13.5" fill="white" stroke="#19191B"></circle><line x1="7.35355" y1="14.6464" x2="11.3536" y2="18.6464" stroke="#19191B"></line><line x1="21.3536" y1="9.35355" x2="11.3536" y2="19.3536" stroke="#19191B"></line></svg>
            </div>
          </td>
        </tr>
      </tbody></table>
    </div>
  </div>
</section>