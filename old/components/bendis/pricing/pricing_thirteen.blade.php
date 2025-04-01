<section class="relative py-24 bg-blue-50" x-data="{ pricing: 'lifetime' }">
  <div class="container px-4 mx-auto">
    <div class="max-w-2xl mx-auto mb-10 text-center">
      <span class="text-blue-400 uppercase font-semibold tracking-widest">Lorem ipsum</span>
      <h2 class="mt-5 mb-5 text-4xl font-bold font-heading text-blue-800">Lorem ipsum dolor sit amet consectutar domor at elis</h2>
      <p class="mb-10 text-lg text-gray-500">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Pellentesque massa nibh, pulvinar vitae aliquet nec, accumsan aliquet orci.</p>
      <div>
        <div class="mb-4">
          <label>
            <input type="radio" x-model="pricing" value="lifetime">
            <span class="inline-block ml-2 mr-4" :class="{ 'font-semibold text-blue-800': pricing=='lifetime', 'text-gray-500': pricing!='lifetime' }">Lifetime license</span>
            <span class="inline-block px-3 py-2 text-sm font-semibold tracking-widest" :class="{ 'bg-blue-500 text-white': pricing=='lifetime', 'bg-blue-200 text-blue-800': pricing!='lifetime' }">150$</span>
          </label>
        </div>
        <div>
          <label>
            <input type="radio" x-model="pricing" value="monthly">
            <span class="inline-block ml-2 mr-4" :class="{ 'font-semibold text-blue-800': pricing=='monthly', 'text-gray-500': pricing!='monthly' }">Monthly license</span>
            <span class="inline-block px-3 py-2 text-sm font-semibold tracking-widest" :class="{ 'bg-blue-500 text-white': pricing=='monthly', 'bg-blue-200 text-blue-800': pricing!='monthly' }">85$</span>
          </label>
        </div>
      </div>
    </div>
    <div class="max-w-4xl mx-auto flex flex-wrap overflow-hidden bg-white">
      <div class="w-full lg:w-1/2 mb-6 lg:mb-0">
        <div class="p-6 lg:py-16 lg:px-20 text-center">
          <form action="">
            <span class="inline-block mb-4 text-sm uppercase font-semibold text-blue-400 tracking-widest">Sign Up</span>
            <h4 class="mb-6 text-2xl font-bold font-heading text-blue-800">Finish your payment</h4>
            <div class="mb-4">
              <input class="w-full py-4 pl-6 text-sm bg-blue-50 text-blue-500 placeholder-blue-500" type="text" placeholder="E-mail address">
            </div>
            <div class="relative mb-6">
              <input class="w-full py-4 pl-6 text-sm bg-blue-50 text-blue-500 placeholder-blue-500" type="password" placeholder="Password">
            </div>
            <div class="mb-4 text-left text-sm">
              <label>
                <input type="checkbox" name="terms" value="1">
                <span class="text-gray-500 ml-1">By signing up, you agree to our <a class="text-blue-500 hover:underline" href="#">Terms, Data Policy</a> and <a class="text-blue-500 hover:underline" href="#">Cookies Policy</a>.</span>
              </label>
            </div>
            <button class="block w-full px-6 py-5 text-sm text-blue-800 uppercase font-bold bg-yellow-500 hover:bg-yellow-400 transition duration-200">Try demo</button>
          </form>
        </div>
      </div>
      <div class="w-full lg:w-1/2 h-full overflow-hidden" style="background-image: url();">
        <img class="w-full h-128 object-cover" src="https://images.unsplash.com/photo-1524055697392-928c7665644d?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&amp;ixlib=rb-1.2.1&amp;auto=format&amp;fit=crop&amp;w=967&amp;q=80" alt="">
      </div>
    </div>
  </div>
</section>