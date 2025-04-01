<section class="relative py-20">
  <img class="hidden lg:block absolute top-0 left-0 mt-16" src="zeus-assets/icons/dots/blue-dot-left-bars.svg" alt="">
  <img class="hidden lg:block absolute bottom-0 right-0 mb-20" src="zeus-assets/icons/dots/yellow-dot-right-shield.svg" alt="">
  <div class="container px-4 mx-auto">
    <div class="max-w-md mx-auto py-6 lg:py-12 px-4 lg:px-8 bg-white border rounded-xl text-center">
      <span class="inline-block mb-4 text-xs text-blue-400 font-semibold">Sign Up</span>
      <h3 class="mb-12 text-3xl font-semibold font-heading">Create new account</h3>
      <form action="#">
        <div class="flex flex-wrap -mx-2">
          <div class="relative w-full lg:w-1/2 px-2 flex flex-wrap mb-6">
            <input class="relative mb-2 md:mb-0 w-full py-4 pl-4 text-sm border rounded" type="text" placeholder="John">
            <span class="absolute top-0 left-0 ml-4 -mt-2 px-1 inline-block bg-white text-gray-500 text-xs">First name</span>
          </div>
          <div class="relative w-full lg:w-1/2 px-2 flex flex-wrap mb-6">
            <input class="relative mb-2 md:mb-0 w-full py-4 pl-4 text-sm border rounded" type="text" placeholder="Smith">
            <span class="absolute top-0 left-0 ml-4 -mt-2 px-1 inline-block bg-white text-gray-500 text-xs">Last name</span>
          </div>
        </div>
        <div class="relative flex flex-wrap mb-6">
          <input class="relative mb-2 md:mb-0 w-full py-4 pl-4 text-sm border rounded" type="email" placeholder="e.g hello@shuffle.dev">
          <span class="absolute top-0 left-0 ml-4 -mt-2 px-1 inline-block bg-white text-gray-500 text-xs">Email address</span>
        </div>
        <div class="relative flex flex-wrap mb-6">
          <input class="relative mb-2 md:mb-0 w-full py-4 pl-4 text-sm border rounded" type="password" placeholder="********">
          <span class="absolute top-0 left-0 ml-4 -mt-2 px-1 inline-block bg-white text-gray-500 text-xs">Password</span>
        </div>
        <label class="inline-flex mb-10 text-left">
          <input class="mr-2" type="checkbox" name="terms" value="1">
          <span class="-mt-1 inline-block text-sm text-gray-500">By signing up, you agree to our <a class="text-red-400 hover:underline" href="#">Terms, Data Policy</a> and <a class="text-red-400 hover:underline" href="#">Cookies Policy</a>.</span>
        </label>
        <button class="w-full inline-block py-4 mb-4 text-sm text-white font-medium leading-normal bg-red-400 hover:bg-red-300 rounded transition duration-200">Sign up</button>
      </form>
      <p class="text-sm text-gray-500">
        <span>Already have an account?</span>
        <a class="text-red-400 font-semibold hover:underline" href="#">Sign in</a>
      </p>
    </div>
  </div>
</section>