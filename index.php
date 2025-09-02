<?php
include 'db.php';

// Ajouter un message
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $pseudo = $_POST['pseudo'];
    $message = $_POST['message'];

    if (!empty($pseudo) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO messages (pseudo, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $pseudo, $message);
        $stmt->execute();
    }
}

// Récupérer les messages
$result = $conn->query("SELECT * FROM messages ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Livre d'or</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <h1>📖 Livre d’or</h1>
  
  <form method="post">
    <input type="text" name="pseudo" placeholder="Votre pseudo" required>
    <textarea name="message" placeholder="Votre message" required></textarea>
    <button type="submit">Envoyer</button>
  </form>

  <h2>Messages :</h2>
  <?php while($row = $result->fetch_assoc()): ?>
    <div class="message">
      <strong><?= htmlspecialchars($row['pseudo']) ?> :</strong>
      <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
      <small>Posté le <?= $row['created_at'] ?></small>
    </div>
  <?php endwhile; ?>
</body>
</html>
