<?php
$roomCode = $roomCode ?? '';
?>

<div id="enter-username-modal" class="enter-username-modal fixed inset-0 z-50 flex items-center justify-center p-4">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm"></div>
    <div class="relative w-full max-w-[420px] rounded-[14px] border border-white/5 bg-[#0a0a0a] shadow-2xl animate-fade-in-up overflow-hidden">

        <div class="flex items-center justify-between px-4 pt-5 pb-3">
            <div>
                <h2 class="text-[15px] font-medium text-white tracking-wide">Enter Username</h2>
            </div>
        </div>

        <div class="mx-4 border-t border-white/5 pb-3"></div>

        <div class="px-4 pb-4 flex flex-col gap-4">
            <div class="flex items-center justify-center gap-2 rounded-lg bg-white/[0.03] px-3 py-2 cursor-pointer hover:bg-white/[0.05] transition-colors" title="Click to copy room code">
                <span id="room-code-display" class="text-white font-mono tracking-[0.2em] text-[15px]">
                    <?= htmlspecialchars($roomCode, ENT_QUOTES) ?>
                </span>
                <button id="copy-room-code" class="flex items-center justify-center w-7 h-7 rounded-full bg-white/5 hover:bg-white/10 transition-colors" aria-label="Copy room code">
                    <span class="material-symbols-outlined text-[16px] text-white/60 hover:text-white">content_copy</span>
                </button>
            </div>
            <p class="text-[11px] text-center text-muted/50">Click code to copy</p>

            <div class="flex flex-col gap-2">
                <label for="username" class="text-xs font-light text-white/60">Choose Your Username</label>
                <input id="username" type="text" placeholder="e.g., Relapse Queen" maxlength="20" autocomplete="off" autofocus
                    class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/60 text-white text-[13px] outline-none focus:border-white/30 transition-colors"/>
                <div class="text-red-400 pl-0.5 text-xs hidden" data-error="username"></div>
            </div>

            <div id="enter-password-field" class="flex flex-col gap-2 max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-in-out">
                <label for="enter-room-password" class="text-xs font-light text-white/60">Room Password</label>
                <div class="relative w-full">
                    <input id="enter-room-password" type="password" placeholder="Enter password" autocomplete="off"
                        class="w-full px-3 py-1.5 rounded-lg bg-white/5 border border-white/5 placeholder:text-muted/40 text-[13px] text-white outline-none focus:border-accent/40 transition-colors"/>
                    <button type="button" id="enter-toggle-password" class="absolute right-2 top-1/2 -translate-y-1/2 flex items-center justify-center w-6 h-6 text-white/30 hover:text-white/60 transition-colors select-none">
                        <span class="material-symbols-outlined text-[18px]" id="enter-pass-icon">visibility</span>
                    </button>
                </div>
                <p class="text-[11px] pl-0.5 text-muted/50">This room requires a password</p>
                <div class="text-red-400 pl-0.5 text-xs hidden" data-error="enter-room-password"></div>
            </div>
        </div>

        <div class="flex items-center gap-3 mx-4 py-4 border-t border-white/5">
            <button id="enter-username-submit"
                class="flex-1 flex justify-center items-center gap-2 py-2.5 rounded-lg text-sm font-light bg-white/80 text-black hover:bg-white/100 transition-colors">
                <span class="btn-spinner hidden w-4 h-4 border-2 border-black/30 border-t-black rounded-full animate-spin"></span>
                <span class="btn-text font-semibold">Join Room</span>
            </button>
        </div>

    </div>
</div>