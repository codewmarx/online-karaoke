
<aside class="content-chat hidden peer-checked/chat:flex lg:flex flex-col border-l border-gray-200 dark:border-border-dark-2 bg-slate-50 dark:bg-[#131625] lg:col-start-3 lg:row-start-1 lg:row-span-2 overflow-hidden h-full">
    <div class="p-4 border-b border-gray-200 dark:border-border-dark-2 flex justify-between items-center">
        <h3 class="text-xs lg:text-sm font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wider">Live Chat</h3>
        <span class="flex h-2 w-2 relative">
            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
            <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
        </span>
    </div>
    <div class="flex-1 overflow-y-auto p-4 space-y-4 flex flex-col-reverse">
         <!-- chats -->
         <div class="flex gap-3">
            <div class="size-9 rounded-full flex items-center justify-center bg-slate-400 dark:bg-surface-dark-2">
                <span class="material-symbols-outlined text-slate-500 dark:text-slate-400 text-[20px]">person</span>
            </div>
            <div class="flex flex-col gap-1 max-w-[85%]">
                <div class="flex items-baseline gap-2">
                    <span class="text-xs font-bold text-slate-900 dark:text-white">Marko</span>
                    <span class="text-[10px] text-slate-400">10:32 PM</span>
                </div>
                <p class="text-sm text-slate-600 dark:text-slate-300 leading-relaxed bg-white dark:bg-[#1a1d2d] p-2.5 rounded-2xl rounded-tl-none border border-gray-100 dark:border-border-dark-2 shadow-sm">
                    Ano na, tara at mag relapse!
                </p>
            </div>
         </div>
    </div>
    <div class="p-3 lg:p-4 border-t border-gray-200 dark:border-border-dark-2 bg-white dark:bg-[#131625] shrink-0 pb-safe">
        <form class="flex items-center gap-2">
            <input type="text" placeholder="Type a message..." class="flex-1 bg-slate-100 dark:bg-[#1a1d2d] border-none rounded-full px-4 py-3 text-sm text-slate-900 dark:text-white placeholder:text-slate-500 focus:ring-2 focus:ring-surface-dark-2">
            <button type="submit" class="p-3 bg-gray-700 text-white rounded-full hover:bg-surface-dark/90 flex items-center justify-center shadow:lg dark:hover:bg-[#232948]">
                <span class="material-symbols-outlined text-[20px]">send</span>
            </button>
        </form>
    </div>
</aside>