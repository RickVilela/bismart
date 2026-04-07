
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Página não encontrada – BI Smart Lab</title>
    <link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
</head>
<body>

<div class="bg-noise" aria-hidden="true"></div>
<div class="orb orb-1" aria-hidden="true"></div>
<div class="orb orb-2" aria-hidden="true"></div>

<div style="min-height: 100vh; display: flex; align-items: center; justify-content: center; text-align: center; padding: 40px; position: relative; z-index: 1;">
    <div>
        <div style="font-family: 'Syne', sans-serif; font-size: clamp(80px, 15vw, 160px); font-weight: 800; line-height: 1;
                    background: linear-gradient(135deg, #4B0082, #C026D3, #FF8C00);
                    -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
            404
        </div>
        <h1 style="font-family: 'Syne', sans-serif; font-size: 28px; font-weight: 700; color: #fff; margin: 16px 0 12px;">
            Página não encontrada
        </h1>
        <p style="color: rgba(232,224,240,.6); font-size: 16px; max-width: 380px; margin: 0 auto 36px; line-height: 1.7;">
            O link que você acessou não existe ou foi removido.
            Volte para a página inicial e continue navegando.
        </p>
        <div style="display: flex; gap: 14px; justify-content: center; flex-wrap: wrap;">
            <a href="<?php echo e(route('home')); ?>"
               style="padding: 13px 28px; border-radius: 10px; background: linear-gradient(135deg,#4B0082,#C026D3);
                      color: #fff; font-size: 14px; font-weight: 600; text-decoration: none;">
                ← Voltar ao Início
            </a>
            <a href="<?php echo e(route('contato')); ?>"
               style="padding: 13px 28px; border-radius: 10px; border: 1px solid rgba(138,43,226,.35);
                      color: rgba(232,224,240,.8); font-size: 14px; font-weight: 500; text-decoration: none;">
                Falar com Suporte
            </a>
        </div>
    </div>
</div>

<script src="<?php echo e(asset('js/app.js')); ?>"></script>
</body>
</html>
<?php /**PATH C:\projects\bismart-landing\resources\views/errors/404.blade.php ENDPATH**/ ?>