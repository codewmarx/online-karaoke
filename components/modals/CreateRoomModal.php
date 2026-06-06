<div id="create-room-modal" class="create-room-modal fixed inset-0 z-50 hidden flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-[420px] rounded-[8px] border border-white/5 bg-[#0a0a0a] shadow-2xl animate-fade-in-up overflow-hidden">

        <div class="flex items-center justify-between px-4 pt-5 pb-3">
            <div>
                <h2 class="text-[15px] font-medium text-white tracking-wide">New Room</h2>
            </div>
            <button class="modal-close group flex items-center justify-center w-7 h-7 transition-colors">
                <span class="material-symbols-outlined text-[15px] text-white/60 group-hover:text-white">close</span>
            </button>
        </div>

        <div class="mx-4 border-t border-white/5 pb-3"></div>

        <div class="px-4 pb-4 flex flex-col gap-4">
            <div class="flex flex-col gap-2">
                <label for="room-name" class="text-xs font-light text-white/60">Room Name</label>
                <input id="room-name" type="text" placeholder="e.g., Relapse Room" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/60 text-white text-[13px] outline-none focus:border-white/30 transition-colors"/>
                <div class="text-red-400 pl-0.5 text-xs hidden" data-error="room-name"></div>
            </div>

            <details class="group rounded-lg border border-white/5 bg-white/[0.02] overflow-hidden">
                <summary class="flex items-center bg-white/[0.02] justify-between px-2 py-1.5 cursor-pointer hover:bg-white/[0.03] transition-all duration-700">
                    <span class="text-[13px] pl-1.5 font-light text-white/60">Advanced options</span>
                    <span class="material-symbols-outlined font-light text-white/30 transition-transform group-open:rotate-180 ease-in-out transition-all duration-500">expand_more</span>
                </summary>
                <div class="p-4 pt-4 border-t border-white/5 flex flex-col gap-2.5">
                    <div class="flex flex-col gap-1.5">
                        <label for="room-code" class="text-xs font-medium text-white/60">Custom Room Code (optional)</label>
                        <input id="room-code" type="text" placeholder="e.g., ABC123" maxlength="6" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/40 text-white text-[13px] outline-none focus:border-accent/40 transition-colors"/>
                        <p class="text-[11px] text-muted/50">Left blank & we'll generate a random 6-character code.</p>
                        <div class="text-red-400 text-xs hidden" data-error="room-code"></div>
                    </div>

                    <div class="flex items-center justify-between pt-2 border-t border-white/5">
                        <div class="flex flex-col gap-0.5">
                            <span class="text-xs font-light text-white/60">Private Room</span>
                            <span class="text-[11px] text-muted/50">Require a password to join this session</span>
                        </div>
                        <label class="relative inline-flex h-5 w-9 cursor-pointer items-center rounded-full bg-white/10 transition-colors duration-500 has-[:checked]:bg-accent/80">
                            <input id="privateRoomToggle" type="checkbox" class="sr-only peer"/>
                            <span class="inline-block h-3.5 w-3.5 translate-x-0.5 rounded-full bg-white/50 shadow-sm transition-transform peer-checked:translate-x-5 peer-checked:bg-white"></span>
                        </label>
                    </div>

                    <div id="createRoomPasswordField" class="flex flex-col gap-1.5 hidden">
                        <label class="text-xs font-light text-white/60">Room Password</label>
                        <div class="relative w-full">
                            <input id="room-password" type="password" placeholder="••••••••" class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/40 text-[13px] text-white outline-none focus:border-accent/40 transition-colors"/>
                            <button type="button" id="toggle-password" class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center justify-center w-6 h-6 text-white/30 hover:text-white/60 transition-colors select-none">
                                <span class="material-symbols-outlined text-[18px]" id="pass-icon">visibility</span>
                            </button>
                        </div>
                        <div class="text-red-400 pl-0.5 text-xs hidden" data-error="room-password"></div>
                    </div>
                </div>
            </details>
        </div>

        <div class="flex items-center gap-3 mx-4 py-4 border-t border-white/5">
            <button class="modal-cancel flex-1 flex justify-center text-white items-center py-2.5 rounded-lg text-sm font-light bg-white/5 hover:bg-white/10 transition-colors">
                Cancel
            </button>
            <button id="create-room-submit" type="submit" class="flex-1 flex justify-center items-center gap-2 py-2.5 rounded-lg text-sm font-light bg-white/80 active:scale-[0.98]  text-black hover:bg-white/100 transition-colors">
                <span class="btn-spinner hidden w-4 h-4 border-2 border-black/30 border-t-black rounded-full animate-spin"></span>
                <span class="btn-text font-semibold">Create Room</span>
            </button>
        </div>
        
    </div>
</div>