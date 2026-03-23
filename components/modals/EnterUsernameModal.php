<?php
  $roomCode = $roomCode ?? '';
?>

<div id="enter-username-modal" class="enter-username-modal fixed inset-0 z-50 flex items-center justify-center p-4">
  <div class="modal-backdrop absolute inset-0 bg-black/50 z-0"></div>
  <div class="modal-container relative w-full max-w-[420px] flex flex-col bg-[#111a22] rounded-2xl border border-[#233648] overflow-hidden animate-fade-in-up z-10">

    <div class="modal-header px-6 pt-6 pb-2">
      <h2 class="text-xl font-bold text-white">Enter Username</h2>
      <p class="text-[#92adc9] text-sm mt-1">
        Join the room by creating a username.
      </p>
    </div>

    <div class="modal-body px-6 py-4 flex flex-col gap-5">
      <div class="text-center flex flex-col gap-1.5">
        <!-- container -->
        <div id="copy-room-code" class="group flex items-center justify-center gap-2 rounded-lg bg-[#233648] px-3 py-2 cursor-pointer transition-colors duration-200 hover:bg-[#2a4156]" title="Click to copy room code">
          <span id="room-code-display" class="text-white font-mono tracking-[0.2em] text-[15px] pt-2 mb-2">
            <!-- dynamically added room code -->
            <?= htmlspecialchars($roomCode, ENT_QUOTES) ?>
          </span>
          <span class="material-symbols-outlined text-[20px] text-[#92adc9] transition-colors duration-200 group-hover:text-white">
            content_copy
          </span>
        </div>
        <p class="text-[13px] text-gray-400">Click to copy Room Code</p>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="username" class="text-white text-sm font-medium">
          Choose Your Username *
        </label>
        <input id="username" type="text" placeholder="ex. Relapse Queen" autofocus autocomplete="off" class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
        <p class="text-red-400 text-xs hidden" data-error="username"></p>
      </div>
      
      <div id="passwordField" class="flex flex-col gap-1.5 hidden">
        <label for="username" class="text-white text-sm font-medium">
          Room Password *
        </label>
        <input id="room-pass" type="password" name="password" placeholder="Enter room password" autocomplete="off"
        class="w-full rounded-lg bg-[#233648] border border-transparent placeholder-[#92adc9] text-white p-2 text-sm outline-none focus:border-emerald-500 focus:ring-1 focus:ring-[#137fec] transition-all">
        <p class="text-red-400 text-xs hidden" data-error="username"></p>
      </div>
    </div>

    <div class="modal-footer flex items-center justify-end px-6 py-5 bg-[#111a22] border-t border-[#233648]">
      <button
        id="enter-username-submit"
        class="flex items-center gap-2 px-5 py-2.5 rounded-lg text-sm font-medium bg-black text-white transition-all">
        <span class="btn-spinner hidden w-4 h-4 border-2 border-white/40 border-t-white rounded-full animate-spin"></span>
        <span class="btn-text">
          Join Room
        </span>
      </button>
    </div>

  </div>
</div>
