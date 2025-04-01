<section x-data="{ active: 1, inc: 5, min: 5, max: 25 }" class="py-3">
  <div class="container px-4 mx-auto">
    <div class="px-5 py-4">
      <div class="flex flex-wrap items-center justify-between -m-2">
        <div class="w-full sm:w-auto p-2">
          <p class="text-sm font-medium text-gray-400">
            <span>Showing</span>
            <span class="text-gray-200">1</span>
            <span>to</span>
            <span class="text-gray-200">10</span>
            <span>of 20 results</span>
          </p>
        </div>
        <div class="w-full sm:w-auto p-2">
          <div class="flex h-8">
            <a x-on:click.prevent="inc > min ? inc -= 5 : min" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-gray-400 hover:text-gray-300 rounded-l-lg" href="#">
              <svg width="4" height="6" viewBox="0 0 4 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M1.6454 2.99997L3.4154 1.22997C3.50852 1.13629 3.5608 1.00957 3.5608 0.877474C3.5608 0.745381 3.50852 0.618656 3.4154 0.524974C3.36892 0.47811 3.31362 0.440913 3.25269 0.415529C3.19176 0.390144 3.12641 0.377075 3.0604 0.377075C2.99439 0.377075 2.92904 0.390144 2.86811 0.415529C2.80718 0.440913 2.75188 0.47811 2.7054 0.524974L0.585399 2.64497C0.538535 2.69146 0.501338 2.74676 0.475954 2.80769C0.450569 2.86862 0.4375 2.93397 0.4375 2.99997C0.4375 3.06598 0.450569 3.13133 0.475954 3.19226C0.501338 3.25319 0.538535 3.30849 0.585399 3.35497L2.7054 5.49997C2.75212 5.54631 2.80753 5.58298 2.86845 5.60786C2.92936 5.63274 2.9946 5.64536 3.0604 5.64497C3.1262 5.64536 3.19143 5.63274 3.25235 5.60786C3.31327 5.58298 3.36868 5.54631 3.4154 5.49997C3.50852 5.40629 3.5608 5.27957 3.5608 5.14747C3.5608 5.01538 3.50852 4.88866 3.4154 4.79497L1.6454 2.99997Z" fill="currentColor"></path>
              </svg>
            </a>
            <a x-text="inc - 4" x-on:click.prevent="active = inc - 4" :class="{'text-gray-100': active == inc - 4, 'text-gray-400': active !== inc - 4 }" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-sm text-gray-100 font-semibold" href="#">1</a>
            <a x-text="inc - 3" x-on:click.prevent="active = inc - 3" :class="{'text-gray-100': active == inc - 3, 'text-gray-400': active !== inc - 3 }" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-sm text-gray-400 hover:text-gray-300 font-semibold" href="#">2</a>
            <a x-text="inc - 2" x-on:click.prevent="active = inc - 2" :class="{'text-gray-100': active == inc - 2, 'text-gray-400': active !== inc - 2 }" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-sm text-gray-400 hover:text-gray-300 font-semibold" href="#">3</a>
            <a x-text="inc - 1" x-on:click.prevent="active = inc - 1" :class="{'text-gray-100': active == inc - 1, 'text-gray-400': active !== inc - 1 }" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-sm text-gray-400 hover:text-gray-300 font-semibold" href="#">4</a>
            <a x-text="inc" x-on:click.prevent="active = inc" :class="{'text-gray-100': active == inc, 'text-gray-400': active !== inc }" class="inline-flex items-center justify-center w-8 bg-gray-500 border-r border-gray-400 border-opacity-20 text-sm text-gray-400 hover:text-gray-300 font-semibold" href="#">5</a>
            <a x-on:click.prevent="inc < max ? inc += 5 : max" class="inline-flex items-center justify-center w-8 bg-gray-500 text-gray-400 hover:text-gray-300 rounded-r-lg" href="#">
              <svg width="4" height="6" viewBox="0 0 4 6" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M2.3546 3.00003L0.584601 4.77003C0.491475 4.86371 0.439205 4.99043 0.439205 5.12253C0.439205 5.25462 0.491475 5.38134 0.584601 5.47503C0.631083 5.52189 0.686383 5.55909 0.747313 5.58447C0.808242 5.60986 0.873595 5.62293 0.939601 5.62293C1.00561 5.62293 1.07096 5.60986 1.13189 5.58447C1.19282 5.55909 1.24812 5.52189 1.2946 5.47503L3.4146 3.35503C3.46146 3.30854 3.49866 3.25324 3.52405 3.19231C3.54943 3.13138 3.5625 3.06603 3.5625 3.00003C3.5625 2.93402 3.54943 2.86867 3.52405 2.80774C3.49866 2.74681 3.46146 2.69151 3.4146 2.64503L1.2946 0.500026C1.24788 0.453685 1.19247 0.417023 1.13155 0.392141C1.07063 0.367258 1.0054 0.354645 0.9396 0.355026C0.873797 0.354645 0.808566 0.367258 0.747647 0.392141C0.686728 0.417023 0.631321 0.453686 0.5846 0.500026C0.491475 0.593707 0.439204 0.720433 0.439204 0.852526C0.439204 0.984619 0.491475 1.11134 0.584601 1.20503L2.3546 3.00003Z" fill="currentColor"></path>
              </svg>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>