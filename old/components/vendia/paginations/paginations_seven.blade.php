<section x-data="{ active: '' }" x-init="active = $refs.page1.textContent" class="py-12 bg-black">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-center">
      <a x-ref="page1" x-on:click.prevent="active = $refs.page1.textContent" :class="{'text-white': $refs.page1.textContent == active, 'text-gray-400': $refs.page1.textContent !== active}" class="inline-block mx-2 font-bold text-white" href="#">1</a>
      <div :class="{'w-12': $refs.page1.textContent == active, 'w-5': $refs.page1.textContent !== active}" class="py-px w-12 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 transition-all duration-300 ease-in-out"></div>
      <a x-ref="page2" x-on:click.prevent="active = $refs.page2.textContent" :class="{'text-white': $refs.page2.textContent == active, 'text-gray-400': $refs.page2.textContent !== active}" class="inline-block mx-2 font-bold text-gray-400 hover:text-gray-200" href="#">2</a>
      <div :class="{'w-12': $refs.page2.textContent == active, 'w-5': $refs.page2.textContent !== active }" class="py-px w-5 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 transition-all duration-300 ease-in-out"></div>
      <a x-ref="page3" x-on:click.prevent="active = $refs.page3.textContent" :class="{'text-white': $refs.page3.textContent == active, 'text-gray-400': $refs.page3.textContent !== active}" class="inline-block mx-2 font-bold text-gray-400 hover:text-gray-200" href="#">3</a>
      <div :class="{'w-12': $refs.page3.textContent == active, 'w-5': $refs.page3.textContent !== active }" class="py-px w-5 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 transition-all duration-300 ease-in-out"></div>
      <a x-ref="page4" x-on:click.prevent="active = $refs.page4.textContent" :class="{'text-white': $refs.page4.textContent == active, 'text-gray-400': $refs.page4.textContent !== active}" class="inline-block mx-2 font-bold text-gray-400 hover:text-gray-200" href="#">4</a>
      <div :class="{'w-12': $refs.page4.textContent == active, 'w-5': $refs.page4.textContent !== active }" class="py-px w-5 bg-gradient-to-r from-yellow-500 via-green-300 to-blue-500 transition-all duration-300 ease-in-out"></div>
      <a x-ref="page5" x-on:click.prevent="active = $refs.page5.textContent" :class="{'text-white': $refs.page5.textContent == active, 'text-gray-400': $refs.page5.textContent !== active}" class="inline-block mx-2 font-bold text-gray-400 hover:text-gray-200" href="#">5</a>
    </div>
  </div>
</section>