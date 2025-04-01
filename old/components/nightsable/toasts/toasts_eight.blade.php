<div x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed left-0 bottom-0 w-full pb-10 px-4">
  <div class="flex items-center p-4 px-9 bg-black max-w-max mx-auto rounded-full">
    <span class="mr-4 text-white">Your settings have been saved</span>
    <a x-on:click.prevent="modal = false" href="#">
      <img src="nightsable-assets/images/toast/close-icon.png" alt="">
    </a>
  </div>
</div>