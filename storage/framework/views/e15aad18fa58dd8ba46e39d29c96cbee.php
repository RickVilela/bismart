
<!DOCTYPE html>
<html lang="pt-BR" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="description" content="BI Smart Lab – Consultoria em Power BI. Dashboards interativos integrados ao seu ERP.">
    <title><?php echo $__env->yieldContent('title', 'BI Smart Lab – Análise Inteligente de Dados'); ?></title>

    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"SF Pro Text"', '"Segoe UI"', 'sans-serif'],
                        display: ['"Plus Jakarta Sans"', '-apple-system', 'BlinkMacSystemFont', '"SF Pro Display"', '"Segoe UI"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            deep:    '#060412',
                            navy:    '#0c0920',
                            primary: '#4f0d9e',
                            violet:  '#7c3aed',
                            purple:  '#8b5cf6',
                            soft:    '#a78bfa',
                            magenta: '#c026d3',
                        }
                    },
                    backgroundImage: {
                        'grad-brand': 'linear-gradient(135deg, #4f0d9e, #c026d3)',
                        'grad-text':  'linear-gradient(90deg, #8b5cf6, #c026d3, #f97316)',
                    },
                    boxShadow: {
                        'brand':    '0 8px 32px rgba(79,13,158,.38)',
                        'brand-lg': '0 20px 60px rgba(79,13,158,.48)',
                    }
                }
            }
        }
    </script>

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">

    
    <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="font-sans antialiased min-h-screen" style="background:#060412; color:#ede8ff;">


<div class="bg-noise" aria-hidden="true"></div>
<div class="orb orb-1" aria-hidden="true"></div>
<div class="orb orb-2" aria-hidden="true"></div>
<div class="orb orb-3" aria-hidden="true"></div>
<div class="scroll-progress" id="scrollProgress" aria-hidden="true"></div>


<nav id="mainNav"
     class="fixed top-0 left-0 right-0 z-50 flex items-center justify-between px-6 md:px-14 py-4
            transition-all duration-300"
     style="background:rgba(6,4,18,.72); backdrop-filter:blur(24px); border-bottom:1px solid rgba(139,92,246,.18);">

    
    <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-3 no-underline">
        <div class="w-10 h-10 rounded-xl flex items-center justify-center text-xl flex-shrink-0"
             style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 4px 18px rgba(139,92,246,.4);">
            📊
        </div>
        <div>
            <div class="font-bold text-white text-[15px] leading-tight tracking-tight">BI Smart Lab</div>
            <div class="text-[10px] tracking-widest uppercase" style="color:rgba(226,213,255,.5);">Análise Inteligente de Dados</div>
        </div>
    </a>

    
    <div class="hidden md:flex items-center gap-1">
        <?php $__currentLoopData = [
            ['route' => 'home',    'label' => 'Home'],
            ['route' => 'modelos', 'label' => 'Modelos BI'],
            ['route' => 'sobre',   'label' => 'Sobre'],
            ['route' => 'contato', 'label' => 'Contato'],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($link['route'])); ?>"
           class="px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 no-underline
                  <?php echo e(request()->routeIs($link['route']) ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/8'); ?>">
            <?php echo e($link['label']); ?>

        </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <a href="<?php echo e(route('contato')); ?>"
           class="ml-3 px-5 py-2 rounded-xl text-sm font-semibold text-white no-underline transition-all duration-200
                  hover:opacity-85 hover:-translate-y-0.5"
           style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 4px 18px rgba(139,92,246,.35);">
            Fale com um Especialista
        </a>
    </div>

    
    <button id="mobileMenuBtn"
            class="md:hidden flex flex-col gap-1.5 p-2 rounded-lg transition hover:bg-white/10"
            aria-label="Menu">
        <span class="w-5 h-0.5 bg-white/80 rounded block transition-all"></span>
        <span class="w-5 h-0.5 bg-white/80 rounded block transition-all"></span>
        <span class="w-4 h-0.5 bg-white/80 rounded block transition-all"></span>
    </button>
</nav>


<div id="mobileMenu"
     class="fixed top-0 right-0 bottom-0 z-50 w-72 translate-x-full transition-transform duration-300
            flex flex-col pt-20 pb-8 px-6 gap-2"
     style="background:rgba(12,9,32,.97); backdrop-filter:blur(24px); border-left:1px solid rgba(139,92,246,.18);">
    <button id="mobileMenuClose"
            class="absolute top-4 right-4 w-9 h-9 rounded-xl flex items-center justify-center text-white/60
                   hover:text-white hover:bg-white/10 transition text-xl">✕</button>
    <?php $__currentLoopData = [
        ['route' => 'home',    'label' => 'Home',       'icon' => '🏠'],
        ['route' => 'modelos', 'label' => 'Modelos BI', 'icon' => '📊'],
        ['route' => 'sobre',   'label' => 'Sobre',      'icon' => '💡'],
        ['route' => 'contato', 'label' => 'Contato',    'icon' => '✉️'],
    ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $link): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <a href="<?php echo e(route($link['route'])); ?>"
       class="flex items-center gap-3 px-4 py-3 rounded-xl text-sm font-medium no-underline transition
              <?php echo e(request()->routeIs($link['route']) ? 'text-white bg-white/10' : 'text-white/60 hover:text-white hover:bg-white/8'); ?>">
        <span><?php echo e($link['icon']); ?></span> <?php echo e($link['label']); ?>

    </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <div class="mt-auto">
        <a href="<?php echo e(route('contato')); ?>"
           class="flex items-center justify-center px-5 py-3 rounded-xl text-sm font-semibold text-white no-underline"
           style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">
            Falar com Especialista
        </a>
    </div>
</div>
<div id="mobileMenuBg" class="fixed inset-0 z-40 bg-black/60 hidden backdrop-blur-sm"></div>


<main id="main-content">
    <?php echo $__env->yieldContent('content'); ?>
</main>


<footer class="relative z-10 border-t" style="border-color:rgba(139,92,246,.18);">
    <div class="max-w-6xl mx-auto px-6 md:px-12 py-16">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            <div class="md:col-span-1">
                <div class="font-bold text-xl text-white mb-3 tracking-tight">BI Smart Lab</div>
                <p class="text-sm leading-relaxed" style="color:rgba(226,213,255,.5);">
                    Especialistas em Power BI — transformamos dados do seu ERP em
                    dashboards que aceleram decisões.
                </p>
            </div>
            <?php $__currentLoopData = [
                ['title' => 'Navegação',  'links' => [['home','Home'],['sobre','Sobre'],['modelos','Modelos BI'],['contato','Contato']]],
                ['title' => 'Serviços',   'links' => [['sobre','Consultoria BI'],['sobre','Modelagem de Dados'],['sobre','Integração ERP'],['sobre','Treinamento']]],
                ['title' => 'Contato',    'links' => []],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $col): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div>
                <div class="text-xs font-semibold tracking-widest uppercase mb-4 text-white"><?php echo e($col['title']); ?></div>
                <?php if(count($col['links'])): ?>
                    <?php $__currentLoopData = $col['links']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$route, $label]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route($route)); ?>" class="block text-sm mb-2.5 no-underline transition-colors duration-200"
                       style="color:rgba(226,213,255,.5);" onmouseover="this.style.color='#fff'" onmouseout="this.style.color='rgba(226,213,255,.5)'">
                        <?php echo e($label); ?>

                    </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="text-sm mb-2" style="color:rgba(226,213,255,.5);">📧 bismartlab@gmail.com</div>
                    <div class="text-sm mb-2" style="color:rgba(226,213,255,.5);">📱  (19) 99205-4753</div>
                    <div class="text-sm mb-2" style="color:rgba(226,213,255,.5);">📍 Limeira – SP, Brasil</div>
                <?php endif; ?>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t" style="border-color:rgba(139,92,246,.15);">
            <div class="text-xs" style="color:rgba(226,213,255,.3);">BI Smart Lab © <?php echo e(date('Y')); ?> · Todos os direitos reservados.</div>
            <div class="flex gap-5">
                <a href="#" class="text-xs transition" style="color:rgba(226,213,255,.3);">Privacidade</a>
                <a href="#" class="text-xs transition" style="color:rgba(226,213,255,.3);">Termos</a>
            </div>
        </div>
    </div>
</footer>


<div class="modal-overlay" id="modelModal">
    <div class="modal-box w-full rounded-3xl overflow-hidden flex flex-col"
         style="max-width:1020px; max-height:92vh; background:#0c0920; border:1px solid rgba(139,92,246,.25);">
        <div class="flex items-center justify-between px-8 py-5 border-b flex-shrink-0"
             style="border-color:rgba(139,92,246,.18);">
            <div>
                <div class="font-bold text-white text-lg tracking-tight" id="modalTitle"></div>
                <div class="text-xs mt-0.5" style="color:rgba(226,213,255,.5);" id="modalMeta"></div>
            </div>
            <button onclick="closeModal()"
                    class="w-9 h-9 rounded-xl flex items-center justify-center text-lg transition
                           hover:bg-red-500/15 hover:text-red-400"
                    style="color:rgba(226,213,255,.6); border:1px solid rgba(139,92,246,.2);">✕</button>
        </div>
        <div class="flex-1 overflow-hidden" id="modalBody"></div>
    </div>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>


<script>
const btn   = document.getElementById('mobileMenuBtn');
const menu  = document.getElementById('mobileMenu');
const bg    = document.getElementById('mobileMenuBg');
const close = document.getElementById('mobileMenuClose');
function openMenu()  { menu.classList.remove('translate-x-full'); bg.classList.remove('hidden'); }
function closeMenu() { menu.classList.add('translate-x-full');    bg.classList.add('hidden'); }
btn?.addEventListener('click', openMenu);
close?.addEventListener('click', closeMenu);
bg?.addEventListener('click', closeMenu);
</script>

<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\projects\bismart-landing\resources\views/layouts/app.blade.php ENDPATH**/ ?>