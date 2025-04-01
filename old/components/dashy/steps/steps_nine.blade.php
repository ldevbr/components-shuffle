<section class="py-4 overflow-hidden" x-data="{ step: 1 }">
  <div class="container px-4 mx-auto">
    <div class="pt-5 px-6 pb-6 bg-white border rounded-xl">
      <h3 class="font-heading mb-12 text-lg font-semibold">Customizing your setup experience</h3>
      <div class="flex flex-wrap -m-2">
        <div class="flex-1 p-2 group cursor-pointer" x-on:click="step = 1">
          <div class="mb-3 h-1 bg-gradient-purple-left" :class="{'bg-gradient-purple-left': step == 1, 'bg-neutral-100 group-hover:bg-gradient-purple-left': step != 1}"></div>
          <p class="font-medium group-hover:text-neutral-900" :class="{'text-neutral-400': step != 1}">1. Payroll timeline</p>
        </div>
        <div class="flex-1 p-2 group cursor-pointer" x-on:click="step = 2">
          <div class="mb-3 h-1 bg-neutral-100 group-hover:bg-gradient-purple-left" :class="{'bg-gradient-purple-left': step == 2}"></div>
          <p class="font-medium text-neutral-400 group-hover:text-neutral-900" :class="{'text-neutral-400': step != 2}">2. Team makeup</p>
        </div>
        <div class="flex-1 p-2 group cursor-pointer" x-on:click="step = 3">
          <div class="mb-3 h-1 bg-neutral-100 group-hover:bg-gradient-purple-left" :class="{'bg-gradient-purple-left': step == 3}"></div>
          <p class="font-medium text-neutral-400 group-hover:text-neutral-900" :class="{'text-neutral-400': step != 3}">3. Entry and industry</p>
        </div>
      </div>
    </div>
  </div>
</section>