<section x-data="{ active: 0 }" class="py-20 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-4xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading text-7xl lg:text-8xl text-white tracking-tighter-xl">Billing infrastucture that keeps up with your business</h2>
    </div>
    <div class="flex flex-wrap -m-8">
      <div class="w-full md:w-1/2 p-8">
        <div class="flex flex-wrap -m-1.5">
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div x-on:click.prevent="active = 0" :class="{'bg-gradient-radial-dark': active === 0}" class="px-10 py-12 bg-gradient-radial-dark cursor-pointer rounded-5xl">
                <h3 class="mb-6 text-3xl text-white tracking-tighter-xl">It is a long established fact that a reader will</h3>
                <p class="text-white text-opacity-60">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.</p>
              </div>
            </div>
          </div>
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div x-on:click.prevent="active = 1" :class="{'bg-gradient-radial-dark': active === 1}" class="px-10 py-12 cursor-pointer rounded-5xl">
                <h3 class="mb-6 text-3xl text-white tracking-tighter-xl">The Art of Attention: Decoding Reader Engagement</h3>
                <p class="text-white text-opacity-60">Dive into the world where reader attention and content layout collide. Explore the nuanced art of captivating audiences while dissecting how established design principles can either hold a reader's gaze or lead them astray.</p>
              </div>
            </div>
          </div>
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div x-on:click.prevent="active = 2" :class="{'bg-gradient-radial-dark': active === 2}" class="px-10 py-12 cursor-pointer rounded-5xl">
                <h3 class="mb-6 text-3xl text-white tracking-tighter-xl">Visual Symphony: Orchestrating Reader Focus</h3>
                <p class="text-white text-opacity-60">Take a deep dive into the symphony of visuals and text, where the conductor is the page layout. Delve into the established principles that govern how readers navigate through content.</p>
              </div>
            </div>
          </div>
          <div class="w-full p-1.5">
            <div class="md:max-w-md">
              <div x-on:click.prevent="active = 3" :class="{'bg-gradient-radial-dark': active === 3}" class="px-10 py-12 cursor-pointer rounded-5xl">
                <h3 class="mb-6 text-3xl text-white tracking-tighter-xl">In the Reader's Lens: Navigating Distraction Terrain</h3>
                <p class="text-white text-opacity-60">Step into the shoes of the reader and explore how the interplay between readable content and layout impacts their experience.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="w-full md:w-1/2 p-8">
        <img :class="{ 'hidden': active !== 0 }" class="mx-auto md:mr-0" src="nightsable-assets/images/features/dashboard3.png" alt="">
        <img :class="{ 'hidden': active !== 1 }" class="hidden mx-auto md:mr-0" src="nightsable-assets/images/features/dashboard2.png" alt="">
        <img :class="{ 'hidden': active !== 2 }" class="hidden mx-auto md:mr-0" src="nightsable-assets/images/features/dashboard3.png" alt="">
        <img :class="{ 'hidden': active !== 3 }" class="hidden mx-auto md:mr-0" src="nightsable-assets/images/features/dashboard2.png" alt="">
      </div>
    </div>
  </div>
</section>