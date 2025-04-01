<section class="py-12 bg-gray-50" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="container px-4 mx-auto">
    <div class="relative max-w-md mx-auto p-8 bg-white rounded-md">
      <button x-on:click="open = false" class="absolute top-0 right-0 m-7">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
          <path d="M1 1L8 8M15 15L8 8M8 8L15 1L1 15" stroke="#2B3031" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>
      <h2 class="font-heading text-2xl font-medium mb-4">Sign up to our newsletter</h2>
      <p class="leading-7 mb-6">Lorem ipsum dolor sit amet, consectetur adipiscing elit.</p>
      <form action="">
        <div class="mb-6">
          <input class="block w-full p-4 font-heading text-gray-300 placeholder-gray-300 bg-gray-50 rounded outline-none" type="email" placeholder="Type your e-mail">
        </div>
        <a class="inline-block w-full py-4 px-6 text-center font-heading font-medium text-base text-white bg-green-500 hover:bg-green-600 border border-green-500 hover:border-green-600 rounded-sm transition duration-200" href="#">Sign in</a>
      </form>
    </div>
  </div>
</section>