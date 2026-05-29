<div id="join-room-modal" class="join-room-modal fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-[420px] rounded-[14px] border border-white/5 bg-[#0a0a0a] shadow-2xl animate-fade-in-up overflow-hidden">

        <div class="flex items-center justify-between px-8 pt-8 pb-6">
            <div>
                <h2 class="text-xl font-semibold text-white">Join a Room</h2>
                <p class="text-sm text-muted/50 mt-1">Enter the 6-character room code.</p>
            </div>
            <button class="modal-close group flex items-center justify-center w-9 h-9 rounded-xl bg-white/5 hover:bg-white/10 transition-colors">
                <span class="material-symbols-outlined text-[20px] text-white/60 group-hover:text-white">close</span>
            </button>
        </div>

        <div class="px-4 pb-4 flex flex-col gap-4">
            <div class="flex flex-col gap-2">
                <label for="join-room-code" class="text-sm font-light text-white/60">Room Code</label>
                <input id="join-room-code" type="text" placeholder="e.g. ABC123" maxlength="6" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/60 text-white text-sm outline-hidden focus:border-white/10 transition-colors"/>
                <div class="text-red-400 text-xs hidden" data-error="join-room-code"></div>
            </div>

            <div id="join-password-field" class="flex flex-col gap-2 max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-in-out">
                <label for="join-room-password" class="text-sm font-light text-white/60">Room Password</label>
                <input id="join-room-password" type="password" placeholder="Enter password" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/40 text-sm text-white outline-none focus:border-accent/40 transition-colors"/>
                <p class="text-xs text-muted/50">This room requires a password</p>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 px-8 py-6 border-t border-white/5">
            <button class="modal-cancel px-5 py-2.5 rounded-xl text-sm font-medium text-muted/60 hover:text-white hover:bg-white/5 transition-colors">Cancel</button>
            <button id="join-room-submit" type="submit" class="px-8 py-2.5 rounded-xl text-sm font-light bg-black text-white hover:bg-black/60 transition-colors flex items-center gap-2">
                <span class="btn-spinner hidden w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                <span class="btn-text">Join Room</span>
            </button>
        </div>
    </div>
</div>