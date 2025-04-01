<div x-data="{ modal: true }" :class="{ 'hidden': !modal }" class="z-50 fixed left-0 bottom-0 w-full pb-10 px-4">
  <div class="flex items-center p-4 px-9 bg-red-500 max-w-max mx-auto rounded-full">
    <a x-on:click.prevent="modal = false" href="#">
      <img class="mr-4" src="nightsable-assets/images/toast/close-circle.svg" alt="">
    </a>
    <span class="text-white">Please check your email to confirm your address befere you can see that</span>
  </div>
</div>