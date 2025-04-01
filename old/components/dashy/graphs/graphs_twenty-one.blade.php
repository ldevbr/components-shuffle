<section class="py-4 overflow-hidden" x-data="{ category: 'this-week' }">
  <div class="container px-4 mx-auto">
    <div class="px-6 pt-5 pb-3 bg-white border rounded-xl">
      <h3 class="font-heading mb-7 text-lg font-semibold">Expenses Statistics</h3>
      <div class="flex flex-wrap -mx-4 mb-8 -m-2">
        <div class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium rounded-full" :class="category=='day' ? 'bg-light' : 'bg-transparent text-neutral-400'" x-on:click.prevent="category='day'" href="#">Day</a></div>
        <div class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium rounded-full" :class="category=='week' ? 'bg-light' : 'bg-transparent text-neutral-400'" x-on:click.prevent="category='week'" href="#">Week</a></div>
        <div class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium rounded-full" :class="category=='this-week' ? 'bg-light' : 'bg-transparent text-neutral-400'" x-on:click.prevent="category='this-week'" href="#">This week</a></div>
      </div>
      <div class="chart" data-type="area-graph6"></div>
    </div>
  </div>
</section>