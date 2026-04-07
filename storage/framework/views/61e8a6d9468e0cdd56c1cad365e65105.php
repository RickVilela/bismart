
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin'); ?> — BI Smart Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased flex min-h-screen" style="background:#0c0920; color:#ede8ff;">

<div class="bg-noise" aria-hidden="true"></div>
<div class="orb orb-1" aria-hidden="true"></div>
<div class="orb orb-2" aria-hidden="true"></div>


<aside class="hidden lg:flex flex-col w-64 min-h-screen flex-shrink-0 relative z-10 sticky top-0 h-screen overflow-y-auto"
       style="background:rgba(6,4,18,.9); border-right:1px solid rgba(139,92,246,.18);">

    
    <div class="flex items-center gap-3 px-6 py-6 border-b" style="border-color:rgba(139,92,246,.15);">
        <div class="w-9 h-9 rounded-xl flex items-center justify-center text-lg flex-shrink-0"
             style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">📊</div>
        <div>
            <div class="font-bold text-white text-[14px] leading-tight">BI Smart Lab</div>
            <div class="text-[10px] tracking-widest uppercase" style="color:rgba(226,213,255,.4);">Painel Admin</div>
        </div>
    </div>

    
    <nav class="flex flex-col gap-1 px-3 py-4 flex-1">
        <?php
        $navItems = [
            ['route' => 'admin.dashboard',         'label' => 'Dashboard',    'icon' => '🏠'],
            ['route' => 'admin.models.index',       'label' => 'Modelos BI',   'icon' => '📊'],
            ['route' => 'admin.testimonials.index', 'label' => 'Depoimentos',  'icon' => '💬'],
            ['route' => 'admin.contacts.index',     'label' => 'Mensagens',    'icon' => '📩'],
        ];
        ?>
        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($item['route'])); ?>"
           class="sidebar-link flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium no-underline transition-all duration-200
                  <?php echo e(request()->routeIs($item['route']) || (str_contains($item['route'], 'models') && request()->routeIs('admin.models.*'))
                     || (str_contains($item['route'], 'testimonials') && request()->routeIs('admin.testimonials.*'))
                     ? 'active' : 'text-white/50 hover:text-white hover:bg-white/8'); ?>">
            <span class="text-base w-5 text-center"><?php echo e($item['icon']); ?></span>
            <?php echo e($item['label']); ?>

        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div class="my-3 border-t" style="border-color:rgba(139,92,246,.15);"></div>

        <a href="<?php echo e(route('home')); ?>" target="_blank"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium no-underline transition
                  text-white/50 hover:text-white hover:bg-white/8">
            <span class="text-base w-5 text-center">🌐</span> Ver Site
        </a>
    </nav>

    
    <div class="px-4 py-5 border-t" style="border-color:rgba(139,92,246,.15);">
        <div class="text-xs mb-3" style="color:rgba(226,213,255,.4);">
            <span class="text-white/70 font-medium"><?php echo e(Auth::user()->name ?? 'Admin'); ?></span>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-medium
                           transition text-white/50 hover:text-white hover:bg-white/8 border"
                    style="border-color:rgba(139,92,246,.18);">
                🚪 Sair
            </button>
        </form>
    </div>
</aside>


<div class="flex-1 flex flex-col min-w-0 relative z-10">

    
    <div class="lg:hidden flex items-center justify-between px-5 py-4 border-b sticky top-0 z-40"
         style="background:rgba(6,4,18,.92); backdrop-filter:blur(20px); border-color:rgba(139,92,246,.18);">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-base"
                 style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">📊</div>
            <span class="font-bold text-white text-sm">BI Smart Lab Admin</span>
        </div>
        <button id="adminMobileBtn" class="p-2 rounded-lg hover:bg-white/10 transition">
            <span class="text-white/70 text-lg">☰</span>
        </button>
    </div>

    
    <div id="adminMobileDrawer"
         class="lg:hidden fixed inset-y-0 left-0 z-50 w-64 translate-x-[-100%] transition-transform duration-300
                flex flex-col pt-4 pb-6 px-3"
         style="background:rgba(6,4,18,.97); border-right:1px solid rgba(139,92,246,.18);">
        <button id="adminMobileClose" class="absolute top-4 right-4 w-9 h-9 rounded-xl flex items-center justify-center hover:bg-white/10 text-white/60 text-xl transition">✕</button>
        <div class="flex items-center gap-3 px-3 py-3 mb-4">
            <div class="w-9 h-9 rounded-xl flex items-center justify-center" style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">📊</div>
            <div class="font-bold text-white text-sm">Painel Admin</div>
        </div>
        <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($item['route'])); ?>"
           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium no-underline mb-1 transition text-white/60 hover:text-white hover:bg-white/8">
            <span><?php echo e($item['icon']); ?></span> <?php echo e($item['label']); ?>

        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div id="adminMobileBg" class="lg:hidden fixed inset-0 z-40 bg-black/60 hidden"></div>

    <main class="flex-1 p-6 md:p-8 overflow-x-hidden">

        
        <?php if(session('success')): ?>
        <div data-alert class="flex items-center gap-3 px-5 py-4 rounded-2xl mb-6 text-sm font-medium"
             style="background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.25); color:#86efac;">
            ✅ <?php echo e(session('success')); ?>

        </div>
        <?php endif; ?>
        <?php if(session('error')): ?>
        <div data-alert class="flex items-center gap-3 px-5 py-4 rounded-2xl mb-6 text-sm font-medium"
             style="background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.25); color:#fca5a5;">
            ❌ <?php echo e(session('error')); ?>

        </div>
        <?php endif; ?>

        <?php echo $__env->yieldContent('content'); ?>
    </main>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
<script>
const adminBtn   = document.getElementById('adminMobileBtn');
const adminClose = document.getElementById('adminMobileClose');
const adminBg    = document.getElementById('adminMobileBg');
const drawer     = document.getElementById('adminMobileDrawer');
adminBtn?.addEventListener('click',  () => { drawer.classList.remove('translate-x-[-100%]'); adminBg.classList.remove('hidden'); });
adminClose?.addEventListener('click',() => { drawer.classList.add('translate-x-[-100%]');    adminBg.classList.add('hidden'); });
adminBg?.addEventListener('click',   () => { drawer.classList.add('translate-x-[-100%]');    adminBg.classList.add('hidden'); });
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\projects\bismart-landing\resources\views/layouts/admin.blade.php ENDPATH**/ ?>