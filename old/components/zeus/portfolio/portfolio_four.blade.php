<section class="relative" x-data="{ category: '' }" x-init="category = $refs.cat1.textContent">
  <div class="container mx-auto px-4">
    <div class="flex flex-wrap -mx-3">
      <div class="w-full lg:w-1/3 px-3 pt-10 lg:pt-20 pb-10">
        <ul>
          <li class="mr-4 md:mr-0 mb-4 md:mb-10 lg:mb-16"><a x-ref="cat1" class="inline-block pl-4 text-2xl font-semibold border-l-2 border-blue-400" :class="{'border-l-2 border-blue-400': $refs.cat1.textContent == category, 'text-gray-500': $refs.cat1.textContent != category}" x-on:click.prevent="category = $refs.cat1.textContent" href="#">Product Design</a></li>
          <li class="mr-4 md:mr-0 mb-4 md:mb-10 lg:mb-16"><a x-ref="cat2" class="inline-block pl-4 text-2xl font-semibold text-gray-500" :class="{'border-l-2 border-blue-400': $refs.cat2.textContent == category, 'text-gray-500': $refs.cat2.textContent != category}" x-on:click.prevent="category = $refs.cat2.textContent" href="#">Front-End</a></li>
          <li class="mr-4 md:mr-0 mb-4 md:mb-10 lg:mb-16"><a x-ref="cat3" class="inline-block pl-4 text-2xl font-semibold text-gray-500" :class="{'border-l-2 border-blue-400': $refs.cat3.textContent == category, 'text-gray-500': $refs.cat3.textContent != category}" x-on:click.prevent="category = $refs.cat3.textContent" href="#">Back-End</a></li>
          <li><a x-ref="cat4" class="inline-block pl-4 text-2xl font-semibold text-gray-500" :class="{'border-l-2 border-blue-400': $refs.cat4.textContent == category, 'text-gray-500': $refs.cat4.textContent != category}" x-on:click.prevent="category = $refs.cat4.textContent" href="#">Project Management</a></li>
        </ul>
      </div>
      <div class="w-full lg:w-2/3 px-3">
        <div class="flex flex-wrap -px-3">
          <div class="w-full md:w-1/3 p-3">
            <img class="h-96 w-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717305-2782549b5136?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-2/3 p-3">
            <img class="h-96 object-cover w-full rounded-lg" src="https://images.unsplash.com/photo-1525130413817-d45c1d127c42?ixlib=rb-1.2.1&amp;ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;auto=format&amp;fit=crop&amp;w=1950&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-2/3 p-3">
            <img class="h-96 object-cover w-full rounded-lg" src="https://images.unsplash.com/photo-1544717301-9cdcb1f5940f?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          </div>
          <div class="w-full md:w-1/3 p-3">
            <img class="h-96 w-full object-cover rounded-lg" src="https://images.unsplash.com/photo-1544717305-996b815c338c?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
          </div>
        </div>
      </div>
    </div>
  </div>
  <img class="hidden lg:block absolute bottom-0 left-0 mb-20" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
</section>