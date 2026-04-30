<h2 style="text-align:center;">🍹 Data Minuman Jus</h2>

<style>
body {
    font-family: 'Segoe UI', sans-serif;
    background: #f7fff9;
}

.container {
    width: 90%;
    margin: auto;
}

.btn {
    padding: 8px 14px;
    border: none;
    background: #4CAF50;
    color: white;
    border-radius: 8px;
    cursor: pointer;
    text-decoration: none;
}

.btn:hover {
    background: #43a047;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
}

th {
    background: #FFA726;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    text-align: center;
}

tr:nth-child(even) {
    background: #f2f2f2;
}

tr:hover {
    background: #e8f5e9;
    transition: 0.3s;
}

.search-box {
    margin-top: 20px;
    display: flex;
    justify-content: space-between;
}
</style>

<div class="container">

    <div class="search-box">
        <a href="index.php?action=tambah" class="btn">+ Tambah Jus</a>
        <input type="text" id="search" placeholder="Cari jus..." 
        style="padding:8px;border-radius:8px;border:1px solid #ccc;">
    </div>

    <table id="table">
        <tr>
            <th>No</th>
            <th>Nama Jus</th>
            <th>Rasa</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; while ($row = $data->fetch(PDO::FETCH_ASSOC)) : ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $row['nama_jus'] ?></td>
            <td><?= $row['rasa'] ?></td>
            <td>Rp <?= number_format($row['harga']) ?></td>
            <td><?= $row['stok'] ?></td>
            <td>
                <a class="btn" href="index.php?action=edit&id=<?= $row['id'] ?>">Edit</a>
                <a class="btn" style="background:#e53935;" 
                   onclick="return confirm('Yakin hapus?')" 
                   href="index.php?action=hapus&id=<?= $row['id'] ?>">Hapus</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</div>

<script>
document.getElementById("search").addEventListener("keyup", function() {
    let value = this.value.toLowerCase();
    let rows = document.querySelectorAll("#table tr");

    rows.forEach((row, index) => {
        if (index === 0) return;
        row.style.display = row.innerText.toLowerCase().includes(value) ? "" : "none";
    });
});
</script>