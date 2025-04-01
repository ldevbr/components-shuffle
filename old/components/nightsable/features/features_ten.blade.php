<section x-data="{ active: 'introduction' }" class="relative py-24 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-12 md:max-w-4xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading text-7xl lg:text-8xl text-white tracking-tighter-xl">Billing infrastucture that keeps up with your business</h2>
    </div>
    <ul class="mb-20 flex flex-wrap justify-center">
      <li><a x-on:click.prevent="active = 'introduction'" :class="{'text-green-400 border-green-400': active === 'introduction', 'text-gray-300 border-transparent': active !== 'introduction'}" class="inline-block px-5 py-5 font-medium text-green-300 tracking-tighter border border-green-400 rounded-full transition duration-200" href="#">Introduction</a></li>
      <li><a x-on:click.prevent="active = 'aggregation'" :class="{'text-green-400 border-green-400': active === 'aggregation', 'text-gray-300 border-transparent': active !== 'aggregation'}" class="inline-block px-5 py-5 font-medium text-gray-300 tracking-tighter border border-transparent rounded-full transition duration-200" href="#">Aggregation</a></li>
      <li><a x-on:click.prevent="active = 'pricing'" :class="{'text-green-400 border-green-400': active === 'pricing', 'text-gray-300 border-transparent': active !== 'pricing'}" class="inline-block px-5 py-5 font-medium text-gray-300 tracking-tighter border border-transparent rounded-full transition duration-200" href="#">Pricing &amp; Credits</a></li>
      <li><a x-on:click.prevent="active = 'integrations'" :class="{'text-green-400 border-green-400': active === 'integrations', 'text-gray-300 border-transparent': active !== 'integrations'}" class="inline-block px-5 py-5 font-medium text-gray-300 tracking-tighter border border-transparent rounded-full transition duration-200" href="#">Integrations</a></li>
      <li><a x-on:click.prevent="active = 'api'" :class="{'text-green-400 border-green-400': active === 'api', 'text-gray-300 border-transparent': active !== 'api'}" class="inline-block px-5 py-5 font-medium text-gray-300 tracking-tighter border border-transparent rounded-full transition duration-200" href="#">API &amp; Webhooks</a></li>
    </ul>
    <img :class="{ 'hidden': active != 'introduction' }" class="mx-auto" src="nightsable-assets/images/features/dashboard2.png" alt="">
    <img :class="{ 'hidden': active != 'aggregation' }" class="hidden mx-auto" src="nightsable-assets/images/features/dashboard3.png" alt="">
    <img :class="{ 'hidden': active != 'pricing' }" class="hidden mx-auto" src="nightsable-assets/images/features/dashboard2.png" alt="">
    <img :class="{ 'hidden': active != 'integrations' }" class="hidden mx-auto" src="nightsable-assets/images/features/dashboard3.png" alt="">
    <img :class="{ 'hidden': active != 'api' }" class="hidden mx-auto" src="nightsable-assets/images/features/dashboard2.png" alt="">
  </div>
</section>