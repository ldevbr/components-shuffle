<section class="py-4 overflow-hidden" x-data="{ date: '' }" x-init="date = $refs.date1.textContent">
  <div class="container px-4 mx-auto">
    <div class="px-6 pt-5 pb-7 bg-white border rounded-xl">
      <div class="flex flex-wrap justify-between -m-2">
        <div class="w-auto p-2">
          <h3 class="font-heading text-lg font-semibold">Order Summary</h3>
        </div>
        <div class="w-auto p-2">
          <div class="flex flex-wrap -m-2">
            <div x-ref="date1" class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium bg-neutral-600 text-white rounded-lg" :class="{'bg-neutral-600 text-white': date == $refs.date1.textContent, 'bg-light text-neutral-400': date != $refs.date1.textContent}" x-on:click.prevent="date = $refs.date1.textContent" href="#">Monthly</a></div>
            <div x-ref="date2" class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium bg-light text-neutral-400 rounded-lg" :class="{'bg-neutral-600 text-white': date == $refs.date2.textContent, 'bg-light text-neutral-400': date != $refs.date2.textContent}" x-on:click.prevent="date = $refs.date2.textContent" href="#">Weekly</a></div>
            <div x-ref="date3" class="w-auto p-2"><a class="px-3 py-2 text-sm font-medium bg-light text-neutral-400 rounded-lg" :class="{'bg-neutral-600 text-white': date == $refs.date3.textContent, 'bg-light text-neutral-400': date != $refs.date3.textContent}" x-on:click.prevent="date = $refs.date3.textContent" href="#">Today</a></div>
          </div>
        </div>
      </div>
      <div class="mb-6 pb-3 border-b">
        <div class="chart" data-type="area-graph8"></div>
      </div>
      <div class="flex flex-wrap -m-8">
        <div class="w-auto p-8">
          <div class="flex flex-wrap -m-1">
            <div class="w-auto p-1">
              <img src="dashy-assets/images/graph-progress.svg" alt="">
            </div>
            <div class="w-auto p-1">
              <p>New Order</p>
              <p class="text-xl font-semibold">85%</p>
            </div>
          </div>
        </div>
        <div class="w-auto p-8">
          <div class="flex flex-wrap -m-1">
            <div class="w-auto p-1">
              <p>Order Complete</p>
              <p class="text-xl font-semibold">65%</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>