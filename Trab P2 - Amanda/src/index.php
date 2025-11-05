<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastro de Usuário</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
      color: #fff;
      background: linear-gradient(180deg, #000000, #2b2b2b);
    }

    h1 {
      margin-bottom: 20px;
      font-size: 2em;
      letter-spacing: 1px;
    }

    form {
      background-color: rgba(255, 255, 255, 0.05);
      padding: 30px 40px;
      border-radius: 15px;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
      text-align: center;
    }

    label {
      display: block;
      margin-top: 10px;
      font-weight: bold;
      font-size: 1.1em;
    }

    input {
      width: 250px;
      padding: 10px;
      margin-top: 5px;
      border: none;
      border-radius: 5px;
      outline: none;
      font-size: 1em;
    }

    button {
      margin-top: 20px;
      background-color: #f1c40f;
      color: #000;
      border: none;
      padding: 10px 20px;
      font-size: 1.1em;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    button:hover {
      background-color: #ffe44d;
      transform: scale(1.05);
    }

    .patinho {
      position: fixed;
      bottom: 20px;
      text-align: center;
      font-size: 3em;
      width: 100%;
    }

    .patinho img {
      width: 280px;
      height: auto;
    }
  </style>
</head>
<body>
  <h1>Cadastro de Usuário</h1>
  <form action="salvar.php" method="POST">
    <label>Nome:</label>
    <input type="text" name="nome" required>

    <label>E-mail:</label>
    <input type="email" name="email" required>

    <button type="submit">Cadastrar</button>
  </form>
  <p style="margin-top:20px;">
  <a href="listar.php" style="color:#f1c40f; text-decoration:none; font-weight:bold;">Ver usuários cadastrados</a>
</p>

  <div class="patinho">
  <img src="patinho.png" alt="Patinho amarelo">
</div>
  -->
</body>
</html>
