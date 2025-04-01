<section class="py-20" x-data="{ showContent: false }">
  <div class="container px-4 mx-auto">
    <h2 class="text-3xl lg:text-4xl mb-8 font-bold font-heading">Our Blog</h2>
    <div class="flex flex-wrap -mx-3">
      <div class="w-full lg:w-1/3 px-3 mb-12">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1585441695325-21557ef66366?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-2/3 px-3 mb-12">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1519017524945-ed31bb7a3786?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h3>
          <p class="text-blueGray-400 leading-loose">Aenean tempus orci eu est ultrices hendrerit. Fusce suscipit, leo a semper venenatis, felis urna pulvinar nibh, vitae porta erat risus sed mauris. Vestibulum vehicula leo eget libero eleifend.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1602536100338-c7762727ddb7?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1603665330306-dd1a67e0cc4e?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1603665270146-bbdf9858ea55?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-2/3 px-3 mb-12 hidden" :class="{ 'hidden': !showContent }">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1519017524945-ed31bb7a3786?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</h3>
          <p class="text-blueGray-400 leading-loose">Aenean tempus orci eu est ultrices hendrerit. Fusce suscipit, leo a semper venenatis, felis urna pulvinar nibh, vitae porta erat risus sed mauris. Vestibulum vehicula leo eget libero eleifend.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 hidden" :class="{ 'hidden': !showContent }">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1585441695325-21557ef66366?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=500&amp;q=60" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 hidden" :class="{ 'hidden': !showContent }">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1602536100338-c7762727ddb7?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 hidden" :class="{ 'hidden': !showContent }">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1603665330306-dd1a67e0cc4e?ixlib=rb-1.2.1&amp;ixid=eyJhcHBfaWQiOjEyMDd9&amp;auto=format&amp;fit=crop&amp;w=334&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
      <div class="w-full lg:w-1/3 px-3 mb-12 hidden" :class="{ 'hidden': !showContent }">
        <a href="#">
          <img class="h-80 w-full object-cover rounded" src="https://images.unsplash.com/photo-1603665270146-bbdf9858ea55?ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=1050&amp;q=80" alt="">
          <p class="mt-6 text-sm text-blue-400">
            <span>CATEGORY</span>
            <span class="text-blueGray-400">24 Jan, 2020</span>
          </p>
          <h3 class="my-2 text-2xl font-bold font-heading">Lorem ipsum dolor sit amet.</h3>
          <p class="text-blueGray-400 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed luctus eget justo et iaculis.</p>
        </a>
      </div>
    </div>
    <div class="text-center"><a x-on:click.prevent="showContent = true" :class="{ 'hidden': showContent }" class="inline-block py-4 px-8 text-xs text-white font-semibold leading-none bg-blue-600 hover:bg-blue-700 rounded" href="#">Show all posts</a></div>
  </div>
</section>