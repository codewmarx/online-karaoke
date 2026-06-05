<?php
$roomCode = $roomCode ?? '';
?>

<div id="enter-username-modal" class="fixed inset-0 z-[100] flex bg-[#0a0a0a] animate-fade-in-up transition-all duration-700 select-none">
    
    <div class="hidden md:flex w-1/2 flex-col justify-between p-16 bg-gradient-to-br from-[#0c0c0e] to-[#050506] border-r border-white/5 relative overflow-hidden select-none">
    
    <div class="absolute top-8 left-8 w-72 h-72 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="my-auto max-w-[420px] z-10 w-full mt-5 flex flex-col justify-center">
            <div class="mb-4">
                <h1 class="text-4xl font-black text-white tracking-tight leading-[1.1] mb-2">
                    Claim your mic.<br>
                    <span class="text-white/40">Drop the vibe.</span>
                </h1>
                <p class="text-xs text-white/40 leading-relaxed max-w-[340px]">
                    Everyone has its own vibe. Make your mark on it.<br>
                    The next song might be yours.
                </p>
            </div>

            <div class="w-full bg-white/[0.01] backdrop-blur-md border border-white/5 rounded-2xl p-5 shadow-2xl mb-5 flex flex-col relative overflow-hidden select-none">
    
                <div class="flex items-center gap-2 mb-4">
                    <div class="flex items-center gap-2">
                        <span class="w-1.5 h-1.5 rounded-full bg-white/60 animate-pulse shadow-[0_0_8px_rgba(255,255,255,0.5)]"></span>
                        <span class="text-[9px] font-inter tracking-widest text-white/40 uppercase">Live Room</span>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 bg-white/[0.02] border border-white/5 p-3 rounded-xl mb-4">
                    <div class="relative w-10 h-10 rounded-3xl overflow-hidden flex-shrink-0 shadow-md ring-1 ring-white/10">
                        <img src="<?= BASE_URL ?>/assets/img/all-too-well-icon.jpg" alt="Now Playing" class="w-full h-full object-cover opacity-70 grayscale-[10%]">
                        <div class="absolute inset-0 bg-black/30 flex items-center justify-center gap-[2px]">
                            <div class="w-[2px] h-2.5 bg-white/50 rounded-full animate-[pulse_0.8s_infinite_alternate]"></div>
                            <div class="w-[2px] h-4 bg-white/50 rounded-full animate-[pulse_0.5s_infinite_alternate]"></div>
                            <div class="w-[2px] h-2 bg-white/50 rounded-full animate-[pulse_0.7s_infinite_alternate]"></div>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[8px] font-black tracking-widest text-white/40 uppercase block mb-0.5">Now Playing</span>
                        <h3 class="text-sm font-bold text-white/90 tracking-tight truncate">All Too Well (10 Min Version)</h3>
                        <p class="text-[11px] text-white/40 truncate mt-0.5">Taylor Swift</p>
                    </div>
                </div>

                <!-- Who's Inside (The Social Proof) -->
                <div class="flex flex-col gap-3 mb-6 px-1">
                    <!-- Stat: Listeners -->
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/[0.03] flex items-center justify-center border border-white/5 flex-shrink-0">
                            <svg class="w-3 h-3 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" />
                            </svg>
                        </div>
                        <p class="text-xs text-white/50 tracking-wide"><span class="font-bold text-white/80">5 people</span> listening together</p>
                    </div>
                    
                    <!-- Stat: Chat -->
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/[0.03] flex items-center justify-center border border-white/5 flex-shrink-0">
                            <svg class="w-3 h-3 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.25 8.511c.884.284 1.5 1.128 1.5 2.097v4.286c0 1.136-.84 2.1-1.98 2.193-.34.027-.68.052-1.02.072v3.091l-3-3c-1.354 0-2.694-.055-4.02-.163a2.115 2.115 0 01-.825-.242m9.345-8.334a2.126 2.126 0 00-.476-.095 48.64 48.64 0 00-8.048 0c-1.131.094-1.976 1.057-1.976 2.192v4.286c0 .837.46 1.58 1.155 1.951m9.345-8.334V6.637c0-1.221-1.15-2.136-2.389-2.305a48.667 48.667 0 00-7.382 0c-1.239.169-2.389 1.084-2.389 2.305v1.373c0 1.214 1.144 2.122 2.37 2.296a48.12 48.12 0 005.474 0c1.226-.174 2.37-1.082 2.37-2.296z" />
                            </svg>
                        </div>
                        <p class="text-xs text-white/50 tracking-wide">Real-time chat is <span class="font-bold text-white/80">active</span></p>
                    </div>
                </div>

                <!-- The Hook (What happens after they join) -->
                <div class="mt-auto border border-dashed border-white/15 bg-white/[0.01] rounded-xl p-3 flex items-center gap-4 group transition-colors hover:bg-white/[0.03]">
                    <div class="w-8 h-8 rounded-md bg-white/5 flex items-center justify-center border border-white/5 flex-shrink-0">
                        <svg class="w-3.5 h-3.5 text-white/30 group-hover:text-white/60 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white/70 tracking-tight">Your spot is waiting</p>
                        <p class="text-[10px] text-white/30 mt-0.5">Claim your mic to queue the next track.</p>
                    </div>
                </div>

            </div>

            <div class="flex flex-wrap gap-2 z-5 relative">
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Shared Queue</span>
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Real-time Chat</span>
                <span class="text-xs bg-white/[0.03] text-white/60 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Synced Audio</span>
            </div>
        </div>
    </div>


    <!-- right side content -->
    <div class="w-full md:w-1/2 flex items-center justify-center p-8 relative">
        
        <div class="w-full max-w-[380px] flex flex-col bg-[#0a0a0a] animate-fade-in-up">

            <div class="absolute top-8 left-8 w-72 h-72 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>

            <div class="mb-8">
                <h2 class="text-2xl font-semibold text-white tracking-tight mb-2">Welcome</h2>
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