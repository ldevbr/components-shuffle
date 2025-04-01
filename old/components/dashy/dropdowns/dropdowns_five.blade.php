<div class="relative px-6 py-5 max-w-2xl mx-auto bg-white border rounded-xl" x-data="{ dropdown: false, menu: '' }" x-init="menu = $refs.menu1.textContent">
  <div class="flex flex-wrap items-center justify-between -m-2">
    <div class="w-auto p-2">
      <h3 class="font-heading text-lg font-semibold">Latest Appointments</h3>
    </div>
    <div class="w-auto p-2">
      <button x-on:click="dropdown = !dropdown" class="flex items-center hover:text-neutral-500">
        <span class="mr-2 text-sm font-medium" x-text="menu">This week</span>
        <span :class="{'rotate-180': dropdown, 'rotate-0': !dropdown }" class="inline-block transform">
            <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M11.0837 5.25L7.00033 9.33333L2.91699 5.25" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
      </button>
    </div>
  </div>
  <div :class="{'hidden': !dropdown }" class="hidden absolute z-10 top-14 right-7 w-44 bg-white overflow-hidden border rounded-lg shadow-4xl">
    <ul class="py-2 px-4">
      <li><a x-ref="menu1" x-on:click.prevent="dropdown = false, menu = $refs.menu1.textContent" :class="{'text-transparent bg-clip-text bg-gradient-purple-left': menu == $refs.menu1.textContent}" class="inline-block py-2 text-sm text-transparent font-medium bg-clip-text bg-gradient-purple-left" href="#">This week</a></li>
      <li><a x-ref="menu2" x-on:click.prevent="dropdown = false, menu = $refs.menu2.textContent" :class="{'text-transparent bg-clip-text bg-gradient-purple-left': menu == $refs.menu2.textContent}" class="inline-block py-2 text-sm font-medium" href="#">Last week</a></li>
      <li><a x-ref="menu3" x-on:click.prevent="dropdown = false, menu = $refs.menu3.textContent" :class="{'text-transparent bg-clip-text bg-gradient-purple-left': menu == $refs.menu3.textContent}" class="inline-block py-2 text-sm font-medium" href="#">Last 30 days</a></li>
      <li><a x-ref="menu4" x-on:click.prevent="dropdown = false, menu = $refs.menu4.textContent" :class="{'text-transparent bg-clip-text bg-gradient-purple-left': menu == $refs.menu4.textContent}" class="inline-block py-2 text-sm font-medium" href="#">Last month</a></li>
      <li><a x-ref="menu5" x-on:click.prevent="dropdown = false, menu = $refs.menu5.textContent" :class="{'text-transparent bg-clip-text bg-gradient-purple-left': menu == $refs.menu5.textContent}" class="inline-block py-2 text-sm font-medium" href="#">All time</a></li>
    </ul>
  </div>
</div>