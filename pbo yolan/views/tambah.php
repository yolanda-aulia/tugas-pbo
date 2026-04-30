<h2 style="text-align:center;">Tambah Jus 🍊</h2>

<style>
body {
    font-family: 'Segoe UI';
    background: #f7fff9;
}

.form-box {
    width: 400px;
    margin: auto;
    background: white;
    padding: 20px;
    border-radius: 12px;
}

input {
    width: 100%;
    padding: 8px;
    margin: 8px 0;
    border-radius: 8px;
    border: 1px solid #ccc;
}

button {
    width: 100%;
    padding: 10px;
    background: #4CAF50;
    color: white;
    border: none;
    border-radius: 8px;
}
</style>

<div class="form-box">
<form method="POST">
    Nama Jus:
    <input type="text" name="nama_jus" required>

    Rasa:
    <input type="text" name="rasa" required>

    Harga:
    <input type="number" name="harga" required>

    Stok:
    <input type="number" name="stok" required>

    <button type="submit">Simpan</button>
</form>
</div>