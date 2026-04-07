<?php $__env->startSection('title', isset($model) ? 'Editar Modelo' : 'Novo Modelo'); ?>

<?php $__env->startSection('content'); ?>

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold text-white">
            <?php echo e(isset($model) ? '✏️ Editar Modelo' : '➕ Novo Modelo de BI'); ?>

        </h1>
        <p class="text-sm text-gray-400">
            <?php echo e(isset($model) ? 'Atualize as informações do modelo' : 'Cadastre um novo dashboard na landing page'); ?>

        </p>
    </div>

    <a href="<?php echo e(route('admin.models.index')); ?>"
       class="px-4 py-2 rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-800 transition">
        ← Voltar
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    
    <div class="lg:col-span-2 bg-gray-900 border border-gray-700 rounded-xl p-6">

        <form action="<?php echo e(isset($model) ? route('admin.models.update', $model) : route('admin.models.store')); ?>"
              method="POST" class="space-y-5">
            <?php echo csrf_field(); ?>
            <?php if(isset($model)): ?>
                <?php echo method_field('PUT'); ?>
            <?php endif; ?>

            
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    Nome do Modelo *
                </label>
                <input type="text" name="name"
                    value="<?php echo e(old('name', $model->name ?? '')); ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white focus:ring-2 focus:ring-purple-500 outline-none"
                    placeholder="Ex: Faturamento Geral"
                    required>
            </div>

            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-300 mb-1">Categoria *</label>
                    <select name="category"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white">
                        <?php $__currentLoopData = ['Financeiro','Comercial','Clientes','Estoque','RH','Operacional','Compras','Produção','Outro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($cat); ?>" <?php echo e(old('category', $model->category ?? '') === $cat ? 'selected' : ''); ?>>
                            <?php echo e($cat); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-gray-300 mb-1">Ícone</label>
                    <input type="text" name="icon"
                        value="<?php echo e(old('icon', $model->icon ?? '📊')); ?>"
                        class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white text-xl text-center">
                </div>
            </div>

            
            <div>
                <label class="block text-sm text-gray-300 mb-1">Descrição</label>
                <textarea name="description"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white min-h-[100px]"
                    placeholder="Breve descrição..."><?php echo e(old('description', $model->description ?? '')); ?></textarea>
            </div>

            
            <div>
                <label class="block text-sm text-gray-300 mb-1">
                    URL de Embed *
                </label>
                <input type="url" name="embed_url"
                    value="<?php echo e(old('embed_url', $model->embed_url ?? '')); ?>"
                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-3 py-2 text-white"
                    placeholder="https://app.powerbi.com/reportEmbed?...">
                <p class="text-xs text-gray-400 mt-1">
                    💡 Power BI → Publicar na Web → copiar link
                </p>
            </div>

            
            <div class="flex gap-3">
                <button type="submit"
                    class="flex-1 bg-purple-600 hover:bg-purple-700 transition text-white py-2 rounded-lg font-medium">
                    <?php echo e(isset($model) ? '💾 Salvar' : '✅ Cadastrar'); ?>

                </button>

                <button type="button" id="previewEmbedBtn"
                    class="px-4 py-2 border border-gray-600 rounded-lg text-gray-300 hover:bg-gray-800">
                    👁 Preview
                </button>
            </div>

        </form>
    </div>

    
    <div class="flex flex-col gap-6">

        
        <div class="bg-gray-900 border border-gray-700 rounded-xl p-4">
            <h3 class="text-white font-semibold mb-3">
                👁 Pré-visualização
            </h3>

            <div id="embedPreview"
                 class="bg-gray-800 rounded-lg flex items-center justify-center text-gray-400 text-sm min-h-[160px]">
                Informe a URL e clique em "Preview"
            </div>
        </div>

        
        <div class="bg-gray-900 border border-gray-700 rounded-xl p-4">
            <h3 class="text-white font-semibold mb-3">
                📖 Como obter a URL
            </h3>

            <ol class="text-sm text-gray-400 space-y-2 list-decimal ml-4">
                <li>Abrir no Power BI</li>
                <li>Inserir → Site ou portal</li>
                <li>Copiar URL do iframe</li>
                <li>Colar no campo</li>
            </ol>

            <div class="mt-4 p-3 bg-yellow-500/10 border border-yellow-500/20 rounded text-xs text-yellow-400">
                ⚠️ O relatório precisa estar público ou acessível
            </div>
        </div>

        
        <?php if(isset($model)): ?>
        <div class="bg-gray-900 border border-red-500/30 rounded-xl p-4 text-center">
            <form action="<?php echo e(route('admin.models.destroy', $model)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('DELETE'); ?>
                <button class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg">
                    🗑 Remover permanentemente
                </button>
            </form>
        </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/admin/models/form.blade.php ENDPATH**/ ?>