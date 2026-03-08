
  <!-- create room modal -->
  <div id="create-room-modal" class="create-room-modal fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60 backdrop-blur-sm pointer-events z-0"></div>
    <div class="modal-container relative w-full max-w-[450px] flex flex-col bg-[#111a22] rounded-2xl shadow-2xl border border-[#233648] overflow-hidden animate-fade-in-up z-10">

      <div class="modal-header flex items-center justify-between px-6 pt-6 pb-2">
        <div>
          <h2 class="text-xl font-bold text-white">Create a Room</h2>
          <p class="text-[#92adc9] text-sm mt-1">Start creating a room and sing along.</p>
        </div>
        <button class="modal-close group flex items-center justify-center w-8 h-8 rounded-full hover:bg-[#233648] transition-colors text-[#92adc9] hover:text-white">
          <span class="material-symbols-outlined text-[24px]">close</span>
        </button>
      </div>

      <div class="modal-body flex-1 overflow-y-auto px-6 py-4 flex flex-col gap-6">
        <div class="flex flex-col gap-2">
          <label for="room-name" class="text-white text-sm font-medium">Room Name *</label>
          <input id="room-name" type="text" placeholder="ex. Relapse Room" class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
          <p class="text-red-400 text-xs hidden" data-error="room-name"></p>
        </div>

        <!-- advanced options -->
        <details class="group rounded-xl border border-[#233648] bg-[#111a22] overflow-hidden">
          <summary class="flex cursor-pointer items-center justify-between px-4 py-3 select-none hover:bg-[#233648]/30 transition-colors">
            <div class="flex items-center gap-2">
              <span class="material-symbols-outlined text-[#92adc9] text-[20px]">tune</span>
              <p class="text-white text-sm font-medium">Advanced options</p>
            </div>
            <span class="material-symbols-outlined text-[#92adc9] transition-transform duration-300 group-open:rotate-180">expand_more</span>
          </summary>

          <div class="p-4 pt-4 border-t border-[#233648]/50 flex flex-col gap-5 animate-fade-in">
            <div class="flex flex-col gap-1.5">
              <label for="room-code" class="text-white text-sm font-medium">Custom Room Code (Optional)</label>
              <input id="room-code" type="text" placeholder="e.g. ABC123" class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
              <p class="text-[#92adc9] text-xs">Auto-generate 6 characters if left empty</p>
              <p class="text-red-400 text-xs hidden" data-error="room-code"></p>
            </div>

            <div class="flex items-center justify-between gap-4 rounded-lg border border-[#233648] bg-[#111a22] p-4">
              <div class="flex flex-col">
                <p class="text-white text-sm font-medium">Private Room</p>
                <p class="text-[#92adc9] text-xs">Enable password protection for this room</p>
              </div>
              <label class="relative flex h-[24px] w-[44px] cursor-pointer items-center rounded-full bg-[#233648] p-1 transition-colors has-[:checked]:bg-black">
                <input id="privateRoomToggle" class="peer sr-only" type="checkbox" />
                <div class="h-[16px] w-[16px] rounded-full bg-white shadow-sm transition-transform peer-checked:translate-x-[20px]"></div>
              </label>
            </div> 

            <div id="passwordField" class="flex flex-col gap-1.5 hidden">
              <label class="text-white text-sm font-medium">Room Password (Optional)</label>
              <input id="room-password" type="password" placeholder="Enter room password" class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-sm text-white p-2 outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
              <p class="text-red-400 text-xs hidden" data-error="room-password"></p>
            </div>
          </div>
        </details>
      </div>

        <div class="modal-footer flex items-center justify-end gap-3 px-6 py-5 bg-[#111a22] border-t border-[#233648]">
          <button class="modal-cancel px-5 py-2.5 rounded-lg text-sm font-medium text-[#92adc9] hover:text-white hover:bg-[#233648] transition-colors">Cancel</button>
          <button id="create-room-submit" type="submit" class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-black text-white transition-all">
            <span class="btn-spinner hidden w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
            <span class="btn-text">Create Room</span>
          </button>
        </div>

    </div>
  </div>