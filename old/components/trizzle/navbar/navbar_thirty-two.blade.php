<section x-data="{ tab: 'tab1' }">
  <div class="px-8 pt-8 pb-4 bg-gray-600">
    <div class="pb-6 border-b-2 border-gray-500">
      <h4 class="text-2xl font-bold text-white tracking-wide leading-6 mb-1">Section header</h4>
      <p class="text-xs leading-5 text-gray-300">Lorem ipsum dolor sit amet consectutar domor at elis</p>
      <ul class="flex flex-wrap items-center mt-5 lg:mt-4 -mb-2">
        <li class="mb-2 mr-8"><a x-on:click.prevent="tab = 'tab1'" :class="{'bg-gray-500': tab == 'tab1', 'bg-transparent': tab !== 'tab1'}" class="inline-block py-1.5 px-4 text-sm text-white font-bold leading-6 hover:bg-gray-700 bg-gray-500 rounded-lg" href="#">Tab 1</a></li>
        <li class="mb-2 mr-8"><a x-on:click.prevent="tab = 'tab2'" :class="{'bg-gray-500': tab == 'tab2', 'bg-transparent': tab !== 'tab2'}" class="inline-block py-1.5 px-4 text-sm text-white font-bold leading-6 hover:bg-gray-700 rounded-lg" href="#">Tab 2</a></li>
        <li class="mb-2 mr-8"><a x-on:click.prevent="tab = 'tab3'" :class="{'bg-gray-500': tab == 'tab3', 'bg-transparent': tab !== 'tab3'}" class="inline-block py-1.5 px-4 text-sm text-white font-bold leading-6 hover:bg-gray-700 rounded-lg" href="#">Tab 3</a></li>
        <li class="mb-2 mr-8"><a x-on:click.prevent="tab = 'tab4'" :class="{'bg-gray-500': tab == 'tab4', 'bg-transparent': tab !== 'tab4'}" class="inline-block py-1.5 px-4 text-sm text-white font-bold leading-6 hover:bg-gray-700 rounded-lg" href="#">Tab 4</a></li>
        <li class="mb-2"><a x-on:click.prevent="tab = 'tab5'" :class="{'bg-gray-500': tab == 'tab5', 'bg-transparent': tab !== 'tab5'}" class="inline-block py-1.5 px-4 text-sm text-white font-bold leading-6 hover:bg-gray-700 rounded-lg" href="#">Tab 5</a></li>
      </ul>
    </div>
  </div>
</section>