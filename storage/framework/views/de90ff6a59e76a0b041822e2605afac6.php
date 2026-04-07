<?php $__env->startSection('title', 'Contato – BI Smart Lab'); ?>

<?php $__env->startSection('content'); ?>


<section class="min-h-[45vh] pt-36 pb-10 text-center">
    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-purple-500/10 border border-purple-500/20 text-purple-400 text-xs">
        <span class="w-2 h-2 bg-purple-500 rounded-full"></span>
        Fale com um Especialista
    </div>

    <h1 class="text-4xl md:text-5xl font-bold text-white mt-6">
        Vamos transformar<br>
        <span class="bg-gradient-to-r from-purple-500 to-pink-500 text-transparent bg-clip-text">
            seus dados juntos
        </span>
    </h1>

    <p class="text-gray-400 mt-6 max-w-2xl mx-auto">
        Agende uma demonstração gratuita de 30 minutos e descubra o potencial
        do Power BI integrado ao seu ERP.
    </p>
</section>


<section class="py-10">
    <div class="max-w-6xl mx-auto px-4">

        
        <?php if(session('success')): ?>
            <div class="mb-6 p-4 rounded-lg bg-green-500/10 border border-green-500/20 text-green-400">
                ✅ <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="mb-6 p-4 rounded-lg bg-red-500/10 border border-red-500/20 text-red-400">
                ❌ <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <div class="grid md:grid-cols-2 gap-10">

            
            <div class="space-y-6">

                <div class="flex gap-4">
                    <div class="text-2xl">📧</div>
                    <div>
                        <div class="text-gray-400 text-sm">E-mail</div>
                        <div class="text-white">bismartlab@gmail.com</div>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-2xl">📱</div>
                    <div>
                        <div class="text-gray-400 text-sm">WhatsApp</div>
                        <div class="text-white">(19) 99205-4753</div>
                        <div class="text-xs text-gray-500">Resposta em até 2h</div>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-2xl">📍</div>
                    <div>
                        <div class="text-gray-400 text-sm">Localização</div>
                        <div class="text-white">Limeira, SP – Brasil</div>
                        <div class="text-xs text-gray-500">Atendimento remoto</div>
                    </div>
                </div>

                <div class="flex gap-4">
                    <div class="text-2xl">⏰</div>
                    <div>
                        <div class="text-gray-400 text-sm">Horário</div>
                        <div class="text-white">Seg–Sex 08h às 18h</div>
                    </div>
                </div>

                
                <div>
                    <div class="text-gray-400 text-sm mb-2">Integrações:</div>
                    <div class="flex flex-wrap gap-2">
                        <?php $__currentLoopData = ['TOTVS','SAP B1','Omie','Bling','Sankhya','SQL','API']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $erp): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="text-xs px-2 py-1 rounded bg-purple-500/10 text-purple-400 border border-purple-500/20">
                            <?php echo e($erp); ?>

                        </span>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

            </div>

            
            <div class="bg-gray-900 border border-gray-700 rounded-xl p-6">

                <h2 class="text-white font-semibold text-lg mb-1">
                    Solicitar Demonstração
                </h2>
                <p class="text-gray-400 text-sm mb-6">
                    Respondemos em até 1 dia útil
                </p>

                <form action="<?php echo e(route('contato.store')); ?>" method="POST" class="space-y-4">
                    <?php echo csrf_field(); ?>

                    
                    <div>
                        <label class="text-sm text-gray-400">Nome *</label>
                        <input type="text" name="name"
                               value="<?php echo e(old('name')); ?>"
                               class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white focus:outline-none focus:border-purple-500">
                        <?php $__errorArgs = ['name'];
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

                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="text-sm text-gray-400">E-mail *</label>
                            <input type="email" name="email"
                                   value="<?php echo e(old('email')); ?>"
                                   class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white">
                            <?php $__errorArgs = ['email'];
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
                            <label class="text-sm text-gray-400">Telefone</label>
                            <input type="text" name="phone"
                                   value="<?php echo e(old('phone')); ?>"
                                   class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white">
                        </div>
                    </div>

                    
                    <div>
                        <label class="text-sm text-gray-400">Empresa</label>
                        <input type="text" name="company"
                               value="<?php echo e(old('company')); ?>"
                               class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white">
                    </div>

                    
                    <div>
                        <label class="text-sm text-gray-400">ERP</label>
                        <select name="erp"
                                class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white">
                            <option value="">Selecione</option>
                            <?php $__currentLoopData = ['TOTVS','SAP','Omie','Bling','Outro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($opt); ?>"><?php echo e($opt); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div>
                        <label class="text-sm text-gray-400">Assunto *</label>
                        <select name="subject"
                                class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white">
                            <option value="">Selecione</option>
                            <?php $__currentLoopData = ['Demo','Orçamento','Suporte','Outro']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $opt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($opt); ?>"><?php echo e($opt); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>

                    
                    <div>
                        <label class="text-sm text-gray-400">Mensagem *</label>
                        <textarea name="message"
                                  class="w-full mt-1 px-3 py-2 rounded-lg bg-gray-800 border border-gray-700 text-white min-h-[120px]"><?php echo e(old('message')); ?></textarea>
                        <?php $__errorArgs = ['message'];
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
                            class="w-full py-3 bg-purple-600 hover:bg-purple-700 rounded-lg text-white font-medium">
                        🚀 Enviar
                    </button>

                </form>
            </div>

        </div>
    </div>
</section>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/public/contato.blade.php ENDPATH**/ ?>