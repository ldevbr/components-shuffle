<section x-data="{ tab: '' }" x-init="tab = $refs.tab1.textContent" class="py-24 lg:pt-28 lg:pb-36 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-11 max-w-2xl mx-auto text-center">
      <h2 class="font-heading mb-4 text-6xl tracking-tighter">Boost your brand's visibility</h2>
      <p class="text-xl tracking-tight">Use this table to compare your product competitor and show a customer just how good on-brand home.</p>
    </div>
    <ul class="flex flex-wrap items-center justify-center -m-1.5 mb-20">
      <li class="p-1.5"><a x-ref="tab1" x-on:click.prevent="tab = $refs.tab1.textContent" :class="{'bg-black text-white': $refs.tab1.textContent == tab, 'text-gray-500 bg-transparent': $refs.tab1.textContent != tab}" class="inline-block px-6 py-2.5 font-medium text-white hover:text-white focus:text-white bg-black hover:bg-black focus:bg-black rounded-full tracking-tight focus:ring-4 focus:ring-gray-600 transition duration-200" href="#">Revenue</a></li>
      <li class="p-1.5"><a x-ref="tab2" x-on:click.prevent="tab = $refs.tab2.textContent" :class="{'bg-black text-white': $refs.tab2.textContent == tab, 'text-gray-500 bg-transparent': $refs.tab2.textContent != tab}" class="inline-block px-6 py-2.5 font-medium text-gray-500 hover:text-white focus:text-white hover:bg-black focus:bg-black rounded-full tracking-tight focus:ring-4 focus:ring-gray-600 transition duration-200" href="#">Security</a></li>
      <li class="p-1.5"><a x-ref="tab3" x-on:click.prevent="tab = $refs.tab3.textContent" :class="{'bg-black text-white': $refs.tab3.textContent == tab, 'text-gray-500 bg-transparent': $refs.tab3.textContent != tab}" class="inline-block px-6 py-2.5 font-medium text-gray-500 hover:text-white focus:text-white hover:bg-black focus:bg-black rounded-full tracking-tight focus:ring-4 focus:ring-gray-600 transition duration-200" href="#">Branding</a></li>
    </ul>
    <div :class="{'flex': $refs.tab1.textContent == tab, 'hidden': $refs.tab1.textContent != tab}" class="flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <img class="mx-auto transform hover:-translate-y-2 transition duration-500" src="basko-assets/images/features/revenue.png" alt="">
      </div>
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-sm">
          <h3 class="mb-4 text-2xl font-semibold" style="letter-spacing: -0.5px;">Revenue</h3>
          <p class="mb-6 text-gray-600 tracking-tight">Create an on-brand home for your product and sa countless hours on design time. Use this table to compare your product competitor and save.</p>
          <a class="inline-flex items-center px-5 py-4 font-semibold text-white bg-indigo-500 hover:bg-indigo-600 tracking-tight rounded-lg transition duration-300 focus:ring-4 focus:ring-indigo-300" href="#">Try 14 Days Free Trial</a>
        </div>
      </div>
    </div>
    <div :class="{'flex': $refs.tab2.textContent == tab, 'hidden': $refs.tab2.textContent != tab}" class="hidden flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <img class="mx-auto transform hover:-translate-y-2 transition duration-500" src="basko-assets/images/features/revenue.png" alt="">
      </div>
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-sm">
          <h3 class="mb-4 text-2xl font-semibold" style="letter-spacing: -0.5px;">Security</h3>
          <p class="mb-6 text-gray-600 tracking-tight">Create an on-brand home for your product and sa countless hours on design time. Use this table to compare your product competitor and save.</p>
          <a class="inline-flex items-center px-5 py-4 font-semibold text-white bg-indigo-500 hover:bg-indigo-600 tracking-tight rounded-lg transition duration-300 focus:ring-4 focus:ring-indigo-300" href="#">Try 14 Days Free Trial</a>
        </div>
      </div>
    </div>
    <div :class="{'flex': $refs.tab3.textContent == tab, 'hidden': $refs.tab3.textContent != tab}" class="hidden flex flex-wrap items-center -m-8">
      <div class="w-full md:w-1/2 p-8">
        <img class="mx-auto transform hover:-translate-y-2 transition duration-500" src="basko-assets/images/features/revenue.png" alt="">
      </div>
      <div class="w-full md:flex-1 p-8">
        <div class="md:max-w-sm">
          <h3 class="mb-4 text-2xl font-semibold" style="letter-spacing: -0.5px;">Branding</h3>
          <p class="mb-6 text-gray-600 tracking-tight">Create an on-brand home for your product and sa countless hours on design time. Use this table to compare your product competitor and save.</p>
          <a class="inline-flex items-center px-5 py-4 font-semibold text-white bg-indigo-500 hover:bg-indigo-600 tracking-tight rounded-lg transition duration-300 focus:ring-4 focus:ring-indigo-300" href="#">Try 14 Days Free Trial</a>
        </div>
      </div>
    </div>
  </div>
</section>