<h2 style="text-align:center;">Edit Jus ✨</h2>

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
    <input type="text" name="nama_jus" value="<?= $data['nama_jus'] ?>">

    Rasa:
    <input type="text" name="rasa" value="<?= $data['rasa'] ?>">

    Harga:
    <input type="number" name="harga" value="<?= $data['harga'] ?>">

    Stok:
    <input type="number" name="stok" value="<?= $data['stok'] ?>">

    <button type="submit">Update</button>
</form>
</div>