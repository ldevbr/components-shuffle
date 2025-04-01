<section class="py-4 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-white border rounded-xl">
      <div class="flex flex-wrap justify-between -m-2">
        <div class="w-full sm:w-1/2 p-2">
          <h3 class="font-heading text-sm font-semibold">Activate Auto Payment?</h3>
        </div>
        <div class="w-full sm:w-1/2 p-2">
          <div class="flex flex-wrap items-center -m-1.5">
            <div class="w-auto p-1.5"><a class="text-sm" href="#">Off</a></div>
            <div class="w-auto p-1.5" x-data="{ toggle: false }">
              <a x-on:click.prevent="toggle = !toggle" class="flex items-center justify-start p-0.5 w-9 h-5 bg-neutral-200 rounded-full" href="#">
                <span :class="{'left-4': toggle}" class="relative inline-block w-4 h-4 bg-white rounded-full"></span>
              </a>
            </div>
            <div class="w-auto p-1.5"><a class="text-sm" href="#">On</a></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>