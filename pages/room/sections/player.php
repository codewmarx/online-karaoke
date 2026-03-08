<?php

$nowPlaying = [
    'title'     => 'Multo',
    'artist'    => 'Cup of Joe',
    'thumbnail' => 'https://i.ytimg.com/vi/BrGElm2d9ck/maxresdefault.jpg'
];

?>

<div class="shrink-0 w-full bg-black lg:col-start-2 lg:row-start-1 lg:border-b lg:border-gray-200 lg:dark:border-border-dark-2 relative z-20 group">
    <div class="w-full aspect-video relative overflow-hidden bg-black shadow-lg">
        <div class="absolute inset-0 bg-cover bg-center opacity-60" style='background-image: url("<?= htmlspecialchars($nowPlaying['thumbnail']) ?>");'>
        </div>

        <div class="absolute inset-0 bg-gradient-to-t from-black via-black/40 to-transparent"></div>

        <div class="absolute inset-0 flex items-center justify-center">
            <button class="size-16 lg:size-20 rounded-full bg-white/10 backdrop-blur-sm border border-white/20 flex items-center justify-center text-white hover:bg-background-dark-2 hover:border-background-dark-2 hover:scale-110 transition-all duration-300">
                <span class="material-symbols-outlined text-[32px] lg:text-[30px]">play_arrow</span>
            </button>
        </div>

        <div class="absolute inset-x-0 bottom-0 p-4 lg:p-6 bg-gradient-to-t from-black to-transparent">
            <div class="flex items-end justify-between mb-3 lg:mb-4">
                <div class="min-w-0 pr-4">
                    <h2 class="text-lg lg:text-2xl font-bold text-white mb-0.5 truncate">
                        <?= htmlspecialchars($nowPlaying['title']) ?>
                    </h2>
                    <p class="text-xs lg:text-base text-slate-300 font-medium truncate">
                        <?= htmlspecialchars($nowPlaying['artist']) ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>