
  <div id="app-notif" class="fixed bottom-6 left-4 z-[9999] hidden w-full max-w-[380px]">
    <div id="notif-box" class="relative flex gap-4 items-center bg-[#0a0a0a] border border-white/5 rounded-lg shadow-2xl px-4 py-2.5 pr-6 animate-fade-in-up">
      <div id="notif-icon" class="mt-1 text-red-500">
        <span class="material-symbols-outlined text-[22px]">
          error
        </span>
      </div>
      <div class="flex-1">
        <p id="notif-message" class="text-xs text-white leading-relaxed break-words">
          <!-- content -->
        </p>
        <button id="notif-action" class="hidden mt-1 text-sm font-medium text-emerald-400 hover:text-emerald-300 transition-colors">
          Continue →
        </button>
      </div>
      <button id="notif-close" class="absolute top-3 right-3 flex items-center justify-center w-7 h-7 rounded-full text-white/60 hover:text-white transition-colors" aria-label="Close notification">
        <span class="material-symbols-outlined text-[15px]">
          close
        </span>
      </button>
    </div>
  </div>