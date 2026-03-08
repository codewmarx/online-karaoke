
<div class="bg-background-light dark:bg-background-dark h-screen flex flex-col overflow-hidden">

    <?php require __DIR__ . '/sections/header.php'; ?>

    <main class="flex-1 relative flex flex-col lg:grid lg:grid-cols-[280px_1fr_340px] lg:grid-rows-[min-content_1fr] overflow-hidden">

        <!-- mobile tab state -->
        <input checked class="peer/queue hidden" id="tab_queue" name="mobile_tab" type="radio"/>
        <input class="peer/chat hidden" id="tab_chat" name="mobile_tab" type="radio"/>
        <input class="peer/participants hidden" id="tab_participants" name="mobile_tab" type="radio">

        <?php require __DIR__ . '/sections/player.php'; ?>
        <?php require __DIR__ . '/sections/mobile-tabs.php'; ?>
        <?php require __DIR__ . '/sections/queue.php'; ?>
        <?php require __DIR__ . '/sections/chats.php'; ?>
        <?php require __DIR__ . '/sections/participants.php'; ?>

    </main>

</div> 
