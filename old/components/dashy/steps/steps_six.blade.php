<section class="py-4 overflow-hidden" x-data="{ step: 1 }">
  <div class="container px-4 mx-auto">
    <div class="p-6 bg-neutral-600 border rounded-xl">
        <div x-show="step == 1">
            <h3 class="font-heading mb-2 text-lg text-white font-semibold">Complete your profile</h3>
            <p class="mb-12 text-neutral-300">Tell us what to call you and let us know what timezone you’re in. You’ll be able to edit this later.</p>
        </div>
        <div x-show="step == 2">
            <h3 class="font-heading mb-2 text-lg text-white font-semibold">Build Your Network</h3>
            <p class="mb-12 text-neutral-300">Connect and expand your circle by completing your profile. Share your expertise and interests for meaningful connections.</p>
        </div>
        <div x-show="step == 3">
            <h3 class="font-heading mb-2 text-lg text-white font-semibold">Personalize Your Experience</h3>
            <p class="mb-12 text-neutral-300">Enhance your user experience. Tailor preferences for relevant content and recommendations.</p>
        </div>
        <div x-show="step == 4">
            <h3 class="font-heading mb-2 text-lg text-white font-semibold">Join the Community</h3>
            <p class="mb-12 text-neutral-300">Become an active member. Share insights and connect with like-minded individuals.</p>
        </div>
        <p x-text="'Step ' + step + ' of 4'" class="mb-2.5 text-sm text-neutral-400 font-medium">Step 1 of 4</p>
        <div class="flex flex-wrap -m-2">
            <div class="flex-1 p-2">
                <div x-on:click="step = 1" class="h-1 bg-gradient-purple-left cursor-pointer" :class="{'bg-gradient-purple-left': step == 1, 'hover:bg-gradient-purple-left bg-neutral-500': step != 1}"></div>
            </div>
            <div class="flex-1 p-2">
                <div x-on:click="step = 2" class="h-1 bg-neutral-500 hover:bg-gradient-purple-left cursor-pointer" :class="{'bg-gradient-purple-left': step == 2}"></div>
            </div>
            <div class="flex-1 p-2">
                <div x-on:click="step = 3" class="h-1 bg-neutral-500 hover:bg-gradient-purple-left cursor-pointer" :class="{'bg-gradient-purple-left': step == 3}"></div>
            </div>
            <div class="flex-1 p-2">
                <div x-on:click="step = 4" class="h-1 bg-neutral-500 hover:bg-gradient-purple-left cursor-pointer" :class="{'bg-gradient-purple-left': step == 4}"></div>
            </div>
        </div>
    </div>
  </div>
</section>