<section class="py-20 2xl:py-40">
  <div class="container px-4 mx-auto">
    <div class="mb-8 text-center">
      <span class="text-lg font-bold text-blue-500">Hey! Have any questions?</span>
      <h2 class="mt-8 mb-20 text-7xl font-bold font-heading">FAQ's</h2>
    </div>
  </div>
  <div class="max-w-4xl mx-auto pt-20 border-t border-gray-50">
    <ul>
      <li class="px-4 lg:px-12 py-5 border-b border-gray-50">
        <button class="flex w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
          <div class="w-auto mr-8">
            <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">1</span>
          </div>
          <div class="w-full mt-3">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-bold" :class="{ 'text-blue-500': accordion }">How should I develop my workflow over time?</h3>
              <span class="ml-4">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-10 mb-6 max-w-xl border-l-2 border-gray-50 pl-4 lg:pl-10">
                  <p class="mb-8 text-lg">The point of using Lorem Ipsum is that it has a more-or-less normal. Vestibulum lectus ex, molestie id erat at, consectetur.</p>
                  <p class="text-gray-300">Etiam finibus nibh enim, et tempus sem imperdiet eget. Ut blandit, nulla quis tincidunt dignissim, ipsum diam efficitur est, et iaculis dui ante eu enim.</p>
                </div>
            </div>
          </div>
        </button>
      </li>
      <li class="px-4 lg:px-12 py-5 border-b border-gray-50">
        <button class="flex w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
          <div class="w-auto mr-8">
            <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">2</span>
          </div>
          <div class="w-full mt-3">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-bold" :class="{ 'text-blue-500': accordion }">Can I pay by card?</h3>
              <span class="ml-4">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-10 mb-6 max-w-xl border-l-2 border-gray-50 pl-10">
                  <p class="text-lg">The point of using Lorem Ipsum is that it has a more-or-less normal. Vestibulum lectus ex, molestie id erat at, consectetur.</p>
                </div>
            </div>
          </div>
        </button>
      </li>
      <li class="px-4 lg:px-12 py-5 border-b border-gray-50">
        <button class="flex w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
          <div class="w-auto mr-8">
            <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">3</span>
          </div>
          <div class="w-full mt-3">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-bold" :class="{ 'text-blue-500': accordion }">How often should the app be updated?</h3>
              <span class="ml-4">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-10 mb-6 max-w-xl border-l-2 border-gray-50 pl-4 lg:pl-10">
                  <p class="text-lg">The point of using Lorem Ipsum is that it has a more-or-less normal. Vestibulum lectus ex, molestie id erat at, consectetur.</p>
                </div>
            </div>
          </div>
        </button>
      </li>
      <li class="px-4 lg:px-12 py-5 border-b border-gray-50">
        <button class="flex w-full text-left" x-data="{ accordion: false }" x-on:click="accordion = !accordion">
          <div class="w-auto mr-8">
            <span class="flex items-center justify-center w-12 h-12 text-lg font-bold rounded-full" :class="{ 'bg-blue-500 text-white': accordion, 'bg-blue-50': !accordion }">4</span>
          </div>
          <div class="w-full mt-3">
            <div class="flex items-center justify-between">
              <h3 class="text-xl font-bold" :class="{ 'text-blue-500': accordion }">Are Zospace apps free?</h3>
              <span class="ml-4">
                <span :class="{'rotate-180': accordion, 'rotate-0': !accordion }" class="inline-block transform">
                    <svg class="w-4 h-4" width="18" height="10" viewBox="0 0 18 10" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M16.0185 0.999999C16.2905 0.732 16.7275 0.732 16.9975 0.999999C17.2675 1.268 17.2685 1.701 16.9975 1.969L9.0895 9.799C8.8195 10.067 8.3825 10.067 8.1105 9.799L0.2025 1.969C-0.0675004 1.701 -0.0675004 1.268 0.2025 1C0.4735 0.732 0.9115 0.732 1.1815 1L8.6005 8.141L16.0185 0.999999Z" fill="#1F40FF"></path>
                    </svg>
                </span>
              </span>
            </div>
            <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
                <div class="mt-10 mb-6 max-w-xl border-l-2 border-gray-50 pl-4 lg:pl-10">
                  <p class="text-lg">The point of using Lorem Ipsum is that it has a more-or-less normal. Vestibulum lectus ex, molestie id erat at, consectetur.</p>
                </div>
            </div>
          </div>
        </button>
      </li>
    </ul>
  </div>
</section>