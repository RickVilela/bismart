<?php $__env->startSection('title', 'Modelos de BI – BI Smart Lab'); ?>

<?php $__env->startSection('content'); ?>


<section class="min-h-[50vh] pt-36 pb-10 text-center">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs">
        <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
        Biblioteca de Dashboards
    </div>

    <h1 class="text-4xl md:text-5xl font-bold text-white mt-6">
        Modelos Power BI <br>
        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-transparent bg-clip-text">
            prontos para o seu negócio
        </span>
    </h1>

    <p class="text-gray-400 mt-6 max-w-xl mx-auto">
        Explore nossos dashboards interativos. Clique em qualquer modelo
        para visualizar em tela cheia.
    </p>
</section>


<section class="pb-4">
    <div class="max-w-6xl mx-auto px-4">
        <div id="filterBar" class="flex flex-wrap gap-2">

            <button class="filter-btn px-3 py-1.5 text-sm rounded-lg bg-purple-600 text-white"
                    data-filter="all">
                Todos (<?php echo e($models->count()); ?>)
            </button>

            <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button class="filter-btn px-3 py-1.5 text-sm rounded-lg border border-gray-600 text-gray-300 hover:bg-gray-800"
                    data-filter="<?php echo e($cat); ?>">
                <?php echo e($cat); ?>

            </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>
    </div>
</section>


<section class="py-10">
    <div class="max-w-6xl mx-auto px-4">

        <?php if($models->count()): ?>

        <div id="modelsGrid"
             class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

            <?php $__currentLoopData = $models; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="model-card bg-gray-900 border border-gray-700 rounded-xl overflow-hidden cursor-pointer hover:border-purple-500/40 transition"
                 data-category="<?php echo e($model->category); ?>"
                 onclick="openModel('<?php echo e(e($model->name)); ?>', '<?php echo e(e($model->category)); ?>', '<?php echo e(e($model->embed_url)); ?>')">

                
                <div class="h-40 flex items-center justify-center bg-gradient-to-br from-gray-800 to-gray-900 relative">
                    <div class="text-4xl">
                        <?php echo e($model->icon ?? '📊'); ?>

                    </div>
                    <div class="absolute inset-0 bg-black/20"></div>
                </div>

                
                <div class="p-4">

                    <div class="text-xs text-purple-400 mb-1">
                        <?php echo e($model->category); ?>

                    </div>

                    <div class="text-white font-semibold mb-2">
                        <?php echo e($model->name); ?>

                    </div>

                    <p class="text-gray-400 text-sm line-clamp-2">
                        <?php echo e($model->description ?? 'Dashboard interativo com análise completa de dados.'); ?>

                    </p>

                    <div class="flex items-center justify-between mt-4">
                        <span class="text-xs text-gray-400">
                            Power BI
                        </span>

                        <span class="text-sm text-purple-400 font-medium">
                            Visualizar →
                        </span>
                    </div>

                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        </div>

        <?php else: ?>

        <div class="text-center py-16">
            <div class="text-4xl mb-4">📊</div>
            <div class="text-white text-lg font-semibold">
                Nenhum modelo disponível
            </div>
            <p class="text-gray-400 mt-2">
                Em breve novos dashboards serão adicionados.
            </p>

            <a href="<?php echo e(route('contato')); ?>"
               class="inline-block mt-4 px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg">
                Solicitar Demonstração
            </a>
        </div>

        <?php endif; ?>

    </div>
</section>


<section class="py-12">
    <div class="max-w-5xl mx-auto px-4">

        <div class="bg-gray-900 border border-gray-700 rounded-xl p-10 text-center">

            <div class="text-4xl mb-4">🚀</div>

            <h2 class="text-2xl md:text-3xl font-bold text-white mb-4">
                Quer um dashboard com seus dados reais?
            </h2>

            <p class="text-gray-400 max-w-xl mx-auto mb-6">
                Desenvolvemos dashboards 100% personalizados para o seu negócio e ERP.
            </p>

            <a href="<?php echo e(route('contato')); ?>"
               class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium">
                Solicitar Demonstração Gratuita
            </a>

        </div>

    </div>
</section>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// filtro
document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', function () {

        document.querySelectorAll('.filter-btn').forEach(b => {
            b.classList.remove('bg-purple-600', 'text-white');
            b.classList.add('border', 'border-gray-600', 'text-gray-300');
        });

        this.classList.add('bg-purple-600', 'text-white');
        this.classList.remove('border', 'text-gray-300');

        const filter = this.dataset.filter;

        document.querySelectorAll('.model-card').forEach(card => {
            card.style.display =
                (filter === 'all' || card.dataset.category === filter)
                ? ''
                : 'none';
        });

    });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/public/modelos.blade.php ENDPATH**/ ?>