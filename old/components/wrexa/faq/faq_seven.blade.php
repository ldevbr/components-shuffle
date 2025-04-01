<section class="py-24 md:py-40">
  <div class="container px-4 mx-auto">
    <div class="flex items-center mb-20">
      <span class="font-heading text-xl">04</span>
      <div class="mx-4 rounded-full bg-gray-200 h-1 w-1"></div>
      <span class="font-heading text-xl">Helpdesk / FAQs</span>
    </div>
    <div class="max-w-6xl mx-auto mb-24">
      <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full text-left mb-10 pb-6 border-b border-gray-200">
        <div class="flex justify-between">
          <h4 class="font-heading text-2xl sm:text-3xl">Can I change my plan?</h4>
          <div class="flex-shrink-0">
            <svg :class="{ 'hidden': accordion }" class="flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="#C7C9CF"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg :class="{ 'hidden': !accordion }" class="hidden flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="#C7C9CF"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </div>
        </div>
        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="mt-10 font-heading text-2xl sm:text-4xl max-w-4xl" style="line-height: 1.5">
                <span>Yees, u can try us for free for 60 days. We’ll provide u with a free, personalized</span>
                <span class="border-b-2 border-black">40-minute onboarding</span>
                <span>call to get you up and running as soon as possible.</span>
            </p>
        </div>
      </button>
      <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full text-left mb-10 pb-6 border-b border-gray-200">
        <div class="flex justify-between">
          <h4 class="font-heading text-2xl sm:text-3xl">How dou I change my account email?</h4>
          <div class="flex-shrink-0">
            <svg :class="{ 'hidden': accordion }" class="flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="#C7C9CF"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg :class="{ 'hidden': !accordion }" class="hidden flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="#C7C9CF"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </div>
        </div>
        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="mt-10 font-heading text-2xl sm:text-4xl max-w-4xl" style="line-height: 1.5">
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</span>
                <span class="border-b-2 border-black">Minus laboriosam</span>
                <span>perferendis praesentium quisquam molestias officiis explicabo.</span>
            </p>
        </div>
      </button>
      <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full text-left mb-10 pb-6 border-b border-gray-200">
        <div class="flex justify-between">
          <h4 class="font-heading text-2xl sm:text-3xl">How dou I change my account email?</h4>
          <div class="flex-shrink-0">
            <svg :class="{ 'hidden': accordion }" class="flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="#C7C9CF"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg :class="{ 'hidden': !accordion }" class="hidden flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="#C7C9CF"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </div>
        </div>
        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="mt-10 font-heading text-2xl sm:text-4xl max-w-4xl" style="line-height: 1.5">
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</span>
                <span class="border-b-2 border-black">Minus laboriosam</span>
                <span>perferendis praesentium quisquam molestias officiis explicabo.</span>
            </p>
        </div>
      </button>
      <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full text-left mb-10 pb-6 border-b border-gray-200">
        <div class="flex justify-between">
          <h4 class="font-heading text-2xl sm:text-3xl">How dou I change my account email?</h4>
          <div class="flex-shrink-0">
            <svg :class="{ 'hidden': accordion }" class="flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="#C7C9CF"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg :class="{ 'hidden': !accordion }" class="hidden flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="#C7C9CF"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </div>
        </div>
        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="mt-10 font-heading text-2xl sm:text-4xl max-w-4xl" style="line-height: 1.5">
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</span>
                <span class="border-b-2 border-black">Minus laboriosam</span>
                <span>perferendis praesentium quisquam molestias officiis explicabo.</span>
            </p>
        </div>
      </button>
      <button x-data="{ accordion: false }" x-on:click="accordion = !accordion" class="w-full text-left mb-10 pb-6 border-b border-gray-200">
        <div class="flex justify-between">
          <h4 class="font-heading text-2xl sm:text-3xl">How dou I change my account email?</h4>
          <div class="flex-shrink-0">
            <svg :class="{ 'hidden': accordion }" class="flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                <path d="M26.6344 18.6471H21.5375V13.3658C21.5375 12.6096 20.925 11.9971 20.1687 11.9971C19.4125 11.9971 18.8 12.6096 18.8 13.3658V18.6471H13.3625C12.6125 18.6471 12 19.2596 12 20.0158C12 20.7721 12.6125 21.3846 13.3687 21.3846H18.8063V26.6346C18.8063 27.3908 19.4188 28.0033 20.175 28.0033C20.9313 28.0033 21.5437 27.3908 21.5437 26.6346V21.3846H26.6406C27.3969 21.3846 28.0094 20.7721 28.0094 20.0158C28 19.2596 27.3906 18.6471 26.6344 18.6471Z" fill="#C7C9CF"></path>
                <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
              <svg :class="{ 'hidden': !accordion }" class="hidden flex-shrink-0" width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                  <circle cx="20" cy="20" r="18.75" fill="white" stroke="#DDDEE1" stroke-width="2.5"></circle>
                  <path d="M26.6344 18.647H21.5375H20.0683C19.0459 18.647 20.1541 18.6475 19.3978 18.6475C18.6416 18.6475 18.0664 18.6478 18.8063 18.647L18.8 18.647H13.3625C12.6125 18.647 12 19.2595 12 20.0158C12 20.772 12.6125 21.3846 13.3687 21.3846H18.8063L18.5 20.5005C18.5 21.2567 18.05 21.3846 18.8063 21.3846C19.5625 21.3846 18.5 21.3846 17 21.3846H21.5437H26.6406C27.3969 21.3846 28.0094 20.772 28.0094 20.0158C28 19.2595 27.3906 18.647 26.6344 18.647Z" fill="#C7C9CF"></path>
                  <defs><rect width="16" height="16" fill="white" transform="translate(12 12)"></rect></defs>
              </svg>
          </div>
        </div>
        <div x-ref="container" :style="accordion ? 'height: ' + $refs.container.scrollHeight + 'px' : ''" class="overflow-hidden h-0 duration-500">
            <p class="mt-10 font-heading text-2xl sm:text-4xl max-w-4xl" style="line-height: 1.5">
                <span>Lorem ipsum dolor sit amet, consectetur adipisicing elit.</span>
                <span class="border-b-2 border-black">Minus laboriosam</span>
                <span>perferendis praesentium quisquam molestias officiis explicabo.</span>
            </p>
        </div>
      </button>
    </div>
    <div class="text-center"><a class="inline-block w-full sm:w-auto px-7 py-4 mb-4 sm:mb-0 sm:mr-6 text-center font-medium border border-gray-900 hover:text-gray-700 rounded" href="#">All Questions</a><a class="inline-block w-full sm:w-auto px-7 py-4 text-center font-medium bg-indigo-500 hover:bg-indigo-600 text-white rounded transition duration-250" href="#">Have other questions?</a></div>
  </div>
</section>