  
<?php
  require_once __DIR__ . '/../../config/app.php';

  use App\Helpers\Flash;

  $title = 'Karaoke Room - Sing Together, Anywhere';

  //scripts
  $scripts = '';
  // $scripts .= '<script src="' . BASE_URL . '/assets/js/components/snow-animation.js"></script>';
  $scripts .= '<script type="module" src="' . BASE_URL . '/assets/js/home.js"></script>';
  
  ob_start();

  $serverFlash = [
    'room_not_found' => Flash::pull('room_not_found'),
  ];

  require_once BASE_PATH . '/components/modals/CreateRoomModal.php';
  require_once BASE_PATH . '/components/modals/JoinRoomModal.php';
 
?>

<!-- navbar -->
<header class="sticky top-0 z-40 w-full border-b border-[#e6e8e7] dark:border-border-dark bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-md">

  <!-- snow kay christmas na -->
  <div class="snow"></div><div class="snow"></div><div class="snow"></div>
  <div class="snow"></div><div class="snow"></div><div class="snow"></div>
  <div class="snow"></div>
  
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-center justify-between h-16">
      <div class="flex items-center gap-3">
        <div class="relative flex items-center justify-center w-10 h-10 rounded-full
                    bg-gradient-to-br from-white/20 to-white/5
                    ring-1 ring-white/20">
          <span class="material-symbols-outlined text-xl
                      bg-gradient-to-r from-white to-gray-300
                      bg-clip-text text-transparent">
            mic
          </span>
        </div>
        <span class="text-lg sm:text-2xl font-extrabold tracking-tight
                    bg-gradient-to-r from-white to-gray-300
                    bg-clip-text text-transparent
                    drop-shadow-[0_1px_8px_rgba(255,255,255,0.15)]">
          KaraVibe
        </span>
      </div>
      <div class="flex items-center gap-4">
        <button class="hidden sm:flex
        text-slate-600 dark:text-text-secondary
        hover:text-primary dark:hover:text-primary
        font-medium text-sm
        transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]
        hover:scale-[1.04]">
          How It Works
        </button>
        <button class="hidden sm:flex
        text-slate-600 dark:text-text-secondary
        hover:text-primary dark:hover:text-primary
        font-medium text-sm
        transition-all duration-200 ease-[cubic-bezier(0.4,0,0.2,1)]
        hover:scale-[1.04]">
          Features
        </button>
        <button class="flex items-center justify-center h-10 px-5 rounded-full bg-primary hover:bg-primary-hover text-[#111714] text-sm font-bold transition-all hover:scale-105 shadow-[0_4px_20px_rgba(54,226,123,0.4)]">
          Get Started
        </button>
      </div>
    </div>
  </div>
</header>


<!-- hero section -->
<section class="relative w-full py-20 lg:py-32 flex flex-col items-center justify-center overflow-hidden">

  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute -top-40 left-1/2 -translate-x-1/2 
                w-[700px] h-[700px] 
                bg-gradient-to-r from-primary via-blue-500 to-purple-500 
                opacity-30 blur-[140px]">
    </div>
  </div>

  <div class="absolute inset-0 bg-black/30 backdrop-blur-[50%]"></div>
  <div class="container relative z-10 px-4 md:px-6 text-center max-w-4xl mx-auto">

    <div class="mb-8 animate-fade-in-up">
      <span class="text-xs sm:text-sm font-medium tracking-widest
                  text-primary uppercase">
        The Next Era of Karaoke
      </span>
    </div>

    <h1 class="text-5xl md:text-8xl font-black tracking-tight text-slate-900 dark:text-white mb-6 leading-[1.1]">
      Sing
      <span class="
        bg-gradient-to-r
        from-white
        via-white
        via-emerald-200
        to-blue-300
        bg-clip-text
        text-transparent
      ">
        Together,
      </span>
      <br />
      <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-emerald-400">
        Anywhere.
      </span>
    </h1>

    <p class="text-lg md:text-xl text-slate-600 dark:text-text-secondary max-w-5xl mx-auto mb-10 leading-relaxed">
      Turn any moment into a karaoke night.
      Sing together in 
      <span class="font-semibold bg-gradient-to-r from-primary to-emerald-400 bg-clip-text text-transparent">real-time</span>
      with friends, family, or coworkers and access millions of songs instantly. No downloads, No hassle.
    </p>

    <!-- create and join room buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4 w-full max-w-md mx-auto">
      <button id="open-create-room" class="w-full h-14 sm:h-12 px-6 sm:px-8 text-base sm:text-sm rounded-full bg-primary hover:bg-primary-hover text-[#111714] font-bold flex items-center justify-center gap-2 transition-all active:scale-95 hover:shadow-[0_0_20px_rgba(54,226,123,0.3)]">
        <span class="material-symbols-outlined text-[20px]">add_circle</span>
        Create Room
      </button>
      <button id="open-join-room" class="w-full h-14 sm:h-12 px-6 sm:px-8 text-base sm:text-sm rounded-full bg-white dark:bg-surface-dark border border-slate-200 dark:border-border-dark text-slate-900 dark:text-white font-semibold flex items-center justify-center gap-2 transition-all active:scale-95 hover:bg-slate-50 hover:shadow-[0_0_20px_rgba(54,226,123,0.3)]">
        <span class="material-symbols-outlined text-[20px]">login</span>
        Join Room
      </button>
    </div>

    <div class="mt-16 relative w-full aspect-video rounded-2xl overflow-hidden
                border border-white/10 shadow-[0_30px_120px_rgba(0,0,0,0.6)] transform transition-transform duration-500 hover:scale-[1.02]">
      <img
        src="<?= BASE_URL; ?>/assets/img/hero5.png"
        alt="Hero Image"
        class="absolute inset-0 w-full h-full object-cover"
      />

      <div class="absolute inset-0 bg-gradient-to-t
                  from-black/80
                  via-black/40
                  to-transparent">
      </div>
      <div class="absolute -top-24 left-1/2 -translate-x-1/2
                  w-[120%] h-[120%]
                  bg-[radial-gradient(circle_at_center,rgba(54,226,123,0.15),transparent_60%)]">
      </div>
      <div class="absolute bottom-6 left-1/2 -translate-x-1/2">
        <div class="flex items-center gap-3 px-6 py-3
                    rounded-full
                    bg-black/50 backdrop-blur-lg
                    border border-white/10
                    shadow-lg">
          <span class="relative flex h-2.5 w-2.5">
            <span class="absolute inline-flex h-full w-full rounded-full
                        bg-emerald-400 opacity-75 animate-ping"></span>
            <span class="relative inline-flex h-2.5 w-2.5 rounded-full
                         bg-emerald-500"></span>
          </span>
          <span class="text-sm font-small text-white/90 tracking-wide">
            Real-time rooms
          </span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- How It Works Section -->
<section id="how-it-works" class="min-h-screen flex flex-col items-center py-20 sm:py-28 bg-gradient-to-b from-black via-gray-900/50 to-black px-4 sm:px-6 relative">

  <!-- radial ambient para astig hehe -->
  <div class="absolute inset-0 bg-[radial-gradient(circle_at_top,_rgba(54,226,123,0.1),transparent_70%)] pointer-events-none"></div>

  <div class="container mx-auto max-w-6xl relative z-10 w-full">
    <div class="text-center mb-12 sm:mb-16">
      <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold mb-4 sm:mb-6 bg-gradient-to-r from-white via-white to-emerald-300 bg-clip-text text-transparent px-4">
        How It <span class="bg-gradient-to-r from-emerald-400 to-emerald-600 bg-clip-text text-transparent">Works</span>
      </h2>
      <p class="text-base sm:text-lg md:text-xl text-gray-300 max-w-2xl mx-auto leading-relaxed px-4">
        Getting started with KaraVibe is incredibly simple. Follow these three easy steps to start singing together in sync with your friends and family.
      </p>
    </div>

    <!-- steps grid -->
    <div class="max-w-5xl mx-auto grid gap-8 sm:gap-10 lg:gap-12 md:grid-cols-3">
      <!-- Step 1 -->
      <div class="text-center group flex flex-col items-center">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-xl sm:text-2xl font-bold mx-auto mb-4 sm:mb-6 group-hover:scale-110 transition-transform duration-300 shadow-2xl shadow-emerald-400/30">
            1
          </div>
          <div class="flex items-center justify-center p-3 w-12 h-12 sm:w-14 sm:h-14
                      bg-gradient-to-br from-emerald-400/20 to-emerald-600/20
                      rounded-[10px] backdrop-blur-sm
                      border border-emerald-400/30 shadow-lg mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-users w-6 h-6 sm:w-7 sm:h-7 lg:w-8 lg:h-8 text-emerald-500" aria-hidden="true">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
              <path d="M16 3.128a4 4 0 0 1 0 7.744"></path>
              <path d="M22 21v-2a4 4 0 0 0-3-3.87"></path>
              <circle cx="9" cy="7" r="4"></circle>
            </svg>
          </div>
        </div>
        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-white px-4">Create or Join</h3>
        <p class="text-gray-300 max-w-xs mx-auto leading-relaxed">
          Start a new session instantly or enter a 6-digit code to join your friends' karaoke party.
        </p>
      </div>

      <!-- Step 2 -->
      <div class="text-center group flex flex-col items-center">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-xl sm:text-2xl font-bold mx-auto mb-4 sm:mb-6 group-hover:scale-110 transition-transform duration-300 shadow-2xl shadow-emerald-400/30">
            2
          </div>
          <div class="flex items-center justify-center p-3 w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-emerald-400/20 to-emerald-600/20 rounded-[10px] backdrop-blur-sm border border-emerald-400/30 shadow-lg mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 sm:w-7 sm:h-7 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 19a8 8 0 100-16 8 8 0 000 16z"/>
            </svg>
          </div>
        </div>
        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-white px-4">Search & Play</h3>
        <p class="text-gray-300 max-w-xs mx-auto leading-relaxed">
          Our built-in YouTube search finds the best karaoke versions. Queue it up and grab the mic.
        </p>
      </div>

      <!-- Step 3 -->
      <div class="text-center group flex flex-col items-center">
        <div class="relative mb-6 sm:mb-8">
          <div class="w-14 h-14 sm:w-16 sm:h-16 lg:w-20 lg:h-20 bg-gradient-to-br from-emerald-400 to-emerald-600 rounded-full flex items-center justify-center text-xl sm:text-2xl font-bold mx-auto mb-4 sm:mb-6 group-hover:scale-110 transition-transform duration-300 shadow-2xl shadow-emerald-400/30">
            3
          </div>
          <div class="flex items-center justify-center p-3 w-12 h-12 sm:w-14 sm:h-14 bg-gradient-to-br from-emerald-400/20 to-emerald-600/20 rounded-[10px] backdrop-blur-sm border border-emerald-400/30 shadow-lg mx-auto">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 sm:w-7 sm:h-7 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"/>
              <path d="M19 10v2a7 7 0 01-14 0v-2"/>
              <line x1="12" y1="19" x2="12" y2="23"/>
              <line x1="8" y1="23" x2="16" y2="23"/>
            </svg>
          </div>
        </div>
        <h3 class="text-lg sm:text-xl font-bold mb-3 sm:mb-4 text-white px-4">Sing Together</h3>
        <p class="text-gray-300 max-w-xs mx-auto leading-relaxed">
          Lyrics and audio stay perfectly synchronized for everyone, no matter where they are.
        </p>
      </div>
    </div>
  </div>
</section>


<!-- why choose karavibe section -->
<section id="why-karavibe" class="relative min-h-screen flex items-center py-20 sm:py-24 px-4 sm:px-6 overflow-hidden bg-gradient-to-b from-black via-gray-900/60 to-black">
  
  <div
    class="absolute top-0 left-0 right-0 h-32 sm:h-40
           pointer-events-none
           bg-gradient-to-b from-black via-black/90">
  </div>
   <div
    class="absolute inset-0 pointer-events-none
           bg-[radial-gradient(ellipse_at_center,_rgba(54,226,123,0.18),transparent_80%)]">
  </div>
  <div
    class="absolute inset-0 pointer-events-none
           bg-[radial-gradient(ellipse_at_top_left,_rgba(34,211,153,0.10),transparent_75%)]">
  </div>
  <div
    class="absolute inset-0 pointer-events-none
           bg-[radial-gradient(ellipse_at_top_right,_rgba(168,85,247,0.04),transparent_82%)]">
  </div>
  <div
    class="absolute inset-0 pointer-events-none
           bg-gradient-to-b from-transparent via-transparent to-emerald-400/8">
  </div>

  <div class="absolute inset-0 bg-black/15 backdrop-blur-[50%]"></div>

     <div class="relative z-10 max-w-7xl mx-auto w-full">
      <div class="text-center mb-12 sm:mb-16 md:mb-20 px-4">
        <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-5 bg-gradient-to-r from-white via-white to-emerald-200 bg-clip-text text-transparent">
          Why Choose
          <span class="text-emerald-400">
            KaraVibe
          </span>
        </h2>
        <p class="text-base sm:text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
          Built for real connection — not just playlists. KaraVibe brings friends together through music, perfectly synced, wherever they are.
        </p>
      </div>

      <!-- features -->
       <div class="grid gap-6 sm:gap-8 md:grid-cols-2 lg:grid-cols-3 max-w-6xl mx-auto">
        <!-- feature card-1 -->
         <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
          <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
          <div class="relative z-10">
            <svg 
              xmlns="http://www.w3.org/2000/svg"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="1.8"
              stroke-linecap="round"
              stroke-linejoin="round"
              class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300">
              <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
              <circle cx="9" cy="7" r="4" />
              <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
              <path d="M16 3.13a4 4 0 0 1 0 7.75" />
            </svg>

            <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
              Real-time Togetherness
            </h3>
            <p class="text-gray-300 leading-relaxed">
              Sing, listen, and react in perfect sync that feels like everyone's in the same room.
            </p>
          </div>
         </div>
         
          <!-- feature card-2 -->
          <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
            <div class="relative z-10">
              <svg class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M9 18V5l12-2v13" />
                <circle cx="6" cy="18" r="3" />
                <circle cx="18" cy="16" r="3" />
              </svg>
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                Endless Song Choices
              </h3>
              <p class="text-gray-300 leading-relaxed">
                Powered by YouTube, so you’ll never run out of songs to sing.
              </p>
            </div>
          </div>

          <!-- feature card-3 -->
          <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
            <div class="relative z-10">
              <svg class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M12 2v20M2 12h20" />
              </svg>
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                Instant Setup
              </h3>
              <p class="text-gray-300 leading-relaxed">
                No downloads. No friction. Create a room and start singing in seconds.
              </p>
            </div>
          </div>

          <!-- feature card-4 -->
          <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
            <div class="relative z-10">
              <svg class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M12 3l8 4v5c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V7l8-4z" />
              </svg>
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                Private & Secure Rooms
              </h3>
              <p class="text-gray-300 leading-relaxed">
                Only invited friends can join your sessions. Your safety is a top priority.
              </p>
            </div>
          </div>

          <!-- feature card-5 -->
          <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
            <div class="relative z-10">
              <svg class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300" xmlns="http://www.w3.org/2000/svg" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path d="M11 4v16M7 8v8M15 6v12M19 10v4" />
              </svg>
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                Built for Live Energy
              </h3>
              <p class="text-gray-300 leading-relaxed">
                Designed to feel alive through reactions, rhythm, and shared moments.
              </p>
            </div>
          </div>

          <!-- feature card-6 -->
          <div class="group relative rounded-xl p-6 sm:p-7 lg:p-8 bg-gradient-to-br from-[#0f1f18]/80 to-[#0a1410]/80 border border-emerald-400/15 backdrop-blur-md hover:border-emerald-400/40 transition-all duration-300 overflow-hidden">
            <div class="absolute inset-0 opacity-0 group-hover:opacity-100 bg-gradient-to-br from-emerald-400/5 to-transparent transition-opacity duration-300"></div>
            <div class="relative z-10">
              <svg class="w-9 h-9 text-emerald-400 mb-5 group-hover:scale-110 transition-transform duration-300"
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="3" />
                <path d="M6 19c0-3 12-3 12 0" />
                <circle cx="6" cy="9" r="2.5" />
                <path d="M2.5 19c0-2.2 5-2.2 5 0" />
                <circle cx="18" cy="9" r="2.5" />
                <path d="M16.5 19c0-2.2 5-2.2 5 0" />
              </svg>
              <h3 class="text-lg sm:text-xl font-bold text-white mb-2">
                Feel Everyone in the Room
              </h3>
              <p class="text-gray-300 leading-relaxed">
                See who’s singing, reacting, and cheering in real time so it never feels empty or passive.
              </p>
            </div>
          </div>
       </div>
     </div>
</section>


<!-- Use Cases Section -->
<section id="use-cases" class="relative min-h-screen py-20 sm-py-24 px-4 sm:px-6 overflow-hidden bg-gradient-to-b from-black via-gray-900/50 to-black">

  <div class="absolute top-0 left-0 right-0 h-32 sm:h-40 pointer-events-none bg-gradient-to-b from-black via-black/90"></div>
  <div class="absolute inset-0 pointer-events-none bg-[radial-gradient(ellipse_at_center,_rgba(54,226,123,0.14),transparent_80%)]"></div>
  <div class="absolute inset-0 pointer-events-none bg-gradient-to-b from-transparent via-transparent to-emerald-400/8"></div>
  <div class="absolute inset-0 bg-black/15 backdrop-blur-[50%]"></div>

  <div class="absolute inset-0 pointer-events-none">
    <div class="absolute -top-32 left-1/3 w-[500px] h-[500px] bg-emerald-400/10 blur-[120px] rounded-full"></div>
  </div>

  <div class="relative z-10 max-w-5xl mx-auto w-full">
    <div class="text-center mb-12 sm:mb-16 md:mb-20 px-4">
      <h2 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mb-5 text-white text-transparent bg-clip-text">
        Made for these  
        <span class="text-emerald-400">
          Moments
        </span>
      </h2>
      <p class="text-base sm:text-lg md:text-xl text-gray-300 max-w-3xl mx-auto leading-relaxed">
        Whether you’re killing time, hanging out, or bringing everyone together — KaraVibe fits right in.
      </p>
    </div>

    <div class="grid gap-10 sm-gap-10 md:grid-cols-2">
      <!-- contents -->
      <div class="flex items-start gap-4 group">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/15 border border-emerald-400/30 text-emerald-400 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg"
            class="w-6 h-6"
            fill="none"
            viewBox="0 0 24 24"
            stroke="currentColor"
            stroke-width="1.8">
            <path stroke-linecap="round" 
            stroke-linejoin="round"
            d="M12 8v4l3 2M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
          </svg>
        </div>
        <div>
          <h3 class="text-lg sm:text-xl font-bold text-white mb-2">Bored at Home
          </h3>
          <p class="text-gray-300 leading-relaxed">
            Open KaraVibe and sing your favorite song when you want something fun to do.
          </p>
        </div>
      </div>

      <div class="flex items-start gap-4 group">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/15 border border-emerald-400/30 text-emerald-400 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <svg 
            xmlns="http://www.w3.org/2000/svg"
            class="w-6 h-6" 
            fill="none" 
            viewBox="0 0 24 24" 
            stroke="currentColor" 
            stroke-width="1.8">
            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
            <circle cx="9" cy="7" r="4" />
            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
          </svg>
        </div>
        <div>
          <h3 class="text-lg sm:text-xl font-bold text-white mb-2">Friends’ Hangout
          </h3>
          <p class="text-gray-300 leading-relaxed">
            Invite friends for a spontaneous karaoke night, even if they’re miles away.
          </p>
        </div>
      </div>

      <div class="flex items-start gap-4 group">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/15 border border-emerald-400/30 text-emerald-400 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" 
            class="w-6 h-6"
            fill="none" 
            viewBox="0 0 24 24" 
            stroke="currentColor" 
            stroke-width="1.8">
            <path stroke-linecap="round" 
            stroke-linejoin="round" 
            d="M3 12l9-9 9 9M4 10v10h6v-6h4v6h6V10"/>
          </svg>
        </div>
        <div>
          <h3 class="text-lg sm:text-xl font-bold text-white mb-2">Family Fun
          </h3>
          <p class="text-gray-300 leading-relaxed">
            Turn a weekend evening into a relaxed singing session for the whole family.
          </p>
        </div>
      </div>

      <div class="flex items-start gap-4 group">
        <div class="w-12 h-12 flex items-center justify-center rounded-xl bg-emerald-400/15 border border-emerald-400/30 text-emerald-400 shrink-0 group-hover:scale-110 transition-transform duration-300">
          <svg xmlns="http://www.w3.org/2000/svg" 
            class="w-9 h-9"
            fill="none"  
            viewBox="0 0 24 24" 
            stroke="currentColor" 
            stroke-width="1.8">
            <path stroke-linecap="round" 
            stroke-linejoin="round"
            d="M14.752 11.168l-5.197-3.026A1 1 0 008 9.026v5.948a1 1 0 001.555.832l5.197-3.026a1 1 0 000-1.664z"/>
          </svg>
        </div>
        <div>
          <h3 class="text-lg sm:text-xl font-bold text-white mb-2">Quick Sing-Along
          </h3>
          <p class="text-gray-300 leading-relaxed">
            Pick any YouTube track and start singing instantly with no setup.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- CTA Section -->
<section class="w-full py-20 px-4">
  <div class="max-w-5xl mx-auto rounded-[2.5rem] bg-surface-dark border border-border-dark overflow-hidden relative">
    <div class="absolute inset-0 pointer-events-none opacity-30 bg-[url('https://www.transparenttextures.com/patterns/cubes.png')] mix-blend-overlay"></div>
    <div class="absolute -right-20 -top-20 w-80 h-80 bg-primary/20 rounded-full blur-[80px]"></div>
    <div class="relative z-10 flex flex-col items-center justify-center text-center py-16 px-6">
      <h2 class="text-3xl md:text-5xl font-black text-white mb-6">Ready to break the silence?</h2>
      <p class="text-text-secondary text-lg max-w-xl mb-10">Join thousands of impromptu concerts happening right now. It's free and fun.</p>
      <button class="h-14 px-10 rounded-full bg-primary hover:bg-primary-hover text-[#111714] text-lg font-bold transition-all hover:scale-105 shadow-[0_4px_20px_rgba(54,226,123,0.4)]">
        Start Singing Now
      </button>
    </div>
  </div>
</section>


<?php

  $content = ob_get_clean();
  require_once BASE_PATH . '/layouts/RootLayout.php';

?>
 