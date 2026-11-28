<?php
// Лабораторна робота №4, варіант 2. Форма для голосування
$options = ["HTML", "CSS", "JavaScript", "PHP", "Python"];
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="author" content="Муленко Станіслав">
  <title>Лабораторна робота №4 – Голосування</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header id="header">
    <h1>Система голосування</h1>
    <p>Лабораторна робота №4, варіант 2</p>
  </header>

  <main id="content">
    <section>
      <h2>Яку технологію веб-розробки ви вважаєте найцікавішою?</h2>
      <form action="result.php" method="post">
        <?php foreach ($options as $option): ?>
          <label>
            <input type="radio" name="vote" value="<?php echo $option; ?>">
            <?php echo $option; ?>
          </label>
        <?php endforeach; ?>
        <button type="submit">Проголосувати</button>
      </form>
      <p><a href="result.php">Переглянути результати без голосування</a></p>
    </section>
  </main>

  <footer id="footer">
    <p>&copy; <?php echo date("Y"); ?> Муленко Станіслав, група КІУКІу-25-1</p>
  </footer>
</body>
</html>
