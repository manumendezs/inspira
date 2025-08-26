<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Criar Conta</title>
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
      align-items: center;
      justify-content: center;
      gap: 60px;
      width: 90%;
      max-width: 1000px;
    }

    /* Logo */
    .logo img {
      width: 500px;
      height: auto;
    }

    /* Área do formulário */
    .form-container {
      background: white;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 6px 20px rgba(0,0,0,0.08);
      width: 380px;
      text-align: center;
    }

    .headline {
      font-size: 24px;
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

    /* Botões */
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
      margin-top: 10px;
      transition: 0.3s;
    }
    .btn-criar:hover {
      opacity: 0.9;
    }

    .btn-voltar {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 12px;
      font-size: 14px;
      font-weight: 600;
      cursor: pointer;
      background: #836fff;
      color: white;
      margin-bottom: 20px;
      transition: 0.3s;
    }
    .btn-voltar:hover {
      opacity: 0.9;
    }

    /* Link para login */
    .link-voltar {
      margin-top: 15px;
      font-size: 14px;
    }
    .link-voltar a {
      text-decoration: none;
      color: #5d4ca1;
      font-weight: 600;
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Logo -->
    <div class="logo">
      <img src="<?php echo e(asset('img/logo_transparente.png')); ?>" alt="Logo">
    </div>

    <!-- Formulário de Cadastro -->
    <div class="form-container">
      <div class="headline">Crie sua conta<br>e cuide das suas emoções</div>
      <form action="#" method="post">
        <input type="text" placeholder="Nome completo" required>
        <input type="email" placeholder="Email" required>
        <input type="tel" placeholder="Telefone" required>
        <input type="password" placeholder="Senha" required>
        <input type="password" placeholder="Confirmar Senha" required>
        <button type="submit" class="btn-criar">Criar Conta</button>
      </form>
      <div class="link-voltar">
        Já tem conta?

        <a href="<?php echo e(route('site.login')); ?>">Entrar</a>
      </div>
    </div>
  </div>
</body>
</html>
<?php /**PATH C:\Users\Aluno\Desktop\tcc\inspira\resources\views/criar_conta.blade.php ENDPATH**/ ?>