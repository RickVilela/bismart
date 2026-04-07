<?php $__env->startSection('title', 'BI Smart Lab – Análise Inteligente de Dados com Power BI'); ?>
<?php $__env->startSection('content'); ?>


<section class="relative min-h-screen flex flex-col items-center justify-center text-center px-6 pt-32 pb-24">

    <div class="anim-down inline-flex items-center gap-2 px-5 py-2 rounded-full text-xs font-semibold tracking-widest uppercase mb-8"
         style="background:rgba(139,92,246,.15); border:1px solid rgba(139,92,246,.32); color:#a78bfa;">
        <span class="badge-dot w-1.5 h-1.5 rounded-full flex-shrink-0" style="background:#f97316;"></span>
        Power BI · Business Intelligence · Análise de Dados
    </div>

    <h1 class="anim-up anim-d1 font-display font-extrabold text-white leading-[1.04] tracking-tight"
        style="font-size:clamp(48px,8vw,96px); letter-spacing:-0.03em;">
        Sua Empresa,<br><span class="text-grad">Inteligente.</span>
    </h1>

    <p class="anim-up anim-d2 mt-6 text-lg leading-relaxed max-w-xl mx-auto"
       style="color:rgba(226,213,255,.6);">
        Conectamos seu ERP ao Power BI e entregamos dashboards interativos
        que transformam dados em decisões ágeis — sem complicação.
    </p>

    <div class="anim-up anim-d3 flex flex-wrap gap-4 justify-center mt-10">
        <a href="<?php echo e(route('modelos')); ?>"
           class="px-8 py-3.5 rounded-2xl text-sm font-semibold text-white no-underline transition-all duration-200
                  hover:opacity-85 hover:-translate-y-0.5"
           style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 8px 32px rgba(79,13,158,.42);">
            Ver Modelos BI →
        </a>
        <a href="<?php echo e(route('contato')); ?>"
           class="px-8 py-3.5 rounded-2xl text-sm font-semibold no-underline transition-all duration-200
                  hover:-translate-y-0.5"
           style="color:#ede8ff; border:1px solid rgba(139,92,246,.3); background:rgba(139,92,246,.08);">
            Agendar Demonstração
        </a>
    </div>

    
    <div class="anim-up anim-d4 flex flex-wrap justify-center gap-12 mt-20">
        <?php $stats = [
            ['num'=>120, 'prefix'=>'+', 'suffix'=>'',  'label'=>'Dashboards Entregues'],
            ['num'=>98,  'prefix'=>'',  'suffix'=>'%', 'label'=>'Satisfação dos Clientes'],
            ['num'=>50,  'prefix'=>'+', 'suffix'=>'',  'label'=>'ERPs Integrados'],
            ['num'=>5,   'prefix'=>'',  'suffix'=>'x', 'label'=>'Mais Velocidade Decisória'],
        ]; ?>
        <?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($i > 0): ?>
            <div class="hidden sm:block w-px self-stretch" style="background:rgba(139,92,246,.2);"></div>
            <?php endif; ?>
            <div class="text-center">
                <div class="font-display font-extrabold tracking-tight leading-none"
                     style="font-size:2.4rem; background:linear-gradient(90deg,#fff,#a78bfa); -webkit-background-clip:text; -webkit-text-fill-color:transparent;">
                    <?php echo e($s['prefix']); ?><span data-count="<?php echo e($s['num']); ?>"><?php echo e($s['num']); ?></span><?php echo e($s['suffix']); ?>

                </div>
                <div class="text-xs mt-1.5 tracking-wide" style="color:rgba(226,213,255,.5);"><?php echo e($s['label']); ?></div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>


<section class="relative z-10 py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <div data-reveal class="mb-14">
            <div class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#f97316;">O que fazemos</div>
            <h2 class="font-display font-extrabold text-white tracking-tight leading-tight mb-4"
                style="font-size:clamp(28px,4vw,48px);">Soluções completas em<br>Business Intelligence</h2>
            <p class="text-base leading-relaxed max-w-lg" style="color:rgba(226,213,255,.6);">
                Da modelagem de dados à entrega em produção — cuidamos de tudo para você focar no crescimento.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            <?php $services = [
                ['icon'=>'🔗','title'=>'Integração com ERP',     'desc'=>'Conectamos TOTVS, SAP, Omie, Bling, Sankhya e outros ao Power BI via API ou banco de dados, com atualização automática.'],
                ['icon'=>'📈','title'=>'Dashboards Interativos',  'desc'=>'Painéis personalizados com filtros dinâmicos, KPIs e gráficos em tempo real, adaptados à identidade visual da sua empresa.'],
                ['icon'=>'🧮','title'=>'Modelagem de Dados',      'desc'=>'Star schema, DAX avançado e Power Query para garantir cálculos precisos, alta performance e fácil manutenção.'],
                ['icon'=>'💡','title'=>'Análise Financeira',      'desc'=>'Faturamento, DRE, fluxo de caixa e contas a pagar/receber — tudo consolidado com visão por período, cliente e produto.'],
                ['icon'=>'👥','title'=>'Análise de Clientes',     'desc'=>'RFM, carteira, análise comercial e churn. Identifique campeões, clientes em risco e oportunidades de cross-sell.'],
                ['icon'=>'🎓','title'=>'Treinamento & Suporte',   'desc'=>'Capacitação da equipe e suporte técnico contínuo via WhatsApp, com SLA garantido e ajustes mensais inclusos.'],
            ]; ?>
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card-glow p-8 rounded-3xl" data-reveal data-delay="<?php echo e(($i % 3) + 1); ?>"
                 style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.2);">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center text-2xl mb-5 flex-shrink-0"
                     style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 4px 20px rgba(139,92,246,.3);">
                    <?php echo e($s['icon']); ?>

                </div>
                <div class="font-display font-bold text-white text-[17px] mb-2 tracking-tight"><?php echo e($s['title']); ?></div>
                <p class="text-sm leading-relaxed" style="color:rgba(226,213,255,.58);"><?php echo e($s['desc']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<hr style="border-color:rgba(139,92,246,.15);">


<section class="relative z-10 py-24 px-6">
    <div class="max-w-5xl mx-auto">
        <div data-reveal class="text-center mb-14">
            <div class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#f97316;">Como trabalhamos</div>
            <h2 class="font-display font-extrabold text-white tracking-tight leading-tight"
                style="font-size:clamp(28px,4vw,48px);">Do levantamento ao dashboard<br>em produção</h2>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php $steps = [
                ['n'=>'01','title'=>'Diagnóstico',     'desc'=>'Mapeamos fontes de dados, KPIs e necessidades estratégicas do negócio.'],
                ['n'=>'02','title'=>'Modelagem',        'desc'=>'Estruturamos o modelo dimensional com foco em performance e escalabilidade.'],
                ['n'=>'03','title'=>'Desenvolvimento',  'desc'=>'Construímos os dashboards com design profissional e métricas validadas.'],
                ['n'=>'04','title'=>'Entrega & Suporte','desc'=>'Publicamos, treinamos a equipe e oferecemos suporte contínuo.'],
            ]; ?>
            <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $step): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="text-center p-6" data-reveal data-delay="<?php echo e($i + 1); ?>">
                <div class="w-16 h-16 rounded-full flex items-center justify-center mx-auto mb-5 font-display font-extrabold text-xl relative"
                     style="background:rgba(79,13,158,.2); border:1px solid rgba(139,92,246,.25); color:#a78bfa;">
                    <?php echo e($step['n']); ?>

                    <span class="absolute inset-[-5px] rounded-full border" style="border-color:rgba(139,92,246,.12);"></span>
                </div>
                <div class="font-display font-bold text-white text-[15px] mb-2 tracking-tight"><?php echo e($step['title']); ?></div>
                <p class="text-sm leading-relaxed" style="color:rgba(226,213,255,.55);"><?php echo e($step['desc']); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<hr style="border-color:rgba(139,92,246,.15);">


<?php if($featuredModels->count()): ?>
<section class="relative z-10 py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <div data-reveal class="mb-12">
            <div class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#f97316;">Modelos em destaque</div>
            <h2 class="font-display font-extrabold text-white tracking-tight leading-tight mb-4"
                style="font-size:clamp(28px,4vw,48px);">Veja nossos dashboards<br>em ação</h2>
            <p class="text-base leading-relaxed max-w-lg" style="color:rgba(226,213,255,.6);">
                Clique para visualizar os dashboards interativos.
            </p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php $__currentLoopData = $featuredModels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $model): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card-glow rounded-3xl overflow-hidden cursor-pointer" data-reveal data-delay="<?php echo e(($i % 3) + 1); ?>"
                 onclick="openModel('<?php echo e(e($model->name)); ?>','<?php echo e(e($model->category)); ?>','<?php echo e(e($model->embed_url)); ?>')"
                 style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.2);">
                <div class="h-44 flex items-center justify-center relative"
                     style="background:linear-gradient(135deg,rgba(79,13,158,.5),rgba(12,9,32,1));">
                    <span style="font-size:52px; opacity:.4;"><?php echo e($model->icon ?? '📊'); ?></span>
                    <div class="absolute inset-0" style="background:linear-gradient(to top,rgba(12,9,32,.9),transparent);"></div>
                </div>
                <div class="p-6">
                    <span class="inline-block px-3 py-1 rounded-full text-[11px] font-semibold tracking-widest uppercase mb-3"
                          style="background:rgba(139,92,246,.18); border:1px solid rgba(139,92,246,.28); color:#a78bfa;">
                        <?php echo e($model->category); ?>

                    </span>
                    <div class="font-display font-bold text-white text-[17px] mb-2 tracking-tight"><?php echo e($model->name); ?></div>
                    <p class="text-sm leading-relaxed mb-4" style="color:rgba(226,213,255,.55);">
                        <?php echo e($model->description ?? 'Clique para visualizar este dashboard interativo.'); ?>

                    </p>
                    <div class="flex items-center justify-between pt-4 border-t" style="border-color:rgba(139,92,246,.15);">
                        <span class="px-4 py-2 rounded-xl text-xs font-semibold text-white"
                              style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">Visualizar →</span>
                        <span class="text-xs" style="color:rgba(226,213,255,.4);">Power BI</span>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div class="text-center mt-12" data-reveal>
            <a href="<?php echo e(route('modelos')); ?>"
               class="px-8 py-3.5 rounded-2xl text-sm font-semibold no-underline transition-all duration-200 hover:-translate-y-0.5"
               style="color:#ede8ff; border:1px solid rgba(139,92,246,.3); background:rgba(139,92,246,.08);">
                Ver todos os modelos →
            </a>
        </div>
    </div>
</section>
<hr style="border-color:rgba(139,92,246,.15);">
<?php endif; ?>


<?php if($testimonials->count()): ?>
<section class="relative z-10 py-24 px-6">
    <div class="max-w-6xl mx-auto">
        <div data-reveal class="text-center mb-12">
            <div class="text-xs font-semibold tracking-widest uppercase mb-3" style="color:#f97316;">Cases de Sucesso</div>
            <h2 class="font-display font-extrabold text-white tracking-tight" style="font-size:clamp(28px,4vw,48px);">
                O que nossos clientes dizem
            </h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php $__currentLoopData = $testimonials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="card-glow p-8 rounded-3xl" data-reveal data-delay="<?php echo e(($i % 3) + 1); ?>"
                 style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.2);">
                <div class="text-amber-400 text-lg tracking-widest mb-4">★★★★★</div>
                <p class="text-[15px] leading-relaxed mb-6 italic" style="color:rgba(226,213,255,.85);">
                    <span style="font-size:2.5rem; font-family:Georgia,serif; color:#7c3aed; line-height:0; vertical-align:-16px; margin-right:2px;">"</span><?php echo e($t->text); ?>

                </p>
                <div class="flex items-center gap-3 pt-5 border-t" style="border-color:rgba(139,92,246,.15);">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-white text-sm flex-shrink-0"
                         style="background:linear-gradient(135deg,#4f0d9e,#c026d3);">
                        <?php echo e(strtoupper(substr($t->author_name,0,1))); ?>

                    </div>
                    <div>
                        <div class="font-semibold text-white text-sm"><?php echo e($t->author_name); ?></div>
                        <div class="text-xs mt-0.5" style="color:rgba(226,213,255,.5);"><?php echo e($t->author_company); ?></div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>
<hr style="border-color:rgba(139,92,246,.15);">
<?php endif; ?>


<section class="relative z-10 py-24 px-6 text-center">
    <div class="max-w-2xl mx-auto" data-reveal>
        <div class="text-xs font-semibold tracking-widest uppercase mb-4" style="color:#f97316;">Pronto para começar?</div>
        <h2 class="font-display font-extrabold text-white tracking-tight mb-5"
            style="font-size:clamp(28px,4vw,52px); letter-spacing:-0.02em;">
            Transforme seus dados em<br><span class="text-grad">vantagem competitiva</span>
        </h2>
        <p class="text-base mb-10 leading-relaxed" style="color:rgba(226,213,255,.6);">
            Agende uma demonstração gratuita de 30 minutos e descubra
            o potencial do Power BI para o seu negócio.
        </p>
        <a href="<?php echo e(route('contato')); ?>"
           class="inline-flex items-center gap-2 px-10 py-4 rounded-2xl text-base font-semibold text-white no-underline
                  transition-all duration-200 hover:opacity-85 hover:-translate-y-1"
           style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 12px 40px rgba(79,13,158,.5);">
            🚀 Solicitar Demonstração Gratuita
        </a>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\projects\bismart-landing\resources\views/public/home.blade.php ENDPATH**/ ?>