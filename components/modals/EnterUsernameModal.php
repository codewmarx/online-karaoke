<?php
$roomCode = $roomCode ?? '';
?>

<div id="enter-username-modal" class="fixed inset-0 z-[100] flex bg-[#0a0a0a] animate-fade-in-up transition-all duration-700 select-none">
    
    <!-- left side content -->
    <div class="hidden md:flex w-1/2 flex-col justify-between p-16 bg-gradient-to-br from-[#0c0c0e] to-[#050506] border-r border-white/5 relative overflow-hidden">
        
        <div class="absolute top-8 left-8 w-72 h-72 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="my-auto max-w-[460px] z-10">
            <h1 class="text-4xl font-black text-white tracking-tight leading-[1.1] mb-4">
                Claim your mic.<br>
                <span class="text-white/40">Drop the vibe.</span>
            </h1>
            
            <p class="text-sm text-white/50 leading-relaxed mb-10">
                Everyone has its own vibe. Make your mark on it.<br>
                Curious what's playing? Take the mic now.
            </p>

            <div class="w-full bg-white/[0.02] backdrop-blur-md border border-white/5 rounded-2xl p-5 shadow-2xl mb-10">
                <div class="flex items-center gap-4 mb-5">
                    <img src="<?= BASE_URL ?>/assets/img/all-too-well-icon.jpg" alt="Now Playing" class="w-12 h-12 rounded-lg object-cover shadow-md">
                    <div>
                        <h3 class="text-sm font-semibold text-white tracking-tight">All Too Well (10 Min Version)</h3>
                        <p class="text-xs text-white/40 mt-0.5">Taylor Swift</p>
                    </div>
                    <span class="ml-auto flex h-2 w-2 relative">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
                    </span>
                </div>
                
                <div class="space-y-2 py-2">
                    <p class="text-sm font-bold tracking-tight">
                        <span class="text-accent">And I was thinking on the drive down,</span> 
                        <span class="text-white/20">anytime now...</span>
                    </p>
                    <div class="w-full bg-white/5 h-1 rounded-full overflow-hidden mt-4">
                        <div class="bg-accent h-full w-[68%] rounded-full"></div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap gap-2 z-5">
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide">Shared Queue</span>
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide">Real-time Chat</span>
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide">Synced Audio</span>
            </div>
        </div>
    </div>


    <!-- right side content -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 relative">
        
        <div class="w-full max-w-[380px] flex flex-col bg-[#0a0a0a] animate-fade-in-up">

            <div class="absolute top-8 left-8 w-72 h-72 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-white tracking-tight mb-2">Join Session</h2>
                <p class="text-sm text-white/40">You're about to enter a live room. Choose how others will see you.</p>
            </div>

            <form id="enter-username-form" class="flex flex-col gap-5">
                
                <div id="copy-room-code" class="flex items-center justify-between rounded-lg bg-white/[0.02] border border-white/5 px-4 py-2 cursor-pointer hover:bg-white/[0.04] transition-colors group" title="Click to copy room code">
                    <div>
                        <p class="text-[10px] text-white/40 uppercase tracking-wider mb-1">Room Code</p>
                        <span id="room-code-display" class="text-white items-center text-center font-intern tracking-[0.2em] text-lg font-medium">
                            <?= htmlspecialchars($roomCode, ENT_QUOTES) ?>
                        </span>
                    </div>
                    <button type="button" class="flex items-center justify-center w-8 h-8 rounded-full bg-white/5 group-hover:bg-white/10 transition-colors" aria-label="Copy room code">
                        <span class="material-symbols-outlined text-[16px] text-white/60 group-hover:text-white">content_copy</span>
                    </button>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="username" class="text-xs font-medium text-white/60 pl-1">Username</label>
                    <input id="username" type="text" placeholder="e.g., Relapse Queen" maxlength="20" autocomplete="off" autofocus
                        class="w-full px-4 py-3 rounded-lg bg-white/5 border border-transparent placeholder:text-white/20 text-white text-sm outline-none focus:border-accent/40 focus:bg-white/[0.07] transition-all"/>
                    <div class="text-red-400 pl-1 text-xs hidden" data-error="username"></div>
                </div>

                <div id="enter-password-field" class="flex flex-col gap-2 max-h-0 opacity-0 overflow-hidden transition-all duration-300 ease-in-out">
                    <label for="enter-room-password" class="text-xs font-medium text-white/60 pl-1">Room Password</label>
                    <div class="relative w-full">
                        <input id="enter-room-password" type="password" placeholder="Enter password" autocomplete="off"
                            class="w-full px-4 py-3 rounded-xl bg-white/5 border border-transparent placeholder:text-white/20 text-sm text-white outline-none focus:border-accent/40 focus:bg-white/[0.07] transition-all room-password-input"/>
                        <button type="button" class="password-toggle-btn absolute right-3 top-1/2 -translate-y-1/2 flex items-center justify-center w-8 h-8 text-white/30 hover:text-white/60 transition-colors select-none">
                            <span class="material-symbols-outlined text-[18px] password-icon">visibility</span>
                        </button>
                    </div>
                    <div class="text-red-400 pl-1 text-xs hidden" data-error="enter-room-password"></div>
                </div>

                <button type="submit" id="enter-username-submit"
                    class="w-full flex justify-center items-center gap-2 py-3.5 mt-2 rounded-xl text-sm font-semibold bg-white text-black hover:bg-gray-200 transition-colors shadow-[0_0_20px_rgba(255,255,255,0.1)] hover:shadow-[0_0_25px_rgba(255,255,255,0.2)]">
                    <span class="btn-spinner hidden w-4 h-4 border-2 border-black/30 border-t-black rounded-full animate-spin"></span>
                    <span class="btn-text">Enter Lounge</span>
                </button>

            </form>
        </div>
    </div>
</div>