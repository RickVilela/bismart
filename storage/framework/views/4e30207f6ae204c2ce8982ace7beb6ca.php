
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Login – BI Smart Lab</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>tailwind.config={theme:{extend:{fontFamily:{sans:['"Plus Jakarta Sans"','-apple-system','BlinkMacSystemFont','sans-serif']}}}}</script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo e(asset('css/custom.css')); ?>">
</head>
<body class="font-sans antialiased min-h-screen flex items-center justify-center p-6" style="background:#060412; color:#ede8ff;">

<div class="bg-noise" aria-hidden="true"></div>
<div class="orb orb-1" aria-hidden="true"></div>
<div class="orb orb-2" aria-hidden="true"></div>

<div class="relative z-10 w-full max-w-sm">
    <div class="rounded-3xl overflow-hidden" style="background:rgba(79,13,158,.13); border:1px solid rgba(139,92,246,.22);">
        <div class="p-10">

            
            <div class="text-center mb-8">
                <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-3xl mx-auto mb-4"
                     style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 8px 32px rgba(79,13,158,.5);">
                    📊
                </div>
                <div class="font-display font-extrabold text-white text-xl tracking-tight">BI Smart Lab</div>
                <div class="text-xs mt-1 tracking-widest uppercase" style="color:rgba(226,213,255,.45);">Área Administrativa</div>
            </div>

            <div class="font-display font-bold text-white text-center text-lg mb-1 tracking-tight">Bem-vindo de volta</div>
            <p class="text-sm text-center mb-7" style="color:rgba(226,213,255,.5);">Entre com suas credenciais de acesso</p>

            <?php if($errors->any()): ?>
            <div class="flex items-center gap-2.5 px-4 py-3.5 rounded-2xl mb-5 text-sm"
                 style="background:rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.25); color:#fca5a5;">
                ❌ <?php echo e($errors->first()); ?>

            </div>
            <?php endif; ?>

            <?php if(session('status')): ?>
            <div class="px-4 py-3.5 rounded-2xl mb-5 text-sm"
                 style="background:rgba(34,197,94,.1); border:1px solid rgba(34,197,94,.25); color:#86efac;">
                ✅ <?php echo e(session('status')); ?>

            </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>">
                <?php echo csrf_field(); ?>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color:rgba(226,213,255,.8);">E-mail</label>
                    <input type="email" name="email" value="<?php echo e(old('email')); ?>"
                           class="field w-full px-4 py-3 rounded-xl text-sm transition"
                           style="background:rgba(255,255,255,.06); border:1px solid rgba(139,92,246,.25); color:#fff; outline:none;"
                           placeholder="admin@bismartlab.com.br" autofocus required>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs mt-1.5" style="color:#f87171;"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium mb-2" style="color:rgba(226,213,255,.8);">Senha</label>
                    <input type="password" name="password"
                           class="field w-full px-4 py-3 rounded-xl text-sm transition"
                           style="background:rgba(255,255,255,.06); border:1px solid rgba(139,92,246,.25); color:#fff; outline:none;"
                           placeholder="••••••••" required>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="text-xs mt-1.5" style="color:#f87171;"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="flex items-center justify-between mb-6">
                    <label class="flex items-center gap-2 cursor-pointer text-sm" style="color:rgba(226,213,255,.6);">
                        <input type="checkbox" name="remember" class="rounded" style="accent-color:#7c3aed;">
                        Manter conectado
                    </label>
                    <?php if(Route::has('password.request')): ?>
                    <a href="<?php echo e(route('password.request')); ?>" class="text-sm no-underline transition hover:text-white" style="color:#a78bfa;">
                        Esqueci a senha
                    </a>
                    <?php endif; ?>
                </div>
                <button type="submit"
                        class="w-full py-3.5 rounded-2xl text-sm font-semibold text-white transition-all hover:opacity-85 hover:-translate-y-0.5"
                        style="background:linear-gradient(135deg,#4f0d9e,#c026d3); box-shadow:0 8px 28px rgba(79,13,158,.45);">
                    Entrar no Painel
                </button>
            </form>

            <div class="text-center mt-6">
                <a href="<?php echo e(route('home')); ?>" class="text-sm no-underline transition" style="color:rgba(226,213,255,.45);">
                    ← Voltar ao site
                </a>
            </div>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\projects\bismart-landing\resources\views/auth/login.blade.php ENDPATH**/ ?>