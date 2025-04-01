<section class="py-4 overflow-hidden" :class="{'hidden': !open }" x-data="{ open: true }">
  <div class="container px-4 mx-auto">
    <div class="bg-white overflow-hidden border rounded-xl">
      <div class="pb-8 px-7 pt-6">
        <div class="flex flex-wrap items-center justify-between mb-1 -m-2">
          <div class="w-auto p-2">
            <h3 class="text-xl font-semibold">Get more on Dashy</h3>
          </div>
          <div class="w-auto p-2">
            <button x-on:click="open = false" class="inline-flex text-neutral-300 hover:text-neutral-400">
              <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M5.29289 17.2929C4.90237 17.6834 4.90237 18.3166 5.29289 18.7071C5.68342 19.0976 6.31658 19.0976 6.70711 18.7071L5.29289 17.2929ZM18.7071 6.70711C19.0976 6.31658 19.0976 5.68342 18.7071 5.29289C18.3166 4.90237 17.6834 4.90237 17.2929 5.29289L18.7071 6.70711ZM6.70711 5.29289C6.31658 4.90237 5.68342 4.90237 5.29289 5.29289C4.90237 5.68342 4.90237 6.31658 5.29289 6.70711L6.70711 5.29289ZM17.2929 18.7071C17.6834 19.0976 18.3166 19.0976 18.7071 18.7071C19.0976 18.3166 19.0976 17.6834 18.7071 17.2929L17.2929 18.7071ZM6.70711 18.7071L18.7071 6.70711L17.2929 5.29289L5.29289 17.2929L6.70711 18.7071ZM5.29289 6.70711L17.2929 18.7071L18.7071 17.2929L6.70711 5.29289L5.29289 6.70711Z" fill="currentColor"></path>
              </svg>
            </button>
          </div>
        </div>
        <p class="mb-7 text-neutral-500">Easily and securely maintain your account in multiple currencies. First trade of up to $35 coins is completely free.</p>
        <ul class="mb-7">
          <li class="flex items-center mb-3.5">
            <svg class="mr-2.5" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="10" cy="10" r="10" fill="#564AF7"></circle>
              <path d="M5.91602 10.5833L8.24935 12.9166L14.0827 7.08325" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-medium">Live Chat</span>
          </li>
          <li class="flex items-center mb-3.5">
            <svg class="mr-2.5" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="10" cy="10" r="10" fill="#564AF7"></circle>
              <path d="M5.91602 10.5833L8.24935 12.9166L14.0827 7.08325" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-medium">Auto Booking Updates</span>
          </li>
          <li class="flex items-center">
            <svg class="mr-2.5" width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
              <circle cx="10" cy="10" r="10" fill="#564AF7"></circle>
              <path d="M5.91602 10.5833L8.24935 12.9166L14.0827 7.08325" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
            </svg>
            <span class="font-medium">100+ Pro Integrations</span>
          </li>
        </ul>
        <a class="inline-flex flex-wrap items-center px-12 py-3 font-medium text-neutral-50 font-medium bg-gradient-purple-left hover:bg-gradient-purple-left-dark rounded-lg transition duration-300" href="#">Upgrade to Pro</a>
      </div>
    </div>
  </div>
</section>