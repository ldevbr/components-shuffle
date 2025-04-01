<section class="py-20" x-data="{ pricing: 'lifetime' }">
  <div class="container px-4 mx-auto">
    <div class="max-w-3xl mx-auto text-center">
      <span class="text-sm text-gray-200 uppercase">Lorem Ipsum</span>
      <h2 class="mt-2 mb-4 text-4xl lg:text-5xl font-bold font-heading">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
      <p class="mb-6 text-lg text-gray-500 leading-loose">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
      <div class="flex flex-wrap justify-center mb-10">
        <label class="flex items-center mr-8 mb-2">
          <input type="radio" name="license" value="lifetime" x-model="pricing">
          <span class="mx-2 font-semibold text-gray-500" :class="{ 'text-gray-500': pricing == 'lifetime', 'text-gray-200': pricing != 'lifetime' }">Lifetime license</span>
          <span class="inline-flex py-1 px-3 items-center justify-center text-sm bg-gray-50 text-gray-500 font-semibold rounded">$150</span>
        </label>
        <label class="flex items-center mb-2">
          <input type="radio" name="license" value="monthly" x-model="pricing">
          <span class="mx-2 font-semibold text-gray-200" :class="{ 'text-gray-500': pricing == 'monthly', 'text-gray-200': pricing != 'monthly' }">Monthly license</span>
          <span class="inline-flex py-1 px-3 items-center justify-center text-sm bg-gray-50 text-gray-500 font-semibold rounded">$85</span>
        </label>
      </div>
    </div>
    <div class="max-w-4xl mx-auto">
      <div class="flex flex-wrap bg-gray-50 rounded shadow-sm">
        <div class="w-full lg:w-2/5 px-4 mb-6 lg:mb-0">
          <div class="p-6 md:p-8 text-center">
            <form action="">
              <span class="text-xs text-gray-500 uppercase font-bold font-heading">Sign Up</span>
              <h4 class="mb-6 text-3xl text-gray-900 font-bold font-heading">Finish your payment</h4>
              <input class="w-full mb-2 py-3 px-4 text-sm font-semibold" type="email" placeholder="E-mail address">
              <input class="w-full mb-4 py-3 px-4 text-sm font-semibold" type="password" placeholder="Password">
              <div class="mb-5 text-left text-sm">
                <label>
                  <input type="checkbox" name="terms" value="1">
                  <span class="text-sm text-gray-500 leading-loose ml-1">By signing up, you agree to our <a class="font-bold hover:underline" href="#">Terms, Data Policy</a> and <a class="font-bold hover:underline" href="#">Cookies Policy</a>.</span>
                </label>
              </div>
              <button class="inline-block w-full px-6 py-2 text-sm text-white font-bold leading-loose bg-gray-500 hover:bg-gray-600 rounded transition duration-200">Get Started</button>
            </form>
          </div>
        </div>
        <div class="w-full lg:w-3/5 rounded-b lg:rounded-b-0 lg:rounded-r overflow-hidden">
          <img class="w-full h-full max-h-112 object-cover" src="mockup-assets/images/gray-500-square.png" alt="">
        </div>
      </div>
    </div>
  </div>
</section>