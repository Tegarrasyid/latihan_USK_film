<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Film</title>
</head>
<style>
    .container {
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
        justify-content: flex;
        background: #fff;
        padding: 15px;
        border-radius: 10px;
        box-shadow: 0 0 5px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    label {
        font-weight: bold;
    }
    
    input, select, textarea, button {
        width: 100%;
        margin-top: 5px;
        margin-bottom: 15px;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        box-sizing: border-box; 
    }

    textarea {
        height: 85px;
        resize: vertical;
    }

    .rating {
    display: flex;
    flex-direction: row-reverse;
    justify-content: center;
    }

    .rating input {
        display: none;
    }

    .rating label {
        font-size: 2rem;
        color: #ccc;
        cursor: pointer;
        transition: color 0.2s;
    }

    /* Saat dihover */
    .rating label:hover,
    .rating label:hover ~ label {
        color: gold;
    }

    /* Saat dipilih */
    .rating input:checked ~ label {
        color: gold;
    }
    button {
        background: #007bff;
        color: #fff;
        cursor: pointer;
        border-radius: 10px;
    }
    button:hover {
        background: #0056b3;
    }
</style>
<body>
    <?php require "navbar.php"; ?>
    <div class="container">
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
    </div>
</body>
</html>