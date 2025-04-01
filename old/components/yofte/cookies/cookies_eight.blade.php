<div class="fixed bottom-0 inset-x-0 z-50 p-8" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="relative flex flex-wrap items-center pl-12 pr-8 py-6 bg-orange-300">
      <div class="absolute top-0 -mt-2 w-6 h-6 bg-orange-300 transform rotate-45"></div>
      <div class="max-w-4xl mb-6">
        <h5 class="mb-2 text-xl text-white font-bold font-heading">Cookies settings</h5>
        <p class="text-gray-50">By clicking Accept, you agree to the storing of cookies on your device to enhance site navigation. Etiam commodo ipsum et imperdiet imperdiet. Fusce pellentesque, lacus.</p>
      </div>
      <div>
        <a class="inline-flex mb-4 md:mb-0 mr-6 items-center text-white underline" href="#">
          <span class="mr-2">More</span>
          <svg width="27" height="15" viewBox="0 0 27 15" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M26.0871 7.41489L19.3999 14.102L18.564 13.2661L24.2439 7.58625L0.592385 7.59043L0.592385 6.41183L24.2439 6.40765L18.982 1.14571L19.8179 0.309822L26.0871 6.579C26.3179 6.80984 26.3179 7.18406 26.0871 7.41489Z" fill="white"></path>
          </svg>
        </a>
        <a x-on:click.prevent="open=false" class="inline-block bg-blue-900 hover:bg-blue-800 text-white font-bold font-heading py-4 px-8 rounded-md uppercase transition duration-200" href="#">Accept</a>
      </div>
    </div>
  </div>
</div>