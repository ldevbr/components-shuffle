<div class="fixed bottom-0 inset-x-0 max-w-2xl mx-auto z-50 p-6" x-data="{ open: true }" :class="{ 'hidden': !open }">
  <div class="p-10 bg-white border">
    <div class="flex flex-wrap items-center">
      <div class="mb-6">
        <h3 class="mb-2 text-2xl font-bold font-heading text-blue-800">Cookie Policy</h3>
        <p class="text-sm text-gray-500 leading-loose">We use cookies to personalise content, to provide social media features and to analyse our traffic. We also share information about your use of our site with our social media, advertising and analytics partners. If you want to change your cookie setting, please see the ‘how to reject cookies' section of our . Otherwise, if you agree to our use of cookies, please continue to use our website.</p>
      </div>
      <div class="w-full">
        <a x-on:click.prevent="open=false" class="w-full text-center md:w-auto inline-block px-8 py-5 mb-2 lg:mb-0 md:mr-2 text-sm leading-normal uppercase bg-yellow-500 hover:bg-yellow-400 text-blue-900 font-bold border-2 border-transparent" href="#">Yes, I accept</a>
        <a class="w-full text-center md:w-auto inline-block px-8 py-5 text-sm leading-normal uppercase text-blue-800 hover:text-blue-900 bg-transparent font-bold border-2 border-blue-800" href="#">View more informations</a>
    </div>
    </div>
  </div>
</div>