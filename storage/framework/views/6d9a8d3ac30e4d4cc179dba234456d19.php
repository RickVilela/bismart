<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-8">
    <div>
        <h1 class="font-display font-extrabold text-white text-2xl tracking-tight">
            👋 Olá, <?php echo e(Auth::user()->name ?? 'Admin'); ?>!
        </h1>
        <p class="text-sm mt-1" style="color:rgba(226,213,255,.5);">Bem-vindo ao painel da BI Smart Lab</p>
    </div>
    <div class="text-xs" style="color:rgba(226,213,255,.4);"><?php echo e(now()->format('d/m/Y H:i')); ?></div>
</div>


<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
    <?php $cards = [
        ['icon'=>'📊','num'=>$totalModels,       'label'=>'Modelos de BI'],
        ['icon'=>'💬','num'=>$totalTestimonials,  'label'=>'Depoimentos'],
        ['icon'=>'📩','num'=>$totalContacts,      'label'=>'Mensagens'],
        ['icon'=>'🆕','num'=>$newContacts,        'label'=>'Novas (7 dias)'],
    ]; ?>
    <?php $__currentLoopData = $cards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <div class="rounded-3xl p-6 card-glow" style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.2);">
        <div class="text-3xl mb-3"><?php echo e($c['icon']); ?></div>
        <div class="font-display font-extrabold text-white text-3xl tracking-tight"><?php echo e($c['num']); ?></div>
        <div class="text-xs mt-1" style="color:rgba(226,213,255,.5);"><?php echo e($c['label']); ?></div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    
    <div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.1); border:1px solid rgba(139,92,246,.2);">
        <div class="flex items-center justify-between px-6 py-5 border-b" style="border-color:rgba(139,92,246,.15);">
            <div class="font-display font-bold text-white text-[15px] tracking-tight">📩 Últimas Mensagens</div>
            <a href="<?php echo e(route('admin.contacts.index')); ?>"
               class="text-xs no-underline transition px-3 py-1.5 rounded-lg hover:bg-white/8"
               style="color:rgba(226,213,255,.5); border:1px solid rgba(139,92,246,.18);">
               Ver todas
            </a>
        </div>
        <div class="divide-y" style="--tw-divide-opacity:1; border-color:rgba(139,92,246,.08);">
            <?php $__empty_1 = true; $__currentLoopData = $latestContacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-start justify-between gap-3 px-6 py-4">
                <div class="min-w-0">
                    <div class="font-semibold text-white text-sm truncate"><?php echo e($c->name); ?></div>
                    <div class="text-xs mt-0.5 truncate" style="color:rgba(226,213,255,.45);">
                        <?php echo e($c->email); ?> · <?php echo e($c->subject); ?>

                    </div>
                </div>
                <div class="text-xs flex-shrink-0" style="color:rgba(226,213,255,.4);">
                    <?php echo e($c->created_at->diffForHumans()); ?>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="px-6 py-10 text-center text-sm" style="color:rgba(226,213,255,.4);">
                Nenhuma mensagem ainda.
            </div>
            <?php endif; ?>
        </div>
    </div>

    
    <div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.1); border:1px solid rgba(139,92,246,.2);">
        <div class="flex items-center justify-between px-6 py-5 border-b" style="border-color:rgba(139,92,246,.15);">
            <div class="font-display font-bold text-white text-[15px] tracking-tight">📊 Modelos Cadastrados</div>
            <a href="<?php echo e(route('admin.models.create')); ?>"
               class="text-xs no-underline transition px-3 py-1.5 rounded-lg text-white font-semibold"
               style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">
               + Novo
            </a>
        </div>
        <div class="divide-y" style="border-color:rgba(139,92,246,.08);">
            <?php $__empty_1 = true; $__currentLoopData = $latestModels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="flex items-center gap-3 px-6 py-4">
                <div class="text-2xl flex-shrink-0"><?php echo e($m->icon ?? '📊'); ?></div>
                <div class="flex-1 min-w-0">
                    <div class="font-semibold text-white text-sm truncate"><?php echo e($m->name); ?></div>
                    <div class="text-xs mt-0.5" style="color:rgba(226,213,255,.45);"><?php echo e($m->category); ?></div>
                </div>
                <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-semibold tracking-wider uppercase flex-shrink-0"
                      style="background:rgba(139,92,246,.18); border:1px solid rgba(139,92,246,.28); color:#a78bfa;">
                    <?php echo e($m->category); ?>

                </span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="px-6 py-10 text-center text-sm" style="color:rgba(226,213,255,.4);">
                Nenhum modelo cadastrado.
                <a href="<?php echo e(route('admin.models.create')); ?>" style="color:#a78bfa;" class="no-underline ml-1">Adicionar →</a>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>