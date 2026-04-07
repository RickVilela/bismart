<?php $__env->startSection('title', 'Mensagens Recebidas'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">📩 Mensagens Recebidas</h1>
        <p class="text-sm text-gray-400">Solicitações enviadas pelo formulário de contato</p>
    </div>
</div>

<div class="bg-gray-900 border border-gray-700 rounded-xl">
    <div class="p-6">

        <?php if($contacts->count()): ?>

        <div class="overflow-x-auto">
            <table class="min-w-[1100px] w-full text-sm">
                <thead>
                    <tr class="text-left text-gray-400 border-b border-gray-700">
                        <th class="py-3 pr-4 whitespace-nowrap">Nome</th>
                        <th class="py-3 pr-4 whitespace-nowrap">E-mail</th>
                        <th class="py-3 pr-4 whitespace-nowrap">Empresa</th>
                        <th class="py-3 pr-4 whitespace-nowrap">ERP</th>
                        <th class="py-3 pr-4 whitespace-nowrap">Assunto</th>
                        <th class="py-3 pr-4">Mensagem</th>
                        <th class="py-3 pr-4 whitespace-nowrap">Recebido</th>
                        <th class="py-3 whitespace-nowrap">Ação</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-800">
                    <?php $__currentLoopData = $contacts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr class="hover:bg-gray-800/40 transition">

                        
                        <td class="py-3 pr-4 text-white font-semibold">
                            <?php echo e($c->name); ?>

                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs">
                            <?php echo e($c->email); ?>

                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs">
                            <?php echo e($c->company ?? '—'); ?>

                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs">
                            <?php echo e($c->erp ?? '—'); ?>

                        </td>

                        
                        <td class="py-3 pr-4">
                            <span class="px-2 py-1 text-xs rounded-md bg-purple-500/10 text-purple-400 border border-purple-500/20">
                                <?php echo e($c->subject); ?>

                            </span>
                        </td>

                        
                        <td class="py-3 pr-4">
                            <div class="text-gray-400 text-xs max-w-xs line-clamp-2">
                                <?php echo e($c->message); ?>

                            </div>
                        </td>

                        
                        <td class="py-3 pr-4 text-gray-400 text-xs whitespace-nowrap">
                            <?php echo e($c->created_at->format('d/m/Y H:i')); ?>

                        </td>

                        
                        <td class="py-3">
                            <div class="flex gap-2">
                                <a href="mailto:<?php echo e($c->email); ?>?subject=Re: <?php echo e(urlencode($c->subject)); ?>"
                                   target="_blank"
                                   class="px-3 py-1 bg-purple-600 hover:bg-purple-700 text-white rounded-md text-xs">
                                    📧
                                </a>

                                <form action="<?php echo e(route('admin.contacts.destroy', $c)); ?>" method="POST">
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

        
        <div class="mt-6">
            <?php echo e($contacts->links()); ?>

        </div>

        <?php else: ?>

        <div class="text-center py-12">
            <div class="text-4xl mb-3">📭</div>
            <div class="text-white font-semibold text-lg">
                Nenhuma mensagem recebida
            </div>
            <p class="text-gray-400 text-sm mt-1">
                Quando alguém preencher o formulário, vai aparecer aqui.
            </p>
        </div>

        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/contacts/index.blade.php ENDPATH**/ ?>