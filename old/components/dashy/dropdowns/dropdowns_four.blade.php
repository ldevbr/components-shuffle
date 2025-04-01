<div class="max-w-sm w-full rounded-t-lg" x-data="{ dropdown: false }">
  <div x-on:click="dropdown = !dropdown" class="group block px-3.5 py-1.5 bg-white border rounded-t-lg  cursor-pointer">
    <div class="flex flex-wrap items-center justify-between -m-2">
      <div class="w-auto p-2">
        <h3 class="font-heading">Select a Role</h3>
      </div>
      <div class="w-auto p-2">
        <span :class="{'rotate-180': dropdown, 'rotate-0': !dropdown }" class="inline-block transform">
            <svg class="relative -top-px text-neutral-300 group-hover:text-neutral-400" width="16" height="23" viewBox="0 0 16 23" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12.6673 9.5L8.00065 14.1667L3.33398 9.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
        </span>
      </div>
    </div>
  </div>
  <div x-ref="container" :style="dropdown ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
      <div class="relative overflow-hidden">
        <div class="static top-0 left-0 bg-neutral-100 border-l border-r border-b rounded-b-lg">
          <ul>
            <li><a class="block px-4 py-3 text-sm text-neutral-500 hover:text-neutral-600 font-medium border-b border-neutral-200" href="#">CEO</a></li>
            <li><a class="block px-4 py-3 text-sm text-neutral-500 hover:text-neutral-600 font-medium border-b border-neutral-200" href="#">Founder</a></li>
            <li><a class="block px-4 py-3 text-sm text-neutral-600 font-medium border-b border-neutral-200" href="#">Design Lead</a></li>
            <li><a class="block px-4 py-3 text-sm text-neutral-500 hover:text-neutral-600 font-medium border-b border-neutral-200" href="#">Head of Marketing</a></li>
            <li><a class="block px-4 py-3 text-sm text-neutral-500 hover:text-neutral-600 font-medium" href="#">Head of Product</a></li>
          </ul>
        </div>
      </div>
  </div>
</div>