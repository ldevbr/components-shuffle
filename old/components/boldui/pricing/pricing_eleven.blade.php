<section class="relative py-24 bg-black overflow-hidden" x-data="{ pricing: 'monthly' }">
  <img class="absolute top-0 left-1/2 transform -translate-x-1/2" src="boldui-assets/elements/shadow-blue-full.svg" alt="">
  <div class="absolute top-0 right-0 mt-80 sm:mt-40 md:mt-0 clip-path-2 transform rotate-45">
    <img class="transform -rotate-45 w-full h-full" src="boldui-assets/images/placeholder5.png" alt="">
  </div>
  <div class="relative container mx-auto px-4">
    <div class="max-w-xl">
      <h2 class="mb-8 text-3xl text-white uppercase font-heading">Increase your brand's regular profit</h2>
      <div class="mb-2">
        <div class="inline-block py-2 pl-4 pr-6 rounded-full text-white" :class="{ 'bg-blue-500': pricing=='lifetime', 'border bg-black': pricing!='lifetime' }">
          <label for="">
            <input class="mr-4" type="radio" value="lifetime" x-model="pricing">
            <span class="text-sm font-heading">150$ / lifetime license</span>
          </label>
        </div>
      </div>
      <div class="mb-16">
        <div class="inline-block py-2 pl-4 pr-6 rounded-full text-white" :class="{ 'bg-blue-500': pricing=='monthly', 'border bg-black': pricing!='monthly' }">
          <label for="">
            <input class="mr-4" type="radio" value="monthly" x-model="pricing">
            <span class="text-sm font-heading">80$ / monthly license</span>
          </label>
        </div>
      </div>
      <div class="py-12 px-6 md:px-16 border backdrop-filter backdrop-blur-md">
        <span class="text-lg font-semibold text-blue-400">Lorem ipsum</span>
        <h2 class="mb-6 mt-2 text-2xl text-white font-heading">Finish your payment</h2>
        <input class="w-full mb-4 py-4 px-6 bg-black rounded-full border text-white font-bold outline-none placeholder-white" type="email" placeholder="Type your e-mail">
        <input class="w-full mb-6 py-4 px-6 bg-black rounded-full border text-white font-bold outline-none placeholder-white" type="password" placeholder="Enter password">
        <label class="block mb-6" for="">
          <input type="checkbox">
          <span class="text-sm text-white">
            <span>By signing up, you agree to our</span>
            <a class="text-blue-200 hover:underline" href="#">Terms, Data Policy and Cookies Policy.</a>
          </span>
        </label>
        <a class="inline-flex w-full md:w-auto items-center justify-center py-4 px-6 rounded-full bg-yellow-300 hover:bg-yellow-400 transform duration-200" href="#">
          <svg class="text-black mr-3" width="16" height="9" viewBox="0 0 16 9" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12.01 3.16553H0V5.24886H12.01V8.37386L16 4.20719L12.01 0.0405273V3.16553Z" fill="currentColor"></path>
          </svg>
          <span class="text-sm font-medium font-heading">Try demo</span>
        </a>
      </div>
    </div>
  </div>
</section>