<?php $__env->startSection('title', 'Modelos de BI'); ?>
<?php $__env->startSection('content'); ?>


<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <h1 class="font-display font-extrabold text-white text-2xl tracking-tight">📊 Modelos de BI</h1>
        <p class="text-sm mt-1" style="color:rgba(226,213,255,.5);">Gerencie os dashboards exibidos na landing page</p>
    </div>
    <a href="<?php echo e(route('admin.models.create')); ?>"
       class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white no-underline
              transition-all hover:opacity-85 hover:-translate-y-0.5 flex-shrink-0"
       style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 4px 18px rgba(79,13,158,.35);">
        + Novo Modelo
    </a>
</div>

<div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.1); border:1px solid rgba(139,92,246,.2);">
    <div class="p-6">

        <?php if($models->count()): ?>

        
        <div class="mb-5">
            <input type="text" id="tableSearch"
                   class="field w-full sm:max-w-sm px-4 py-2.5 rounded-xl text-sm transition"
                   placeholder="🔍 Buscar por nome ou categoria..."
                   style="background:rgba(255,255,255,.05); border:1px solid rgba(139,92,246,.25); color:#ede8ff; outline:none;">
        </div>

        
        <div class="hidden lg:block overflow-x-auto">
            <table class="w-full text-sm border-collapse">
                <thead>
                    <tr style="border-bottom:1px solid rgba(139,92,246,.15);">
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase w-12"
                            style="color:rgba(226,213,255,.45);">Icon</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase"
                            style="color:rgba(226,213,255,.45);">Nome</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase w-32"
                            style="color:rgba(226,213,255,.45);">Categoria</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase"
                            style="color:rgba(226,213,255,.45);">Descrição</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase"
                            style="color:rgba(226,213,255,.45);">URL Embed</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase w-24"
                            style="color:rgba(226,213,255,.45);">Criado</th>
                        <th class="text-left py-3 px-4 text-xs font-semibold tracking-widest uppercase w-36"
                            style="color:rgba(226,213,255,.45);">Ações</th>
                    </tr>
                </thead>
                <tbody id="modelsTableBody">
                    <?php $__currentLoopData = $models; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr data-search="<?php echo e(strtolower($model->name . ' ' . $model->category)); ?>"
                        class="cursor-pointer transition-colors duration-150"
                        style="border-bottom:1px solid rgba(139,92,246,.08);"
                        onclick="if(!event.target.closest('a,button,form')) window.location='<?php echo e(route('admin.models.edit', $model)); ?>'">
                        <td class="py-3.5 px-4 text-2xl"><?php echo e($model->icon ?? '📊'); ?></td>
                        <td class="py-3.5 px-4">
                            <span class="font-semibold text-white"><?php echo e($model->name); ?></span>
                        </td>
                        <td class="py-3.5 px-4">
                            <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold tracking-wider uppercase"
                                  style="background:rgba(139,92,246,.18); border:1px solid rgba(139,92,246,.28); color:#a78bfa;">
                                <?php echo e($model->category); ?>

                            </span>
                        </td>
                        <td class="py-3.5 px-4" style="max-width:200px;">
                            <div class="text-xs leading-relaxed overflow-hidden" style="color:rgba(226,213,255,.5);
                                 display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical;">
                                <?php echo e($model->description ?? '—'); ?>

                            </div>
                        </td>
                        <td class="py-3.5 px-4" style="max-width:180px;">
                            <div class="text-xs truncate" style="color:rgba(226,213,255,.4);"><?php echo e($model->embed_url); ?></div>
                        </td>
                        <td class="py-3.5 px-4 text-xs whitespace-nowrap" style="color:rgba(226,213,255,.45);">
                            <?php echo e($model->created_at->format('d/m/Y')); ?>

                        </td>
                        <td class="py-3.5 px-4">
                            <div class="flex items-center gap-2">
                                <a href="<?php echo e(route('admin.models.edit', $model)); ?>"
                                   class="px-3 py-1.5 rounded-lg text-xs font-medium no-underline transition hover:bg-white/10"
                                   style="color:rgba(226,213,255,.7); border:1px solid rgba(139,92,246,.2);">
                                    ✏️ Editar
                                </a>
                                <form action="<?php echo e(route('admin.models.destroy', $model)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="confirm-delete px-3 py-1.5 rounded-lg text-xs font-medium transition"
                                            style="color:#f87171; border:1px solid rgba(239,68,68,.2); background:rgba(239,68,68,.08);">
                                        🗑
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>

        
        <div class="lg:hidden flex flex-col gap-3" id="modelsCardsList">
            <?php $__currentLoopData = $models; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-2xl p-5 transition-colors"
                 data-search="<?php echo e(strtolower($model->name . ' ' . $model->category)); ?>"
                 style="background:rgba(255,255,255,.04); border:1px solid rgba(139,92,246,.18);">
                <div class="flex items-start justify-between gap-3 mb-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="text-3xl flex-shrink-0"><?php echo e($model->icon ?? '📊'); ?></span>
                        <div class="min-w-0">
                            <div class="font-semibold text-white text-[15px] truncate"><?php echo e($model->name); ?></div>
                            <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-[10px] font-semibold tracking-wider uppercase"
                                  style="background:rgba(139,92,246,.18); border:1px solid rgba(139,92,246,.28); color:#a78bfa;">
                                <?php echo e($model->category); ?>

                            </span>
                        </div>
                    </div>
                    <div class="text-xs flex-shrink-0" style="color:rgba(226,213,255,.4);">
                        <?php echo e($model->created_at->format('d/m/Y')); ?>

                    </div>
                </div>
                <?php if($model->description): ?>
                <p class="text-xs leading-relaxed mb-3" style="color:rgba(226,213,255,.5);">
                    <?php echo e(Str::limit($model->description, 110)); ?>

                </p>
                <?php endif; ?>
                <div class="text-[11px] px-3 py-2 rounded-lg mb-4 break-all" style="color:rgba(226,213,255,.4); background:rgba(255,255,255,.03); border:1px solid rgba(139,92,246,.12);">
                    🔗 <?php echo e(Str::limit($model->embed_url, 55)); ?>

                </div>
                <div class="flex gap-2.5">
                    <a href="<?php echo e(route('admin.models.edit', $model)); ?>"
                       class="flex-1 flex items-center justify-center py-2.5 rounded-xl text-sm font-medium no-underline transition hover:bg-white/10"
                       style="color:rgba(226,213,255,.75); border:1px solid rgba(139,92,246,.2);">
                        ✏️ Editar
                    </a>
                    <form action="<?php echo e(route('admin.models.destroy', $model)); ?>" method="POST" class="flex-1">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit"
                                class="confirm-delete w-full flex items-center justify-center py-2.5 rounded-xl text-sm font-medium transition"
                                style="color:#f87171; border:1px solid rgba(239,68,68,.2); background:rgba(239,68,68,.08);">
                            🗑 Remover
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="mt-6"><?php echo e($models->links()); ?></div>

        <?php else: ?>
        <div class="flex flex-col items-center justify-center py-20 text-center gap-4">
            <div class="text-6xl opacity-30">📊</div>
            <div class="font-display font-bold text-white text-lg">Nenhum modelo cadastrado</div>
            <p class="text-sm max-w-xs leading-relaxed" style="color:rgba(226,213,255,.5);">
                Adicione o primeiro modelo de BI para que ele apareça na landing page.
            </p>
            <a href="<?php echo e(route('admin.models.create')); ?>"
               class="mt-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white no-underline"
               style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">
                + Adicionar primeiro modelo
            </a>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/models/index.blade.php ENDPATH**/ ?>