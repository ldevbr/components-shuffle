<section x-data="{ showContent: false }" class="py-24 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 text-center">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading mb-8 text-7xl lg:text-8xl text-white tracking-8xl mx-auto">Why Nightsable Card?</h2>
      <p class="text-gray-300 md:max-w-md mx-auto">Nightsable is a strategic branding agency focused on brand creation, rebrands, and brand</p>
    </div>
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <h3 class="mb-8 text-7xl lg:text-8xl xl:text-10xl text-green-400 tracking-8xl">80%</h3>
        <p class="mb-16 lg:mb-32 text-2xl text-white tracking-2xl">People believe the content they find and create on TikTok is more unique compared to other platforms they interact with.</p>
        <a :class="{ 'hidden': showContent }" x-on:click.prevent="showContent = true" class="inline-block px-8 py-4 font-medium tracking-tighter bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">See more</a>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-6">
          <div class="w-full p-6">
            <div class="md:max-w-md">
              <h3 class="mb-8 text-6xl text-green-400 tracking-6xl">80%</h3>
              <p class="pb-12 text-white">In 2020, Nightsable Card was the most downloaded app. It only continues to grow in popularity around the world when compared to other social apps.</p>
              <div class="h-px w-1/3 bg-gray-900"></div>
            </div>
          </div>
          <div class="w-full p-6">
            <div class="md:max-w-md">
              <h3 class="mb-8 text-6xl text-green-400 tracking-6xl">$1.5+</h3>
              <p class="pb-12 text-white">Nightsable Card is one of the fastest growing social platforms and operates in 40+ countries, making the potential for growth even more exciting.</p>
              <div class="h-px w-1/3 bg-gray-900"></div>
            </div>
          </div>
          <div :class="{ 'hidden': !showContent }" class="hidden w-full p-6">
            <div class="md:max-w-md">
              <h3 class="mb-8 text-6xl text-green-400 tracking-6xl">80%</h3>
              <p class="pb-12 text-white">In 2020, Nightsable Card was the most downloaded app. It only continues to grow in popularity around the world when compared to other social apps.</p>
              <div class="h-px w-1/3 bg-gray-900"></div>
            </div>
          </div>
          <div :class="{ 'hidden': !showContent }" class="hidden w-full p-6">
            <div class="md:max-w-md">
              <h3 class="mb-8 text-6xl text-green-400 tracking-6xl">$1.5+</h3>
              <p class="text-white">Nightsable Card is one of the fastest growing social platforms and operates in 40+ countries, making the potential for growth even more exciting.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>