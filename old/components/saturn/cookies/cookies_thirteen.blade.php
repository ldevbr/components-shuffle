<div class="fixed top-0 inset-x-0 pt-32 pb-12 z-50" :class="{ 'hidden': !open }" x-data="{ open: true }">
  <div class="container px-4 mx-auto">
    <div class="relative px-4 md:px-6 max-w-2xl mx-auto">
      <img class="absolute bottom-0 left-0 -mb-6 w-full rounded-lg" src="saturn-assets/images/cookies/gradient-background.png" alt="">
      <div class="relative p-8 md:p-12 bg-white rounded-lg">
        <button x-on:click.prevent="open = false" class="absolute top-0 right-0 m-5 inline-block text-gray-300 hover:text-gray-400 transition duration-150">
          <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M13.4099 11.9999L19.7099 5.70994C19.8982 5.52164 20.004 5.26624 20.004 4.99994C20.004 4.73364 19.8982 4.47825 19.7099 4.28994C19.5216 4.10164 19.2662 3.99585 18.9999 3.99585C18.7336 3.99585 18.4782 4.10164 18.2899 4.28994L11.9999 10.5899L5.70994 4.28994C5.52164 4.10164 5.26624 3.99585 4.99994 3.99585C4.73364 3.99585 4.47824 4.10164 4.28994 4.28994C4.10164 4.47825 3.99585 4.73364 3.99585 4.99994C3.99585 5.26624 4.10164 5.52164 4.28994 5.70994L10.5899 11.9999L4.28994 18.2899C4.19621 18.3829 4.12182 18.4935 4.07105 18.6154C4.02028 18.7372 3.99414 18.8679 3.99414 18.9999C3.99414 19.132 4.02028 19.2627 4.07105 19.3845C4.12182 19.5064 4.19621 19.617 4.28994 19.7099C4.3829 19.8037 4.4935 19.8781 4.61536 19.9288C4.73722 19.9796 4.86793 20.0057 4.99994 20.0057C5.13195 20.0057 5.26266 19.9796 5.38452 19.9288C5.50638 19.8781 5.61698 19.8037 5.70994 19.7099L11.9999 13.4099L18.2899 19.7099C18.3829 19.8037 18.4935 19.8781 18.6154 19.9288C18.7372 19.9796 18.8679 20.0057 18.9999 20.0057C19.132 20.0057 19.2627 19.9796 19.3845 19.9288C19.5064 19.8781 19.617 19.8037 19.7099 19.7099C19.8037 19.617 19.8781 19.5064 19.9288 19.3845C19.9796 19.2627 20.0057 19.132 20.0057 18.9999C20.0057 18.8679 19.9796 18.7372 19.9288 18.6154C19.8781 18.4935 19.8037 18.3829 19.7099 18.2899L13.4099 11.9999Z" fill="currentColor"></path>
          </svg>
        </button>
        <img class="absolute bottom-0 right-0" src="saturn-assets/images/cookies/cookie-white-background.svg" alt="">
        <div class="relative">
          <h4 class="text-gray-900 text-xl font-semibold mb-4">Cookies on this site</h4>
          <p class="text-gray-500 mb-6">By clicking "Accept all cookies" you consent to cookies being stored on your device to improve website.</p>
          <div class="flex items-center"><a x-on:click.prevent="open = false" class="inline-block mr-4 py-3 px-5 text-sm font-semibold text-orange-900 border border-gray-300 hover:border-orange-500 border-opacity-50 rounded-md transition duration-100" href="#">Decline</a><a class="inline-block py-3 px-5 text-sm font-semibold text-orange-50 bg-orange-900 hover:bg-gray-900 rounded-md transition duration-200" href="#">Accept all</a></div>
        </div>
      </div>
    </div>
  </div>
</div>