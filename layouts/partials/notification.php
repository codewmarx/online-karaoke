
  <div id="app-notif" class="fixed top-8 right-8 max-md:top-auto max-md:bottom-4 max-md:left-4 max-md:right-4 max-md:max-w-[calc(100%-32px)] max-md:mx-auto z-[9999] hidden w-full max-w-[380px]">
    <div id="notif-box" class="relative flex gap-3 items-center bg-[#0a0a0a] border border-white/5 rounded-lg shadow-2xl px-4 py-3 pr-10 animate-fade-in-down transition-all duration-500 overflow-hidden">
      <div id="notif-icon" class="text-[18px] text-accent">
        <span class="material-symbols-outlined">
          error
        </span>
      </div>
      <div class="flex-1">
        <p id="notif-message" class="text-xs font-light text-white/90 leading-relaxed break-words">
          <!-- content -->
        </p>
        <button id="notif-action" class="hidden mt-1.5 text-[13px] font-medium text-accent hover:text-accent/80 transition-colors">
          Continue →
        </button>
      </div>
      <button id="notif-close" class="absolute top-1/2 right-3 -translate-y-1/2 flex items-center justify-center w-7 h-7 rounded-md hover:bg-white/10 transition-colors" aria-label="Close notification">
        <span class="material-symbols-outlined text-[16px] text-white/60 hover:text-white">
          close
        </span>
      </button>
    </div>
  </div>