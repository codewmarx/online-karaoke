<div id="join-room-modal" class="join-room-modal fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-[420px] rounded-[8px] border border-white/5 bg-[#0a0a0a] shadow-2xl animate-fade-in-up overflow-hidden">

        <div class="flex items-center justify-between px-4 pt-5 pb-3">
            <div>
                <h2 class="text-[15px] font-medium text-white tracking-wide">Join Room</h2>
            </div>
            <button class="modal-close group flex items-center justify-center w-7 h-7 transition-colors">
                <span class="material-symbols-outlined text-[15px] text-white/60 group-hover:text-white">close</span>
            </button>
        </div>

        <div class="mx-4 border-t border-white/5 pb-3"></div>

        <div class="px-4 pb-2 flex flex-col gap-3">
            <div class="flex flex-col gap-2">
                <label for="join-room-code" class="text-xs font-light text-white/60">Room Code</label>
                <input id="join-room-code" type="text" placeholder="e.g., ABC123" maxlength="6" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/60 text-white text-[13px] outline-none focus:border-white/30 transition-colors"/>
                <div class="text-red-400 pl-0.5 text-xs hidden" data-error="join-room-code"></div>
            </div>

            <div id="joinRoomPasswordField" class="flex flex-col gap-2 max-h-0 opacity-0 overflow-hidden transition-all duration-500 ease-in-out">
                <label for="join-room-password" class="text-xs font-light text-white/60">Room Password</label>
                <div class="relative w-full">
                    <input id="join-room-password" type="password" placeholder="Enter password" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/40 text-[13px] text-white outline-none focus:border-accent/40 transition-colors"/>
                    <button type="button" id="join-toggle-password" class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center justify-center w-6 h-6 text-white/30 hover:text-white/60 transition-colors select-none">
                        <span class="material-symbols-outlined text-[18px]" id="join-pass-icon">visibility</span>
                    </button>
                </div>
                <p class="text-[11px] pl-0.5 text-muted/50">This room requires a password to join.</p>
                <div class="text-red-400 pl-0.5 text-xs hidden" data-error="join-room-password"></div>
            </div>
        </div>

        <div class="flex items-center gap-3 mx-4 py-4 border-t border-white/5">
            <button class="modal-cancel flex-1 flex justify-center text-white items-center py-2.5 rounded-lg text-sm font-light bg-white/5 hover:bg-white/10 transition-colors">
                Cancel
            </button>
            <button id="join-room-submit" type="submit" class="flex-1 flex justify-center items-center gap-2 py-2.5 rounded-lg text-sm font-light bg-white/80 text-black hover:bg-white/100 transition-colors">
                <span class="btn-spinner hidden w-4 h-4 border-2 border-black/30 border-t-black rounded-full animate-spin"></span>
                <span class="btn-text font-semibold">Join Room</span>
            </button>
        </div>

    </div>
</div>