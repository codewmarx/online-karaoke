
  <!-- join room modal -->
  <div id="join-room-modal" class="join-room-modal fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="modal-backdrop absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="modal-container relative w-full max-w-[450px] flex flex-col bg-[#111a22] rounded-2xl shadow-2xl border border-[#233648] overflow-hidden animate-fade-in-up z-10"> 

      <div class="modal-header flex items-center justify-between px-6 pt-6 pb-2">
        <div>
          <h2 class="text-xl font-bold text-white">Join a Room</h2>
          <p class="text-[#92adc9] text-sm mt-1">Enter the room code to join room.</p>
        </div>
        <button class="modal-close group flex items-center justify-center w-8 h-8 rounded-full hover:bg-[#233648] transition-colors text-[#92adc9] hover:text-white">
          <span class="material-symbols-outlined text-[24px]">close</span>
        </button>
      </div>

      <form id="join-room-form">
        <div class="modal-body flex-1 overflow-y-auto px-6 py-4 flex flex-col gap-6">
          <div class="flex flex-col gap-2">
            <label for="room-code" class="text-white text-sm font-medium">Room Code 
              <span class="text-red-400">
                *
              </span>
            </label>
            <input id="join-room-code" type="text" placeholder="Enter 6-character room code" required class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
            <p class="text-red-400 text-xs hidden" data-error="join-room-code"></p>
          </div>
          <div id="join-password-field" class="flex flex-col gap-2 max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-in-out">
            <label for="room-password" class="text-white text-sm font-medium">Room Password 
              <span class="text-red-400">
                *
              </span>
            </label>
            <input id="join-room-password" type="password" placeholder="Enter room password" required class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
            <p id="password-hint" class="text-gray-400 text-xs">
              This room is password protected
            </p>
          </div>
        </div>
      </form>

      <div class="modal-footer flex items-center justify-end gap-3 px-6 py-5 bg-[#111a22] border-t border-[#233648]">
          <button class="modal-cancel px-5 py-2.5 rounded-lg text-sm font-medium text-[#92adc9] hover:text-white hover:bg-[#233648] transition-colors">Cancel</button>
          <button 
            id="join-room-submit" 
            type="submit" 
            class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-black text-white transition-all">
            <span class="btn-spinner hidden w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
            <span class="btn-text">
              Join Room
            </span>
          </button>
      </div>

    </div>
  </div>
