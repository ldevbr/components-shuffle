<section class="relative py-10 lg:h-screen bg-gray-900">
  <div class="hidden lg:flex items-center absolute inset-0 w-2/5 bg-gray-800">
    <img class="mx-auto" src="atis-assets/illustrations/technical-support-little-dark-green.png" alt="">
  </div>
  <div class="lg:absolute inset-0 flex justify-center items-center ml-auto w-full lg:w-3/5 bg-gray-900">
    <div class="container mx-auto px-4">
      <div class="max-w-md mx-auto py-10">
        <h3 class="mb-6 text-2xl">Got any question? Let’s talk about it.</h3>
        <form action="">
          <div class="mb-4 text-sm">
            <span class="mr-4 font-semibold text-gray-500">Department:</span>
            <label class="mr-4">
              <input class="mr-1" type="radio" name="department" value="1" checked="">
              <span class="text-gray-500">Support</span>
            </label>
            <label>
              <input class="mr-1" type="radio" name="department" value="2">
              <span class="text-gray-500">Sales</span>
            </label>
          </div>
          <div class="mb-4">
            <input class="w-full p-4 text-xs font-semibold leading-none bg-gray-800 rounded outline-none" type="text" placeholder="Subject">
          </div>
          <div class="mb-4">
            <input class="w-full p-4 text-xs font-semibold leading-none bg-gray-800 rounded outline-none" type="text" placeholder="Name">
          </div>
          <div class="mb-4">
            <input class="w-full p-4 text-xs font-semibold leading-none bg-gray-800 rounded outline-none" type="email" placeholder="name@example.com">
          </div>
          <div class="mb-4"><textarea class="w-full h-24 p-4 text-xs font-semibold leading-none resize-none bg-gray-800 rounded outline-none" type="text" placeholder="Message..."></textarea></div>
          <div class="mb-4">
            <label class="flex px-2 bg-gray-800 rounded">
              <input class="hidden" type="file" placeholder="Choose file.." name="Choose file">
              <div class="my-1 ml-auto px-4 py-3 text-xs text-white font-semibold leading-none bg-gray-500 hover:bg-gray-600 rounded cursor-pointer transition duration-200">Browse</div>
            </label>
          </div>
          <div class="flex justify-between items-center">
            <label>
              <input class="mr-1" type="checkbox" name="terms" value="1">
              <span class="text-sm font-semibold text-gray-500">I agree to terms and conditions.</span>
            </label>
            <button class="inline-block py-2 px-6 rounded-l-xl rounded-t-xl bg-green-600 hover:bg-green-700 text-gray-50 font-bold leading-loose">Get Started</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>