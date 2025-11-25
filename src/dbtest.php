<?php
error_reporting(E_ALL);

$servername = "mysql1";
$username   = "root";
$password   = getenv("MYSQL_ROOT_PASSWORD");
$dbname     = getenv("MYSQL_DATABASE"); 

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// proses form: insert data baru kalau ada POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama   = isset($_POST['nama']) ? trim($_POST['nama']) : '';
    $alamat = isset($_POST['alamat']) ? trim($_POST['alamat']) : '';

    if ($nama !== '' && $alamat !== '') {
        $stmt = $conn->prepare("INSERT INTO mydata (nama, alamat) VALUES (:nama, :alamat)");
        $stmt->execute([
            ':nama'   => $nama,
            ':alamat' => $alamat,
        ]);
    } else {
        echo "<p>Nama dan alamat tidak boleh kosong.</p>";
    }
}

// ambil semua data setelah (atau tanpa) insert
$stm  = $conn->query("SELECT * FROM mydata");
$data = $stm->fetchAll(PDO::FETCH_ASSOC);

// form input
?>
<form method="post">
    <label>Nama:
        <input type="text" name="nama" required>
    </label>
    <br>
    <label>Alamat:
        <input type="text" name="alamat" required>
    </label>
    <br>
    <button type="submit">Simpan</button>
</form>

<hr>

<?php
// tampilkan tabel
echo '<table border="1" cellpadding="5" cellspacing="0">';
echo '<tr><th>ID</th><th>Nama</th><th>Alamat</th></tr>';

foreach ($data as $v) {
    echo '<tr>';
    echo '<td>' . htmlspecialchars($v['id']) . '</td>';
    echo '<td>' . htmlspecialchars($v['nama']) . '</td>';
    echo '<td>' . htmlspecialchars($v['alamat']) . '</td>';
    echo '</tr>';
}
echo '</table>';
