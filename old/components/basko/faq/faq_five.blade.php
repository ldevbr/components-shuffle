<section class="py-24 lg:pt-32 lg:pb-36 bg-white overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl text-center mx-auto">
      <h2 class="font-heading mb-16 text-6xl tracking-tighter">Common Questions</h2>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap pb-12">
        <div class="w-full">
          <div class="cursor-pointer relative z-50 block p-8 bg-white border border-gray-300 hover:border-gray-400 rounded-xl transition duration-200" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <h3 class="text-xl font-semibold tracking-tight">Can I switch plans?</h3>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
            </div>
          </div>
        </div>
        <div class="w-full -mt-3">
          <div class="cursor-pointer relative z-40 block p-8 pt-11 bg-white border border-gray-300 hover:border-gray-400 rounded-xl transition duration-200" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <h3 class="text-xl font-semibold tracking-tight">Is there an education discount?</h3>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
            </div>
          </div>
        </div>
        <div class="w-full -mt-3">
          <div class="cursor-pointer relative z-30 block p-8 pt-11 bg-white border border-gray-300 hover:border-gray-400 rounded-xl transition duration-200" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <h3 class="text-xl font-semibold tracking-tight">How are payments processed?</h3>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
            </div>
          </div>
        </div>
        <div class="w-full -mt-3">
          <div class="cursor-pointer relative z-20 block p-8 pt-11 bg-white border border-gray-300 hover:border-gray-400 rounded-xl transition duration-200" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <h3 class="text-xl font-semibold tracking-tight">How do I get support?</h3>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
            </div>
          </div>
        </div>
        <div class="w-full -mt-3">
          <div class="cursor-pointer relative z-10 block p-8 pt-11 bg-white border border-gray-300 hover:border-gray-400 rounded-xl transition duration-200" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
            <h3 class="text-xl font-semibold tracking-tight">Do I need to upgrade?</h3>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <p class="mt-6 tracking-tight">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.</p>
            </div>
          </div>
        </div>
      </div>
      <p class="text-gray-600 text-center">
        <span>If you have any further questions reach out to our team</span>
        <a class="text-indigo-500 hover:text-indigo-600" href="#">support@mail.com</a>
      </p>
    </div>
  </div>
</section>