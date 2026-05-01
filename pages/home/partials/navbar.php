
<nav id="navbar" class="fixed max-h-[64px] top-0 left-0 right-0 z-50 bg-black/95 backdrop-blur">
    <div class="max-w-[1152px] mx-auto px-6">

        <div class="flex items-center justify-between h-16 border-b border-border/50 w-auto">        
            <!-- logo -->
            <a href="#" class="text-white text-[18px] font-extrabold tracking-[-0.5px]">
                KV
            </a>
            
            <!-- nav links -->
            <div class="hidden sm:flex items-center gap-8">
                <a href="#" class="text-muted hover:text-white text-sm transition duration-200">Home</a>
                <a href="#" class="text-muted hover:text-white text-sm transition duration-200">How It Works</a>
                <a href="#" class="text-muted hover:text-white text-sm transition duration-200">Features</a>
                <a href="#" class="text-white text-[13px] font-semibold px-4 py-2 bg-element border border-border-md rounded-lg">Login</a>
            </div>      
            <!-- mobile hamburger -->
            <button id="menuBtn" class="sm:hidden flex flex-col gap-[5px] p-2">
                <span class="w-[22px] h-[2px] bg-white"></span>
                <span class="w-[22px] h-[2px] bg-white"></span>
                <span class="w-[22px] h-[2px] bg-white"></span>
            </button>       
        </div>      
        <!-- mobile menu -->
        <div id="mobileMenu" class="mobile-menu flex-col border-b border-border bg-black/95 backdrop-blur border-border rounded-xl py-4">
            <a href="#" class="px-6 py-3 text-muted hover:text-white border-b border-border">Home</a>
            <a href="#" class="px-6 py-3 text-muted hover:text-white border-b border-border">How It Works</a>
            <a href="#" class="px-6 py-3 text-muted hover:text-white border-b border-border">Features</a>
            <a href="#" class="mx-6 mt-3 py-3 text-center text-white bg-element border border-border-md rounded-lg">
                Login
            </a>
        </div>      

    </div>
</nav>

<script>
    const btn = document.getElementById('menuBtn');
    const menu = document.getElementById('mobileMenu');
    const navbar = document.getElementById('navbar');

    function openMenu() {
        menu.classList.add('open');
        btn.classList.add('open');
    }

    function closeMenu() {
        menu.classList.remove('open');
        btn.classList.remove('open');
    }

    function toggleMenu() {
        const isOpen = menu.classList.contains('open');

        if (isOpen) {
            closeMenu();
        } else {
            openMenu();
        }
    }

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleMenu();
    });

    document.addEventListener('click', (e) => {
        if (!navbar.contains(e.target)) {
            closeMenu();
        }
    });

    // close when clicking a link
    menu.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', closeMenu);
    });
    
</script>