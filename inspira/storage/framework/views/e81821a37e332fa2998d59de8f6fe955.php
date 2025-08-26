<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Início - Conecte-se</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    body {
      margin: 0;
      font-family: 'Inter', sans-serif;
      background: linear-gradient(135deg, #d5d8ff, #e5d9ff);
      color: #3b2f80;
    }

    .app {
      display: grid;
      grid-template-columns: 260px 1fr;
      height: 100vh;
    }

    /* Sidebar */
    .sidebar {
      background: rgba(255, 255, 255, 0.5);
      backdrop-filter: blur(12px);
      padding: 20px;
      display: flex;
      flex-direction: column;
      border-right: 1px solid rgba(0, 0, 0, 0.05);
    }

    .user {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 30px;
      font-weight: 600;
    }

    .avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background: #b7aaff;
    }

    .menu {
      display: flex;
      flex-direction: column;
      gap: 20px;
      font-size: 15px;
    }

    .menu-item {
      display: flex;
      align-items: center;
      gap: 10px;
      cursor: pointer;
      color: #3b2f80;
      font-weight: 500;
    }

    /* Main content */
    .main {
      padding: 40px;
      background: rgba(255, 255, 255, 0.6);
      backdrop-filter: blur(12px);
    }

    h1 {
      margin: 0 0 20px;
      font-size: 26px;
      font-weight: 700;
      color: #3b2f80;
    }

    .post-box {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 30px;
    }

    .post-box input {
      flex: 1;
      padding: 12px;
      border-radius: 10px;
      border: none;
      outline: none;
      font-size: 15px;
      background: #f2f0ff;
    }

    .post-box button {
      background: #9a87ff;
      border: none;
      padding: 12px 20px;
      border-radius: 10px;
      color: white;
      font-weight: 600;
      cursor: pointer;
      transition: 0.2s;
    }

    .post-box button:hover {
      background: #7a65e0;
    }

    .section-title {
      font-size: 18px;
      font-weight: 600;
      margin-bottom: 20px;
    }

    .feed {
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .post {
      background: #f2f0ff;
      padding: 14px;
      border-radius: 12px;
      height: 60px;
    }
  </style>
</head>
<body>
  <div class="app">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="user">
        <div class="avatar"></div>
        <span>Usuário</span>
      </div>
      <nav class="menu">
        <div class="menu-item">👤 Perfil</div>
        <div class="menu-item">🔍 Explorar</div>
        <div class="menu-item">💬 Desabafos</div>
        <div class="menu-item">👥 Comunidades de apoio</div>
        <div class="menu-item">🔖 Itens salvos</div>
      </nav>
    </aside>

    <!-- Main -->
    <main class="main">
      <h1>Conecte-se com suas emoções</h1>
      <div class="post-box">
        <input type="text" placeholder="O que está acontecendo?">
        <button>Postar</button>
      </div>
      <div class="section-title">Desabafos</div>
      <div class="feed">
        <div class="post"></div>
        <div class="post"></div>
        <div class="post"></div>
      </div>
    </main>
  </div>
</body>
</html>
<?php /**PATH C:\Users\Aluno\Desktop\tcc\inspira\resources\views/inicio.blade.php ENDPATH**/ ?>