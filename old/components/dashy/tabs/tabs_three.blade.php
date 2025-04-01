<section class="py-4 overflow-hidden" x-data="{ tab: 1 }">
  <div class="container px-4 mx-auto">
    <div class="relative">
      <ul class="relative z-10 inline-flex flex-wrap items-center -m-5">
        <li class="p-5">
          <a x-on:click.prevent="tab=1" class="group relative flex-col items-center text-sm font-medium bg-clip-text" :class="tab==1 ? 'bg-gradient-purple-left text-transparent' : 'text-neutral-600 hover:text-transparent hover:bg-gradient-purple-left'" href="#">
            <span class="inline-block pb-5">Dashboard</span>
            <div class="h-0.5" :class="tab==1 ? 'bg-gradient-purple-left' : 'bg-transparent group-hover:bg-gradient-purple-left'"></div>
          </a>
        </li>
        <li class="p-5">
          <a x-on:click.prevent="tab=2" class="group relative flex-col items-center text-sm font-medium bg-clip-text" :class="tab==2 ? 'bg-gradient-purple-left text-transparent' : 'text-neutral-600 hover:text-transparent hover:bg-gradient-purple-left'" href="#">
            <span class="inline-block pb-5">My Account</span>
            <div class="h-0.5" :class="tab==2 ? 'bg-gradient-purple-left' : 'bg-transparent group-hover:bg-gradient-purple-left'"></div>
          </a>
        </li>
        <li class="p-5">
          <a x-on:click.prevent="tab=3" class="group relative flex-col items-center text-sm font-medium bg-clip-text" :class="tab==3 ? 'bg-gradient-purple-left text-transparent' : 'text-neutral-600 hover:text-transparent hover:bg-gradient-purple-left'" href="#">
            <span class="inline-block pb-5">Downloads</span>
            <div class="h-0.5" :class="tab==3 ? 'bg-gradient-purple-left' : 'bg-transparent group-hover:bg-gradient-purple-left'"></div>
          </a>
        </li>
        <li class="p-5">
          <a x-on:click.prevent="tab=4" class="group relative flex-col items-center text-sm font-medium bg-clip-text" :class="tab==4 ? 'bg-gradient-purple-left text-transparent' : 'text-neutral-600 hover:text-transparent hover:bg-gradient-purple-left'" href="#">
            <span class="inline-block pb-5">Licenses</span>
            <div class="h-0.5" :class="tab==4 ? 'bg-gradient-purple-left' : 'bg-transparent group-hover:bg-gradient-purple-left'"></div>
          </a>
        </li>
        <li class="p-5">
          <a x-on:click.prevent="tab=5" class="group relative flex-col items-center text-sm font-medium bg-clip-text" :class="tab==5 ? 'bg-gradient-purple-left text-transparent' : 'text-neutral-600 hover:text-transparent hover:bg-gradient-purple-left'" href="#">
            <span class="inline-block pb-5">Settings</span>
            <div class="h-0.5" :class="tab==5 ? 'bg-gradient-purple-left' : 'bg-transparent group-hover:bg-gradient-purple-left'"></div>
          </a>
        </li>
      </ul>
      <div class="absolute bottom-0 left-0 w-full h-0.5 bg-neutral-100"></div>
    </div>
  </div>
</section>