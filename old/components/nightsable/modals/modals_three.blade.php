<section x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-40 fixed top-0 left-0 flex items-center justify-center w-full h-full bg-black bg-opacity-30">
  <div class="p-4 max-w-xl w-full">
    <div class="relative p-6 py-11 bg-blueGray-900 bg-opacity-30 rounded-5xl">
      <img class="mb-8 mx-auto" src="nightsable-assets/logos/logo.svg" alt="">
      <h3 class="mb-4 text-3xl font-medium text-white text-center tracking-3xl">Sign in</h3>
      <p class="mb-10 text-white text-center max-w-sm mx-auto">Nightsable is a strategic branding agency focused on brand creation, rebrands, and brand</p>
      <div class="flex flex-wrap -m-2">
        <div class="w-full p-2">
          <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
            <span class="absolute top-2.5 left-6 inline-block text-xs text-gray-300">Enter your e-mail</span>
            <input class="px-6 pt-6 pb-2.5 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="text" placeholder="Email">
          </div>
        </div>
        <div class="w-full p-2">
          <div class="relative border border-gray-900 focus-within:border-white overflow-hidden rounded-2xl">
            <span class="absolute top-2.5 left-6 inline-block text-xs text-gray-300">Password</span>
            <input class="px-6 pt-6 pb-2.5 text-gray-300 w-full placeholder-gray-300 outline-none bg-transparent" type="password" placeholder="Password">
          </div>
        </div>
        <div class="w-full p-2">
          <div class="flex flex-wrap pt-2 -m-3">
            <div class="w-full p-3"><a class="block px-14 py-4 text-center font-medium tracking-2xl border-2 border-green-400 bg-green-400 hover:bg-green-500 text-black focus:ring-4 focus:ring-green-500 focus:ring-opacity-40 rounded-full transition duration-300" href="#">Log in</a></div>
            <div class="w-full p-3"><a class="block text-sm text-gray-300 text-center font-medium tracking-2xl" href="#">Forgot password?</a></div>
          </div>
        </div>
      </div>
      <a x-on:click.prevent="modal = false" class="absolute top-6 right-6" href="#">
        <img src="nightsable-assets/images/modals/close-icon.png">
      </a>
    </div>
  </div>
</section>