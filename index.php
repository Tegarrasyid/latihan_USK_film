<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Film</title>
</head>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: #f4f4f4;
    }
    h2 {
        color: #333;
    }
    .form-grid{
        display: grid;
        gap: 10px;
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
    }
    input, select, button {
        width: 1130px;
        margin-top: 5px;
        margin-bottom: 15px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    textarea{
        width: 1130px;
        height: 85px;
        margin-top: 5px;
        margin-bottom: 15px;
        padding: 8px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }
    button {
        background: #007bff;
        color: #fff;
        cursor: pointer;
    }
    button:hover {
        background: #0056b3;
    }
</style>
<body>
    <h2>Tambah Film</h2>
    <form method="post" enctype="multipart/form-data" class="form-grid">
        <label for="">Nama Film :</label>
        <input type="text" name="nama_film">

        <label for="">Genre : </label>
        <select name="status_film" required>
            <option value="horor">Horor</option>
            <option value="komedi">Komedi</option>
        </select>

        <label for="">Tahun Produksi</label>
        <input type="date" name="tahun_produksi" id="">

        <label for="">Sinopsis : </label>
        <textarea name="sinopsis"  rows="4" id=""></textarea>

        <label for="">Durasi : </label>
        <input type="number" name="durasi" id="">

        <label for="">Aktor : </label>
        <input type="text" name="aktor" placeholder="Aktor1">
        <input type="text" name="aktor" placeholder="Aktor2">
        <input type="text" name="aktor" placeholder="Aktor3">

        <label for="">Poster</label>
        <input type="file" name="poster" accept="image/*" required>

        <label for="">Rating : </label>
        <div class="rating">
            <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
            <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
            <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
            <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
            <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
        </div>

        <button type="submit" name="simpan">Simpan</button>
    </form>

    <h2>List Film</h2>
    <div class="film-container">
        <div class="film-card">
            <img src="../film1/aset/w.jpeg" alt="Poster">
            <div class="film-info">
                <strong></strong>
                <p><b>Genre:</b> Komedi</p>
                <p><b>Tahun Terbit:</b> </p>
                <p><b>Sinopsis:</b> </p>
                <p><b>Durasi:</b> 103 menit</p>

            </div>
        </div>
    </div>
</body>
</html>