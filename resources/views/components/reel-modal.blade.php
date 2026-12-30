<dialog class="reel" aria-label="Product showcase reel">
  <div class="reel__frame">
    <video
      src="{{ asset('assets/videos/duno-reel.webm') }}"
      poster="{{ asset('assets/images/hero-still.webp') }}"
      playsinline
      loop
      muted
      controls
      preload="metadata"
    ></video>
    <button class="reel__close" type="button" aria-label="Close product reel">
      <x-icon name="close" :size="22" />
    </button>
  </div>
</dialog>
