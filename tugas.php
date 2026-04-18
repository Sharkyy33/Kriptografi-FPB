<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Kalkulator FPB Euclidean</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .container {
      background: white;
      border-radius: 24px;
      padding: 2rem;
      width: 100%;
      max-width: 500px;
      box-shadow: 0 20px 60px rgba(0,0,0,0.2);
    }

    .header {
      text-align: center;
      margin-bottom: 2rem;
    }

    .header .icon {
      font-size: 48px;
      display: block;
      animation: bounce 1.2s ease-in-out infinite;
    }

    @keyframes bounce {
      0%, 100% { transform: translateY(0); }
      50%       { transform: translateY(-8px); }
    }

    @keyframes pop {
      0%   { transform: scale(0.8); opacity: 0; }
      100% { transform: scale(1);   opacity: 1; }
    }

    .header h2 {
      font-size: 22px;
      font-weight: 700;
      color: #3C3489;
      margin: 8px 0 4px;
    }

    .header p {
      font-size: 14px;
      color: #888;
    }

    form {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
      margin-bottom: 16px;
    }

    .field { display: flex; flex-direction: column; gap: 6px; }
    .field:last-child { grid-column: 1 / -1; }

    label {
      font-size: 13px;
      font-weight: 600;
      color: #555;
    }

    input[type="number"] {
      width: 100%;
      padding: 12px 8px;
      font-size: 22px;
      font-weight: 700;
      text-align: center;
      border: 2px solid #e0e0e0;
      border-radius: 12px;
      outline: none;
      color: #3C3489;
      transition: border-color 0.2s;
    }

    input[type="number"]:focus { border-color: #534AB7; }

    button[type="submit"] {
      width: 100%;
      padding: 14px;
      font-size: 16px;
      font-weight: 700;
      border: none;
      border-radius: 14px;
      cursor: pointer;
      background: #534AB7;
      color: white;
      transition: background 0.2s, transform 0.1s;
      letter-spacing: 0.5px;
    }

    button[type="submit"]:hover  { background: #3C3489; }
    button[type="submit"]:active { transform: scale(0.97); }

    .hasil {
      margin-top: 20px;
      padding: 1.5rem;
      border-radius: 16px;
      text-align: center;
      animation: pop 0.35s cubic-bezier(.34,1.56,.64,1) forwards;
      background: #E6F1FB;
      border: 2px solid #85B7EB;
    }

    .hasil .fpb-label {
      font-size: 14px;
      color: #0C447C;
      margin-bottom: 4px;
    }

    .hasil .fpb-angka {
      font-size: 52px;
      font-weight: 800;
      color: #0C447C;
      line-height: 1.1;
      margin-bottom: 12px;
    }

    .hasil span {
      display: inline-block;
      font-size: 13px;
      font-weight: 700;
      padding: 5px 16px;
      border-radius: 999px;
    }

    .hasil span[style*="green"] {
      background: #639922 !important;
      color: #EAF3DE !important;
    }

    .hasil span[style*="red"] {
      background: #185FA5 !important;
      color: #E6F1FB !important;
    }
  </style>
</head>
<body>

<div class="container">
  <div class="header">
    <span class="icon">🧮</span>
    <h2>Kalkulator FPB Euclidean</h2>
    <p>Temukan Faktor Persekutuan Terbesar dengan gaya!</p>
  </div>

  <form method="POST">
    <div class="field">
      <label>✨ Angka 1 (Nilai A):</label>
      <input type="number" name="a" required>
    </div>

    <div class="field">
      <label>🌟 Angka 2 (Nilai B):</label>
      <input type="number" name="b" required>
    </div>

    <div class="field">
      <button type="submit" name="hitung">Hitung FPB 🚀</button>
    </div>
  </form>

  <?php
  // Fungsi Euclidean
  function hitungFPB($a, $b) {
      while ($b != 0) {
          $temp = $b;
          $b = $a % $b;
          $a = $temp;
      }
      return $a;
  }

  // Proses jika tombol ditekan
  if (isset($_POST['hitung'])) {
      $a = $_POST['a'];
      $b = $_POST['b'];

      $fpb = hitungFPB($a, $b);

      echo "<div class='hasil'>";
      echo "<div class='fpb-label'>FPB dari $a dan $b adalah:</div>";
      echo "<div class='fpb-angka'>$fpb</div>";

      if ($fpb == 1) {
          echo "<span style='color:green'>✅ RELATIF PRIMA</span>";
      } else {
          echo "<span style='color:red'>❌ TIDAK RELATIF PRIMA</span>";
      }

      echo "</div>";
  }
  ?>

</div>

</body>
</html>