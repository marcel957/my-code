<?php
session_start();
if (!isset($_SESSION['user_logged_in']) || $_SESSION['user_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}
include("../koneksi.php");
// Tambah data
if (isset($_POST['submit']) && $_POST['submit'] == 'Tambah') {
    $DetailID = trim($_POST['DetailID'] ?? '');
    $PenjualanID = trim($_POST['PenjualanID'] ?? '');
    $ProdukID = trim($_POST['ProdukID'] ?? '');
    $JumlahProduk = $_POST['JumlahProduk'] ?? 0;
    
    // Hitung Subtotal otomatis
    $Subtotal = 0;
    if (!empty($ProdukID)) {
        $stmt_harga = $mysqli->prepare("SELECT Harga FROM produk WHERE ProdukID = ?");
        $stmt_harga->bind_param("i", $ProdukID);
        $stmt_harga->execute();
        $result_harga = $stmt_harga->get_result();
        if ($row_harga = $result_harga->fetch_assoc()) {
            $Subtotal = $row_harga['Harga'] * $JumlahProduk;
        }
        $stmt_harga->close();
    }

    // Validasi input
    if (empty($DetailID) || empty($PenjualanID) || empty($ProdukID) || $JumlahProduk <= 0) {
        $error = "Semua field harus diisi dengan benar!";
    } else {
        // Cek apakah PenjualanID ada di tabel penjualan
        $stmt_check_penjualan = $mysqli->prepare("SELECT PenjualanID FROM `penjualan` WHERE `PenjualanID`=?");
        $stmt_check_penjualan->bind_param("i", $PenjualanID);
        $stmt_check_penjualan->execute();
        $result_penjualan = $stmt_check_penjualan->get_result();

        // Cek apakah ProdukID ada di tabel produk
        $stmt_check_produk = $mysqli->prepare("SELECT ProdukID FROM `produk` WHERE `ProdukID`=?");
        $stmt_check_produk->bind_param("i", $ProdukID);
        $stmt_check_produk->execute();
        $result_produk = $stmt_check_produk->get_result();

        if ($result_penjualan->num_rows == 0) {
            $error = "Penjualan ID tidak ditemukan!";
        } elseif ($result_produk->num_rows == 0) {
            $error = "Produk ID tidak ditemukan!";
        } else {
            $stmt = $mysqli->prepare("INSERT INTO `detailpenjualan`(`DetailID`, `PenjualanID`, `ProdukID`, `JumlahProduk`, `Subtotal`) VALUES (?, ?, ?, ?, ?)");
            if ($stmt === false) {
                die("Error: " . $mysqli->error);
            }
            $stmt->bind_param("iiiid", $DetailID, $PenjualanID, $ProdukID, $JumlahProduk, $Subtotal);
            if ($stmt->execute()) {
                header("Location:detailpenjualan.php");
                exit;
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmt_check_penjualan->close();
        $stmt_check_produk->close();
    }
}

// Update data
if (isset($_POST['submit']) && $_POST['submit'] == 'Update') {
    $DetailID = trim($_POST['DetailID'] ?? '');
    $PenjualanID = trim($_POST['PenjualanID'] ?? '');
    $ProdukID = trim($_POST['ProdukID'] ?? '');
    $JumlahProduk = $_POST['JumlahProduk'] ?? 0;
    
    // Hitung Subtotal otomatis
    $Subtotal = 0;
    if (!empty($ProdukID)) {
        $stmt_harga = $mysqli->prepare("SELECT Harga FROM produk WHERE ProdukID = ?");
        $stmt_harga->bind_param("i", $ProdukID);
        $stmt_harga->execute();
        $result_harga = $stmt_harga->get_result();
        if ($row_harga = $result_harga->fetch_assoc()) {
            $Subtotal = $row_harga['Harga'] * $JumlahProduk;
        }
        $stmt_harga->close();
    }

    // Validasi input
    if (empty($DetailID) || empty($PenjualanID) || empty($ProdukID) || $JumlahProduk <= 0) {
        $error = "Semua field harus diisi dengan benar!";
    } else {
        // Cek apakah PenjualanID ada di tabel penjualan
        $stmt_check_penjualan = $mysqli->prepare("SELECT PenjualanID FROM `penjualan` WHERE `PenjualanID`=?");
        $stmt_check_penjualan->bind_param("i", $PenjualanID);
        $stmt_check_penjualan->execute();
        $result_penjualan = $stmt_check_penjualan->get_result();

        // Cek apakah ProdukID ada di tabel produk
        $stmt_check_produk = $mysqli->prepare("SELECT ProdukID FROM `produk` WHERE `ProdukID`=?");
        $stmt_check_produk->bind_param("i", $ProdukID);
        $stmt_check_produk->execute();
        $result_produk = $stmt_check_produk->get_result();

        if ($result_penjualan->num_rows == 0) {
            $error = "Penjualan ID tidak ditemukan!";
        } elseif ($result_produk->num_rows == 0) {
            $error = "Produk ID tidak ditemukan!";
        } else {
            $stmt = $mysqli->prepare("UPDATE `detailpenjualan` SET `PenjualanID`=?, `ProdukID`=?, `JumlahProduk`=?, `Subtotal`=? WHERE `DetailID`=?");
            if ($stmt === false) {
                die("Error: " . $mysqli->error);
            }
            $stmt->bind_param("iiiid", $PenjualanID, $ProdukID, $JumlahProduk, $Subtotal, $DetailID);
            if ($stmt->execute()) {
                header("Location:detailpenjualan.php");
                exit;
            } else {
                $error = "Error: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmt_check_penjualan->close();
        $stmt_check_produk->close();
    }
}

// Hapus data
if (isset($_GET['hapus'])) {
    $DetailID = trim($_GET['hapus']);
    $stmt = $mysqli->prepare("DELETE FROM `detailpenjualan` WHERE `DetailID`=?");
    if ($stmt === false) {
        die("Error: " . $mysqli->error);
    }
    $stmt->bind_param("i", $DetailID);
    if ($stmt->execute()) {
        header("Location:detailpenjualan.php");
        exit;
    } else {
        $error = "Error: " . $stmt->error;
    }
    $stmt->close();
}

// Edit data
$edit_data = null;
if (isset($_GET['edit'])) {
    $DetailID = trim($_GET['edit']);
    $stmt = $mysqli->prepare("SELECT * FROM `detailpenjualan` WHERE `DetailID`=?");
    if ($stmt === false) {
        die("Error: " . $mysqli->error);
    }
    $stmt->bind_param("i", $DetailID);
    $stmt->execute();
    $edit_result = $stmt->get_result();
    $edit_data = $edit_result->fetch_array();
    $stmt->close();
}

$result = $mysqli->query("SELECT `DetailID`, `PenjualanID`, `ProdukID`, `JumlahProduk`, `Subtotal` FROM `detailpenjualan`");
if (!$result) {
    die("Query Error: " . $mysqli->error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Detail Penjualan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { background: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; padding: 20px; color: #333; }
        .container { max-width: 900px; margin: 0 auto; }
        h2 { font-size: 24px; margin-bottom: 20px; color: #2c3e50; font-weight: 600; }
        
        /* Form Styles */
        .form-container { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); padding: 20px; margin-bottom: 20px; border: none; }
        .form-title { font-size: 16px; margin-bottom: 15px; font-weight: 700; color: #2c3e50; border-bottom: 2px solid #f0f0f0; padding-bottom: 10px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 13px; margin-bottom: 5px; font-weight: 600; color: #555; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 6px; font-size: 13px; transition: border-color 0.3s; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #4CAF50; box-shadow: 0 0 0 3px rgba(76, 175, 80, 0.1); }
        
        /* Button Styles */
        .button-group { display: flex; gap: 10px; margin-top: 20px; }
        button, .btn-reset { 
            flex: 1; 
            padding: 10px 15px; 
            border: none; 
            border-radius: 6px; 
            font-size: 13px; 
            font-weight: 600; 
            cursor: pointer; 
            transition: all 0.3s ease; 
            text-transform: uppercase; 
            letter-spacing: 0.5px;
            text-align: center;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .btn-submit { 
            background: linear-gradient(135deg, #4CAF50 0%, #45a049 100%); 
            color: white; 
            box-shadow: 0 4px 6px rgba(76, 175, 80, 0.2);
        }
        .btn-submit:hover { 
            background: linear-gradient(135deg, #45a049 0%, #388E3C 100%); 
            transform: translateY(-1px);
            box-shadow: 0 6px 12px rgba(76, 175, 80, 0.3);
        }
        
        .btn-reset { 
            background: #f5f5f5; 
            color: #666; 
            border: 1px solid #ddd;
        }
        .btn-reset:hover { 
            background: #e0e0e0; 
            color: #333;
        }

        /* Table Styles */
        .table-wrapper { background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden; border: none; margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th { background: #f8f9fa; padding: 12px 15px; text-align: left; font-size: 12px; font-weight: 700; color: #555; border-bottom: 2px solid #eee; }
        td { padding: 12px 15px; border-bottom: 1px solid #eee; font-size: 13px; color: #444; }
        tr:last-child td { border-bottom: none; }
        tr:hover { background: #f8f9fa; }
        
        /* Action Buttons */
        .action-buttons { display: flex; gap: 8px; }
        .btn-edit, .btn-delete { 
            padding: 6px 12px; 
            font-size: 11px; 
            border-radius: 4px; 
            text-decoration: none; 
            color: white; 
            font-weight: 600; 
            transition: all 0.2s; 
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            display: inline-block;
        }
        .btn-edit { background: #3498db; }
        .btn-edit:hover { background: #2980b9; transform: translateY(-1px); box-shadow: 0 4px 8px rgba(52, 152, 219, 0.3); }
        .btn-delete { background: #e74c3c; }
        .btn-delete:hover { background: #c0392b; transform: translateY(-1px); box-shadow: 0 4px 8px rgba(231, 76, 60, 0.3); }
        
        /* Footer */
        .footer { text-align: center; margin-top: 30px; padding-top: 20px; border-top: 1px solid #eee; }
        .footer button { 
            background: transparent; 
            padding: 0; 
            border: none; 
            box-shadow: none; 
            flex: none; 
            width: auto;
        }
        .footer a { 
            display: inline-block; 
            padding: 10px 25px; 
            background: #607d8b; 
            color: white; 
            text-decoration: none; 
            border-radius: 50px; 
            font-size: 13px; 
            font-weight: 600; 
            transition: all 0.3s; 
            box-shadow: 0 4px 6px rgba(56, 144, 188, 0.2);
        }
        .footer a:hover { 
            background: #6ebde2; 
            transform: translateY(-2px); 
            box-shadow: 0 6px 12px rgba(86, 176, 220, 0.3); 
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Data Detail Penjualan</h2>

        <!-- Form Tambah/Edit -->
        <div class="form-container">
            <div class="form-title"><?php echo isset($_GET['edit']) ? 'EDIT DATA DETAIL PENJUALAN' : 'TAMBAH DATA DETAIL PENJUALAN'; ?></div>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="DetailID">ID Detail</label>
                    <input type="text" id="DetailID" name="DetailID" 
                        value="<?php echo $edit_data ? $edit_data['DetailID'] : ''; ?>" 
                        <?php echo isset($_GET['edit']) ? 'readonly' : ''; ?> required>
                </div>
                <div class="form-group">
                    <label for="PenjualanID">ID Penjualan</label>
                    <select id="PenjualanID" name="PenjualanID" required>
                        <option value="">-- Pilih Penjualan --</option>
                        <?php
                        $penjualan_query = $mysqli->query("SELECT `PenjualanID`, `TanggalPenjualan` FROM `penjualan` ORDER BY `PenjualanID` ASC");
                        if ($penjualan_query) {
                            while ($penjualan_row = $penjualan_query->fetch_array()) {
                                $selected = ($edit_data && $edit_data['PenjualanID'] == $penjualan_row['PenjualanID']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($penjualan_row['PenjualanID']) . "' $selected>" . htmlspecialchars($penjualan_row['PenjualanID']) . " - " . htmlspecialchars($penjualan_row['TanggalPenjualan']) . "</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="ProdukID">ID Produk</label>
                    <select id="ProdukID" name="ProdukID" required>
                        <option value="">-- Pilih Produk --</option>
                        <?php
                        $produk_query = $mysqli->query("SELECT `ProdukID`, `NamaProduk`, `Harga` FROM `produk` ORDER BY `ProdukID` ASC");
                        if ($produk_query) {
                            while ($produk_row = $produk_query->fetch_array()) {
                                $selected = ($edit_data && $edit_data['ProdukID'] == $produk_row['ProdukID']) ? 'selected' : '';
                                echo "<option value='" . htmlspecialchars($produk_row['ProdukID']) . "' $selected>" . htmlspecialchars($produk_row['ProdukID']) . " - " . htmlspecialchars($produk_row['NamaProduk']) . " (Rp " . number_format($produk_row['Harga'], 0, ',', '.') . ")</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="JumlahProduk">Jumlah Produk</label>
                    <input type="number" id="JumlahProduk" name="JumlahProduk" 
                        value="<?php echo $edit_data ? $edit_data['JumlahProduk'] : ''; ?>" required>
                </div>
                <div class="button-group">
                    <button type="submit" name="submit" value="<?php echo isset($_GET['edit']) ? 'Update' : 'Tambah'; ?>" class="btn-submit">
                        <?php echo isset($_GET['edit']) ? 'Update' : 'Tambah'; ?>
                    </button>
                    <button type="reset" class="btn-reset">Reset</button>
                    <?php if(isset($_GET['edit'])): ?>
                        <a href="detailpenjualan.php" class="btn-reset" style="text-align: center; line-height: 36px;">Batal</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Tabel Data -->
        <div class="table-wrapper">
            <table class="table">
                <thead>
                    <tr>
                        <tb>
                        <th>ID Detail</th>
                        <th>ID Penjualan</th>
                        <th>ID Produk</th>
                        <th>Jumlah Produk</th>
                        <th>Subtotal</th>
                        <th>Aksi</th>
                        </tb>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($detail_data = $result->fetch_array()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($detail_data['DetailID']) . "</td>";
                        echo "<td>" . htmlspecialchars($detail_data['PenjualanID']) . "</td>";
                        echo "<td>" . htmlspecialchars($detail_data['ProdukID']) . "</td>";
                        echo "<td>" . htmlspecialchars($detail_data['JumlahProduk']) . "</td>";
                        echo "<td>Rp " . number_format($detail_data['Subtotal'], 0, ',', '.') . "</td>";
                        echo "<td>";
                        echo "<div class='action-buttons'>";
                        echo "<a href='detailpenjualan.php?edit=" . htmlspecialchars($detail_data['DetailID']) . "' class='btn-edit'>Edit</a>";
                        echo "<a href='detailpenjualan.php?hapus=" . htmlspecialchars($detail_data['DetailID']) . "' class='btn-delete' onclick='return confirm(\"Yakin ingin menghapus?\")'>Hapus</a>";
                        echo "</div>";
                        echo "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
        <div class="footer">
            <button><a href="../index.php">Kembali ke Menu Utama</a></button>
        </div>
    </div>
</body>
</html>
