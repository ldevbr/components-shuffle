<section x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed bottom-0 left-0 w-full p-4">
  <div class="p-8 bg-black mx-auto max-w-3xl rounded-5xl">
    <div class="flex flex-wrap -m-2">
      <div class="flex-1 p-2">
        <h3 class="mb-2 text-white font-medium">Your settings have been saved</h3>
        <p class="text-sm text-gray-300">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer too</p>
      </div>
      <div class="w-auto p-2">
        <a x-on:click.prevent="modal = false" href="#">
          <img class="ml-auto" src="nightsable-assets/images/toast/close-icon.png" alt="">
        </a>
      </div>
    </div>
  </div>
</section>