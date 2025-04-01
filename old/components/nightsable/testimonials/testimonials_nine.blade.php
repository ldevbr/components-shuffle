<section x-data="{ showContent: false }" class="relative py-24 overflow-hidden">
  <div class="container px-4 mx-auto">
    <div class="mb-20 md:max-w-3xl text-center mx-auto">
      <span class="inline-block mb-4 text-sm text-green-400 font-medium tracking-tighter">Nightsable Card</span>
      <h2 class="font-heading text-7xl lg:text-8xl text-white tracking-tighter-xl">What people are saying</h2>
    </div>
    <div class="mb-20 md:max-w-5xl mx-auto">
      <div class="flex flex-wrap -m-8">
        <div class="w-full md:flex-1 p-8">
          <div class="flex-wrap -m-8">
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“GTIS Partners is a leading real estate investment firm in the Americas, headquartered in New York with offices in São Paulo, San Francisco, Los Angeles, Atlanta, Charlotte, Phoenix”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle.png" alt="">
                <p class="mb-1.5 font-light text-white">Emily Thompson</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div>
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“Equinox Capital stands as a prominent investment firm in the global market, headquartered in London and maintaining strategic offices in Dubai, Singapore, Sydney, New York, Tokyo, and Frankfurt”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle3.png" alt="">
                <p class="mb-1.5 font-light text-white">Olivia Harper</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div>
            <div :class="{ 'hidden': !showContent }" class="hidden w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“Pinnacle Holdings emerges as a key player in the technology investment landscape, based in Silicon Valley and extending its reach with offices in Austin, Seattle, Boston, London, Shanghai, and Mumbai.”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle4.png" alt="">
                <p class="mb-1.5 font-light text-white">Sophia Ramirez</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div>
          </div>
        </div>
        <div class="hidden md:block w-auto p-8">
          <div class="w-px h-full bg-gray-900"></div>
        </div>
        <div class="w-full md:flex-1 p-8">
          <div class="flex flex-wrap -m-8">
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“Summit Ventures, a distinguished venture capital firm, is based in Chicago, anchoring its influence with offices strategically positioned in Miami, Denver, Toronto, Seattle, Dallas, and London.”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle2.png" alt="">
                <p class="mb-1.5 font-light text-white">Adrian Rodriguez</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div>
            <div class="w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“Horizon Capital, a leading private equity firm, calls Hong Kong its home base, while fostering a global presence with offices in Singapore, Sydney, Mumbai, Tokyo, London, and New York.”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle4.png" alt="">
                <p class="mb-1.5 font-light text-white">Mia Patel</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div>
            <div: :class="{ 'hidden': !showContent }" class="hidden w-full p-8">
              <div class="max-w-xl mx-auto text-center">
                <img class="mb-8 mx-auto" src="nightsable-assets/logos/brands/slack-medium.svg" alt="">
                <h3 class="mb-8 text-2xl text-white tracking-tighter leading-tight">“Cascade Investments, a renowned asset management firm, proudly headquartered in Seattle, extends its footprint across major financial hubs, including London, Singapore, Toronto, Dubai, New York, and Hong Kong.”</h3>
                <img class="mb-3.5 mx-auto" src="nightsable-assets/images/testimonials/avatar-circle2.png" alt="">
                <p class="mb-1.5 font-light text-white">Lucas Bennett</p>
                <p class="text-white">Director of Media Operations, VICE Media</p>
              </div>
            </div:></div>
          </div>
        </div>
      </div>
    </div>
    <div :class="{ 'hidden': showContent }" class="flex flex-wrap justify-center">
      <div class="w-auto">
        <a x-on:click.prevent="showContent = true" class="inline-block px-16 py-4 text-white hover:text-black tracking-tighter hover:bg-green-400 border-2 border-white focus:border-green-400 focus:border-opacity-40 hover:border-green-400 focus:ring-4 focus:ring-green-400 focus:ring-opacity-40 rounded-full transition duration-300" href="#">See more</a>
      </div>
    </div>
  
</section>