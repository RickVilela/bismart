<?php $__env->startSection('title', isset($testimonial) ? 'Editar Depoimento' : 'Novo Depoimento'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">
            <?php echo e(isset($testimonial) ? '✏️ Editar Depoimento' : '💬 Novo Depoimento'); ?>

        </h1>
        <p class="text-sm text-gray-400">
            <?php echo e(isset($testimonial) ? 'Atualize o depoimento do cliente' : 'Adicione um case de sucesso ao site'); ?>

        </p>
    </div>

    <a href="<?php echo e(route('admin.testimonials.index')); ?>"
       class="px-4 py-2 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-800 transition">
        ← Voltar
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">

        <form action="<?php echo e(isset($testimonial) ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store')); ?>"
              method="POST"
              class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php if(isset($testimonial)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block text-sm text-gray-300 mb-1">
                        Nome do Cliente *
                    </label>
                    <input type="text" name="author_name"
                        value="<?php echo e(old('author_name', $testimonial->author_name ?? '')); ?>"
                        placeholder="João Silva"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none"
                        required>

                    <?php $__errorArgs = ['author_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-1">
                        Cargo / Empresa *
                    </label>
                    <input type="text" name="author_company"
                        value="<?php echo e(old('author_company', $testimonial->author_company ?? '')); ?>"
                        placeholder="Diretor Financeiro – Empresa XYZ"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none"
                        required>

                    <?php $__errorArgs = ['author_company'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

            </div>

            
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Depoimento *
                </label>

                <textarea name="text"
                    placeholder="Descreva o resultado que o cliente obteve..."
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white min-h-[150px] focus:ring-2 focus:ring-purple-500 outline-none"
                    required><?php echo e(old('text', $testimonial->text ?? '')); ?></textarea>

                <?php $__errorArgs = ['text'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="text-red-400 text-xs mt-1"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            
            <button type="submit"
                class="w-full bg-purple-600 hover:bg-purple-700 transition text-white py-2 rounded-lg font-medium">
                <?php echo e(isset($testimonial) ? '💾 Salvar Alterações' : '✅ Adicionar Depoimento'); ?>

            </button>

        </form>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/testimonials/form.blade.php ENDPATH**/ ?>