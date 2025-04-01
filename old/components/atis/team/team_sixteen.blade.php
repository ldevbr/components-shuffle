<section x-data="{ current: 0 }">
  <div class="skew skew-top mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 10 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-top ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 10 10 0 10 10"></polygon>
    </svg>
  </div>
  <div class="py-20 bg-gray-50 radius-for-skewed">
    <div class="container mx-auto px-4">
      <div class="flex flex-wrap items-center -mx-3">
        <div class="w-full lg:w-1/3 px-3 mb-8 lg:mb-0">
          <ul class="flex flex-wrap flex-row lg:flex-col justify-center lg:justify-start space-x-6 lg:space-x-0">
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-900" :class="{'text-gray-900': current == 0, 'text-gray-300 hover:text-gray-400': current != 0}" x-on:click="current = 0">Danny Bailey</button>
            </li>
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-300 hover:text-gray-400" :class="{'text-gray-900': current == 1, 'text-gray-300 hover:text-gray-400': current != 1}" x-on:click="current = 1">Ian Brown</button>
            </li>
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-300 hover:text-gray-400" :class="{'text-gray-900': current == 2, 'text-gray-300 hover:text-gray-400': current != 2}" x-on:click="current = 2">Daisy Carter</button>
            </li>
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-300 hover:text-gray-400" :class="{'text-gray-900': current == 3, 'text-gray-300 hover:text-gray-400': current != 3}" x-on:click="current = 3">Dennis Robertson</button>
            </li>
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-300 hover:text-gray-400" :class="{'text-gray-900': current == 4, 'text-gray-300 hover:text-gray-400': current != 4}" x-on:click="current = 4">Alice Bradley</button>
            </li>
            <li>
              <button class="text-2xl lg:text-4xl mb-4 font-bold text-gray-300 hover:text-gray-400" :class="{'text-gray-900': current == 5, 'text-gray-300 hover:text-gray-400': current != 5}" x-on:click="current = 5">Sahra Ortiz</button>
            </li>
          </ul>
        </div>
        <div class="w-full lg:w-2/3 px-3">
          <div class="flex p-6 flex-wrap bg-white rounded-lg shadow">
            <div class="w-full lg:w-1/2 lg:pr-3">
              <img class="h-80 lg:h-auto w-full lg:w-auto object-cover rounded-lg" src="https://images.unsplash.com/photo-1484588168347-9d835bb09939?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=600&amp;q=80" alt="">
            </div>
            <div class="w-full lg:w-1/2 lg:pl-3 lg:mt-6 order-first lg:order-last">
                <div :class="{'block': current == 0, 'hidden': current != 0 }">
                    <h4 class="text-2xl font-bold font-heading">Danny Bailey</h4>
                    <p class="mb-6 text-gray-500">Data Analyst</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
                <div :class="{'block': current == 1, 'hidden': current != 1 }" class="hidden">
                    <h4 class="text-2xl font-bold font-heading">Ian Brown</h4>
                    <p class="mb-6 text-gray-500">UX Designer</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
                <div :class="{'block': current == 2, 'hidden': current != 2 }" class="hidden">
                    <h4 class="text-2xl font-bold font-heading">Daisy Carter</h4>
                    <p class="mb-6 text-gray-500">Project Manager</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
                <div :class="{'block': current == 3, 'hidden': current != 3 }" class="hidden">
                    <h4 class="text-2xl font-bold font-heading">Dennis Robertson</h4>
                    <p class="mb-6 text-gray-500">Frontend Developer</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
                <div :class="{'block': current == 4, 'hidden': current != 4 }" class="hidden">
                    <h4 class="text-2xl font-bold font-heading">Alice Bradley</h4>
                    <p class="mb-6 text-gray-500">Backend Developer</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
                <div :class="{'block': current == 5, 'hidden': current != 5 }" class="hidden">
                    <h4 class="text-2xl font-bold font-heading">Sahra Ortiz</h4>
                    <p class="mb-6 text-gray-500">DevOps Engineer</p>
                    <p class="mb-6 text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed vitae felis at ante bibendum mollis et et mauris.</p>
                    <p class="mb-6 text-gray-500 leading-loose">Quisque id sagittis turpis. Nulla sollicitudin rutrum eros eu dictum. Integer sit amet erat sit amet lectus lacinia mattis. Donec est tortor, fermentum at urna a, accumsan suscipit sem.</p>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="skew skew-bottom mr-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 0 10"></polygon>
    </svg>
  </div>
  <div class="skew skew-bottom ml-for-radius">
    <svg class="h-8 md:h-12 lg:h-20 w-full text-gray-50" viewBox="0 0 10 10" preserveAspectRatio="none">
      <polygon fill="currentColor" points="0 0 10 0 10 10"></polygon>
    </svg>
  </div>
</section>