<?php
// Лабораторна робота №4, варіант 2. Збереження голосу та виведення результатів
$file = "votes.txt";
$options = ["HTML", "CSS", "JavaScript", "PHP", "Python"];
$message = "";

// Зчитуємо результати з файлу у масив: варіант => кількість голосів
$votes = [];
foreach ($options as $option) {
    $votes[$option] = 0;
}
if (file_exists($file)) {
    $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        list($name, $count) = explode("=", $line);
        if (isset($votes[$name])) {
            $votes[$name] = (int)$count;
        }
    }
}

// Якщо форму надіслано - додаємо голос і записуємо файл
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["vote"]) && in_array($_POST["vote"], $options)) {
        $votes[$_POST["vote"]]++;
        $text = "";
        foreach ($votes as $name => $count) {
            $text .= $name . "=" . $count . "\n";
        }
        $f = fopen($file, "w");
        fwrite($f, $text);
        fclose($f);
        $message = "Дякуємо! Ваш голос за «" . $_POST["vote"] . "» зараховано.";
    } else {
        $message = "Помилка: ви не обрали жодного варіанта.";
    }
}

$total = array_sum($votes);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
  <meta charset="UTF-8">
  <meta name="author" content="Муленко Станіслав">
  <title>Лабораторна робота №4 – Результати голосування</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header id="header">
    <h1>Результати голосування</h1>
    <p>Лабораторна робота №4, варіант 2</p>
  </header>

  <main id="content">
    <section>
      <?php if ($message != ""): ?>
        <p class="message"><?php echo $message; ?></p>
      <?php endif; ?>

      <h2>Найцікавіша технологія веб-розробки</h2>
      <table>
        <tr><th>Варіант</th><th>Голосів</th><th>Відсоток</th></tr>
        <?php foreach ($votes as $name => $count): ?>
          <?php $percent = ($total > 0) ? round($count * 100 / $total) : 0; ?>
          <tr>
            <td><?php echo $name; ?></td>
            <td><?php echo $count; ?></td>
            <td>
              <div class="bar" style="width: <?php echo $percent * 2; ?>px"></div>
              <?php echo $percent; ?>%
            </td>
          </tr>
        <?php endforeach; ?>
      </table>
      <p>Усього голосів: <b><?php echo $total; ?></b></p>
      <p><a href="index.php">Повернутися до голосування</a></p>
    </section>
  </main>

  <footer id="footer">
    <p>&copy; <?php echo date("Y"); ?> Муленко Станіслав, група КІУКІу-25-1</p>
  </footer>
</body>
</html>
