<section x-data="{ active: 1 }" class="py-12 bg-black">
  <div class="container mx-auto px-4">
    <nav>
      <ul class="flex items-center justify-center">
        <li class="mr-5"><a x-ref="page1" x-on:click.prevent="active = $refs.page1.textContent" :class="{'text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500': $refs.page1.textContent == active, 'text-white hover:text-black hover:bg-yellow-300': $refs.page1.textContent != active }" class="inline-flex items-center h-6 px-2 text-sm text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500 font-bold" href="#">1</a></li>
        <li class="mr-5"><a x-ref="page2" x-on:click.prevent="active = $refs.page2.textContent" :class="{'text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500': $refs.page2.textContent == active, 'text-white': $refs.page2.textContent != active }" class="inline-flex items-center h-6 px-2 text-sm text-white hover:text-black font-bold hover:bg-yellow-300" href="#">2</a></li>
        <li class="mr-5"><a x-ref="page3" x-on:click.prevent="active = $refs.page3.textContent" :class="{'text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500': $refs.page3.textContent == active, 'text-white': $refs.page3.textContent != active }" class="inline-flex items-center h-6 px-2 text-sm text-white hover:text-black font-bold hover:bg-yellow-300" href="#">3</a></li>
        <li class="mr-5"><a x-ref="page4" x-on:click.prevent="active = $refs.page4.textContent" :class="{'text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500': $refs.page4.textContent == active, 'text-white': $refs.page4.textContent != active }" class="inline-flex items-center h-6 px-2 text-sm text-white hover:text-black font-bold hover:bg-yellow-300" href="#">4</a></li>
        <li><a x-ref="page5" x-on:click.prevent="active = $refs.page5.textContent" :class="{'text-black bg-gradient-to-br from-yellow-500 via-green-300 to-blue-500': $refs.page5.textContent == active, 'text-white': $refs.page5.textContent != active }" class="inline-flex items-center h-6 px-2 text-sm text-white hover:text-black font-bold hover:bg-yellow-300" href="#">5</a></li>
      </ul>
    </nav>
  </div>
</section>