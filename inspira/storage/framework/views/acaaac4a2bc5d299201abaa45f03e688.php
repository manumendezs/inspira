<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tela de Login</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #f3e7ff, #e3f0ff);
      height: 100vh;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
    }

    .container {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: center;
      gap: 60px;
      width: 90%;
      max-width: 1000px;
    }

    .logo img {
      width: 100%;
      max-width: 500px;
      height: auto;
    }

    .form-container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      width: 350px;
      text-align: center;
    }

    .headline {
      font-size: 26px;
      font-weight: 600;
      color: #5d4ca1;
      margin-bottom: 25px;
      line-height: 1.3;
    }

    input {
      width: 100%;
      padding: 14px;
      margin-bottom: 15px;
      border: 1px solid #ddd;
      border-radius: 12px;
      font-size: 14px;
      box-sizing: border-box;
    }

    input:focus {
      border-color: #836fff;
      outline: none;
      box-shadow: 0 0 6px rgba(131, 111, 255, 0.3);
    }

    .btn-entrar {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      background: linear-gradient(90deg, #836fff, #5d4ca1);
      color: white;
      margin-bottom: 12px;
      transition: 0.3s;
    }
    .btn-entrar:hover {
      opacity: 0.9;
    }

    .btn-criar {
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 12px;
      font-size: 16px;
      font-weight: 600;
      cursor: pointer;
      background: linear-gradient(90deg, #8ec5fc, #e0c3fc, #fcb3e3);
      color: #333;
      transition: 0.3s;
    }
    .btn-criar:hover {
      opacity: 0.9;
    }

    @media (max-width: 768px) {
      .container {
        flex-direction: column;
        gap: 30px;
      }
      .logo img {
        max-width: 300px;
      }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Logo com fundo transparente -->
    <div class="logo">
      <img src="img/logo_transparente.png" alt="Logo">
    </div>

    <!-- Formulário -->
    <div class="form-container">
      <div class="headline">Conecte-se com<br>suas emoções</div>
      <form action="#" method="post">
        <input type="email" placeholder="Email" required>
        <input type="password" placeholder="Senha" required>
        <button type="submit" class="btn-entrar">Entrar</button>
        <!-- Botão Criar Conta com redirecionamento -->
        <button type="button" class="btn-criar" onclick="window.location.href='<?php echo e(route('site.cadastrar')); ?>'">Criar Conta</button>
      </form>
    </div>
  </div>
</body>
</html>
<?php /**PATH C:\Users\Aluno\Desktop\tcc\inspira\resources\views/entrar.blade.php ENDPATH**/ ?>