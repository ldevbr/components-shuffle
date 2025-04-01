<section x-data="{ showContent: false, active: 'all' }" class="py-20 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="md:max-w-4xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading mb-12 text-7xl lg:text-8xl text-white tracking-7xl lg:tracking-8xl">Open positions</h2>
      <div class="flex flex-wrap justify-center mb-12">
        <div class="w-auto"><a x-on:click.prevent="active = 'all'" :class="{'text-green-400 border-green-400': active === 'all', 'text-gray-300 border-transparent': active !== 'all'}" class="inline-block py-5 px-8 text-green-400 font-medium border-2 border-green-400 rounded-full" href="#">All</a></div>
        <div class="w-auto"><a x-on:click.prevent="active = 'design'" :class="{'text-green-400 border-green-400': active === 'design', 'text-gray-300 border-transparent': active !== 'design'}" class="inline-block py-5 px-8 text-gray-300 border-2 border-transparent font-medium rounded-full" href="#">Design</a></div>
        <div class="w-auto"><a x-on:click.prevent="active = 'software-engineering'" :class="{'text-green-400 border-green-400': active === 'software-engineering', 'text-gray-300 border-transparent': active !== 'software-engineering'}" class="inline-block py-5 px-8 text-gray-300 border-2 border-transparent font-medium rounded-full" href="#">Software Engineering</a></div>
        <div class="w-auto"><a x-on:click.prevent="active = 'customer-success'" :class="{'text-green-400 border-green-400': active === 'customer-success', 'text-gray-300 border-transparent': active !== 'customer-success'}" class="inline-block py-5 px-8 text-gray-300 border-2 border-transparent font-medium rounded-full" href="#">Customer Success</a></div>
        <div class="w-auto"><a x-on:click.prevent="active = 'sales'" :class="{'text-green-400 border-green-400': active === 'sales', 'text-gray-300 border-transparent': active !== 'sales'}" class="inline-block py-5 px-8 text-gray-300 border-2 border-transparent font-medium rounded-full" href="#">Sales</a></div>
        <div class="w-auto"><a x-on:click.prevent="active = 'marketing'" :class="{'text-green-400 border-green-400': active === 'marketing', 'text-gray-300 border-transparent': active !== 'marketing'}" class="inline-block py-5 px-8 text-gray-300 border-2 border-transparent font-medium rounded-full" href="#">Marketing</a></div>
      </div>
    </div>
    <div class="w-full overflow-x-auto overflow-y-hidden mb-20">
      <div class="flex">
        <div class="flex-1">
          <div class="flex flex-wrap">
            <div class="flex items-center w-full h-16 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-sm text-gray-300 font-medium">Position</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Product Manager, Instagram Camera</a></div>
            <div x-show="active === 'customer-success' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Research Director</a></div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Customer Success Manager</a></div>
            <div x-show="active === 'software-engineering' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Engineering Manager</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Product Designer</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Product Manager, Instagram Camera</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Product Manager, Instagram Camera</a></div>
            <div x-show="showContent &amp;&amp; active === 'customer-success' || showContent &amp;&amp; active === 'all'" class="visibility-item flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="mr-3.5 text-2xl min-w-max text-white tracking-2xl hover:underline" href="#">Research Director</a></div>
          </div>
        </div>
        <div class="flex-1">
          <div class="flex flex-wrap">
            <div class="flex items-center w-full h-16 px-8 py-6 border-b border-gray-900">
              <p class="min-w-max text-sm text-gray-300 font-medium">Departement</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a></div>
            <div x-show="active === 'customer-success' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Customer Success</a></div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Marketing</a></div>
            <div x-show="active === 'software-engineering' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Software Engineering</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Design</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Design</a></div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Design</a></div>
            <div x-show="showContent &amp;&amp; active === 'customer-success' || showContent &amp;&amp; active === 'all'" class="visibility-item flex items-center w-full h-20 px-8 py-5 border-b border-gray-900"><a class="inline-block py-3 px-4 text-xs text-green-400 hover:text-black font-medium hover:bg-green-400 border-2 border-green-400 rounded-full transition duration-300" href="#">Customer success</a></div>
          </div>
        </div>
        <div class="flex-1">
          <div class="flex flex-wrap">
            <div class="flex items-center w-full h-16 px-8 py-6 border-b border-gray-900">
              <p class="min-w-max text-sm text-gray-300 font-medium">Commitment</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Full Time</p>
            </div>
            <div x-show="active === 'customer-success' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Part Time</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Part Time</p>
            </div>
            <div x-show="active === 'software-engineering' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Freelance</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Full Time</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Full Time</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Full Time</p>
            </div>
            <div x-show="showContent &amp;&amp; active === 'customer-success' || showContent &amp;&amp; active === 'all'" class="visibility-item flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Full Time</p>
            </div>
          </div>
        </div>
        <div class="flex-1">
          <div class="flex flex-wrap">
            <div class="flex items-center w-full h-16 px-8 py-6 border-b border-gray-900">
              <p class="min-w-max text-sm text-gray-300 font-medium">Location</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="active === 'customer-success' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Miami</p>
            </div>
            <div x-show="active === 'marketing' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="active === 'software-engineering' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="active === 'design' || active === 'all'" class="flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
            <div x-show="showContent &amp;&amp; active === 'customer-success' || showContent &amp;&amp; active === 'all'" class="visibility-item flex items-center w-full h-20 px-8 py-5 border-b border-gray-900">
              <p class="min-w-max text-white">Los Angeles</p>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div x-show="!showContent" class="flex flex-wrap justify-center max-w-xs mx-auto mb-6">
      <div class="w-full">
        <a x-on:click.prevent="showContent = true" class="block px-14 py-4 text-center font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">See all positions</a>
      </div>
    </div>
  </div>
</section>