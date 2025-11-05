<?php
include 'conexao.php';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Usuários Cadastrados</title>
  <style>
    body {
      margin: 0;
      height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-start;
      font-family: Arial, sans-serif;
      background: linear-gradient(180deg, #000000, #2b2b2b);
      color: #fff;
      padding-top: 40px;
    }

    h1 {
      margin-bottom: 20px;
      font-size: 2em;
      letter-spacing: 1px;
    }

    table {
      border-collapse: collapse;
      width: 80%;
      max-width: 600px;
      background-color: rgba(255, 255, 255, 0.05);
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);
    }

    th, td {
      padding: 12px 15px;
      text-align: left;
    }

    th {
      background-color: rgba(241, 196, 15, 0.9);
      color: #000;
      font-weight: bold;
      font-size: 1.1em;
    }

    tr:nth-child(even) {
      background-color: rgba(255, 255, 255, 0.05);
    }

    tr:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    a {
      color: #f1c40f;
      text-decoration: none;
      margin-top: 20px;
      font-weight: bold;
    }

    a:hover {
      color: #ffe44d;
    }

    .patinho {
      position: fixed;
      bottom: 20px;
      text-align: center;
      font-size: 3em;
      width: 100%;
    }

    .patinho img {
      width: 80px;
      height: auto;
    }
  </style>
</head>
<body>
  <h1>Usuários Cadastrados</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Nome</th>
      <th>E-mail</th>
    </tr>
    <?php
    $sql = "SELECT * FROM usuarios ORDER BY id DESC";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . $row['id'] . "</td>";
            echo "<td>" . htmlspecialchars($row['nome']) . "</td>";
            echo "<td>" . htmlspecialchars($row['email']) . "</td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='3' style='text-align:center;'>Nenhum usuário cadastrado ainda.</td></tr>";
    }

    $conn->close();
    ?>
  </table>

  <a href="index.php">⬅ Voltar para o cadastro</a>

  <div class="patinho">
    <img src="patinho.png" alt="Patinho amarelo">
  </div>
</body>
</html>
