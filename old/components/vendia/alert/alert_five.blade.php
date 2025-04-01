<section x-data="{ alert: true }" :class="{ 'hidden': !alert }">
  <div class="relative py-4 bg-gradient-to-r from-gray-900 via-blueGray-800 to-gray-900">
    <div class="relative container mx-auto px-4">
      <div class="pr-12 md:pr-0">
        <p class="font-medium text-white">Get 50% off the first week with the promo code HER050</p>
      </div>
    </div>
    <button x-on:click="alert = false" class="absolute top-1/2 right-0 mr-5 transform -translate-y-1/2 inline-block text-white hover:text-blue-500">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M6 18L18 6M6 6L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
      </svg>
    </button>
  </div>
</section>