<?php $__env->startSection('title', 'Depoimentos'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">💬 Depoimentos</h1>
        <p class="text-sm text-gray-400">Gerencie os casos de sucesso exibidos no site</p>
    </div>

    <a href="<?php echo e(route('admin.testimonials.create')); ?>"
       class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg transition">
        + Novo Depoimento
    </a>
</div>

<div class="bg-gray-900 border border-gray-700 rounded-xl">
    <div class="p-6">

        <?php if($testimonials->count()): ?>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 border-b border-gray-700">
                        <th class="py-3 pr-4 whitespace-nowrap">Cliente</th>
                        <th class="py-3 pr-4 whitespace-nowrap">Empresa</th>
                        <th class="py-3 pr-4">Depoimento</th>
                        <th class="py-3 pr-4 whitespace-nowrap">Criado em</th>
                        <th class="py-3 whitespace-nowrap">Ações</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-800/40 transition">

                        
                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-purple-500 to-pink-500 flex items-center justify-center text-white font-bold text-sm">
                                    <?php echo e(strtoupper(substr($t->author_name, 0, 1))); ?>

                                </div>
                                <div class="text-white font-semibold">
                                    <?php echo e($t->author_name); ?>

                                </div>
                            </div>
                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs">
                            <?php echo e($t->author_company); ?>

                        </td>

                        
                        <td class="py-3 pr-4">
                            <div class="text-gray-400 text-xs max-w-xs line-clamp-2">
                                <?php echo e($t->text); ?>

                            </div>
                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs whitespace-nowrap">
                            <?php echo e($t->created_at->format('d/m/Y')); ?>

                        </td>

                        
                        <td class="py-3">
                            <div class="flex gap-2">
                                <a href="<?php echo e(route('admin.testimonials.edit', $t)); ?>"
                                   class="px-3 py-1 border border-gray-600 rounded-md text-gray-300 hover:bg-gray-800 text-xs">
                                    ✏️
                                </a>

                                <form action="<?php echo e(route('admin.testimonials.destroy', $t)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                        class="px-3 py-1 bg-red-600 hover:bg-red-700 text-white rounded-md text-xs confirm-delete">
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

        <?php else: ?>

        <div class="text-center py-12">
            <div class="text-4xl mb-3">💬</div>
            <div class="text-white font-semibold text-lg">Nenhum depoimento cadastrado</div>
            <p class="text-gray-400 text-sm mt-1">
                Adicione depoimentos para aumentar a credibilidade da sua landing page.
            </p>

            <a href="<?php echo e(route('admin.testimonials.create')); ?>"
               class="inline-block mt-4 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                + Adicionar primeiro depoimento
            </a>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/testimonials/index.blade.php ENDPATH**/ ?>