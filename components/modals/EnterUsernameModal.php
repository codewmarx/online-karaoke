<?php
$roomCode = $roomCode ?? '';
?>

<div id="enter-username-modal" class="fixed inset-0 z-[100] flex bg-[#0a0a0a] animate-fade-in-up transition-all duration-700 select-none">
    
    <div class="hidden md:flex w-1/2 flex-col justify-between p-16 bg-gradient-to-br from-[#0c0c0e] to-[#050506] border-r border-white/5 relative overflow-hidden select-none">
    
    <div class="absolute top-8 left-8 w-72 h-72 bg-accent/5 rounded-full blur-3xl pointer-events-none"></div>

        <div class="my-auto max-w-[420px] z-10 w-full mt-5 flex flex-col justify-center">
            <div class="mb-4">
                <h1 class="text-4xl font-black text-white tracking-tight leading-[1.1] mb-2">
                    Claim <span class="bg-gradient-to-r from-accent via-accent to-accent/40 bg-clip-text text-transparent">your mic.</span><br>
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
                            <div class="w-[2px] h-2 bg-white/80 rounded-full animate-[pulse_0.8s_infinite_alternate]"></div>
                            <div class="w-[2px] h-3.5 bg-white/80 rounded-full animate-[pulse_0.5s_infinite_alternate]"></div>
                            <div class="w-[2px] h-2 bg-white/80 rounded-full animate-[pulse_0.7s_infinite_alternate]"></div>
                        </div>
                    </div>
                    <div class="flex-1 min-w-0">
                        <span class="text-[8px] font-black tracking-widest text-white/30 uppercase block mb-0.5">Now Playing</span>
                        <h3 class="text-sm font-bold text-white/70 tracking-tight truncate">All Too Well (10 Min Version)</h3>
                        <p class="text-[11px] text-white/40 truncate ">Taylor Swift</p>
                    </div>
                </div>

                <div class="flex flex-col gap-2 mb-4 px-1">
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/[0.03] flex items-center justify-center border border-white/5 flex-shrink-0">
                            <svg class="w-3 h-3 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                <circle cx="9" cy="7" r="4" />
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                            </svg>
                        </div>
                        <p class="text-xs text-white/50 tracking-wide">Anyone in the room can add songs</p>
                    </div>
                    
                    <div class="flex items-center gap-3">
                        <div class="w-6 h-6 rounded-full bg-white/[0.03] flex items-center justify-center border border-white/5 flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-white/40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M21 12a9 9 0 0 1-9 9c-1.6 0-3.1-.4-4.5-1.1L3 21l1.1-4.5C3.4 15.1 3 13.6 3 12a9 9 0 1 1 18 0Z" />
                                <path opacity="0.4" d="M8 12h0m4 0h0m4 0h0" stroke-width="2.5" />
                            </svg>
                        </div>
                        <p class="text-xs text-white/50 tracking-wide">Chat while the music plays</p>
                    </div>
                </div>

                <div class="mt-auto border border-white/5 bg-white/[0.01] rounded-xl p-3 flex items-center gap-4 group transition-colors hover:bg-white/[0.02]">
                    <div class="w-8 h-8 rounded-md bg-white/5 flex items-center justify-center border border-white/5 flex-shrink-0">
                        <svg class="w-4 h-5 text-white/40 group-hover:text-white/70 transition-colors" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <rect x="9" y="2" width="6" height="11" rx="3" />
                            <path opacity="0.4" d="M19 10v1a7 7 0 0 1-14 0v-1" />
                            <line opacity="0.4" x1="12" y1="18" x2="12" y2="22" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-white/60 tracking-tight">What are you waiting  for?</p>
                        <p class="text-[11px] text-white/30 mt-0.5">Tell us who you are and start singing!</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-3 z-5 relative">
                <span class="text-xs bg-white/[0.03] text-white/50 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Shared Queue</span>
                <span class="text-xs bg-white/[0.03] text-white/50 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Real-time Chat</span>
                <span class="text-xs bg-white/[0.03] text-white/50 border border-white/5 rounded-full px-4 py-1.5 font-medium tracking-wide shadow-sm hover:bg-white/5 transition-colors">Synced Audio</span>
            </div>
        </div>
    </div>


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