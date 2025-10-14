<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Film</title>
</head>
<style>
    .container {
        font-family: Arial, sans-serif;
        margin: 20px;
        background: #f4f4f4;
    }
    h2{
        gap: 20px;
    }
    .film-container {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
        margin-top: 20px;
    }
    .film-card {
        background: #fff;
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
    }
    .film-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 6px 14px rgba(0,0,0,0.15);
    }
    .film-card img {
        width: 100%;
        height: 350px;
        object-fit: cover;
    }
    .film-info {
        padding: 15px;
        flex-grow: 1;
    }
    .film-info strong {
        font-size: 18px;
        display: block;
        margin-bottom: 8px;
        color: #333;
    }
    .film-info p {
        margin: 4px 0;
        font-size: 14px;
        color: #555;
    }
    
    button {
        background: #007bff;
        color: #fff;
        cursor: pointer;
        padding: 10px;
        width: 300px;
        border: none;
        border-radius: 10px;
    }
    button:hover {
        background: #0056b3;
    }
</style>
<body>
    <?php require "navbar.php"; ?>
    <div class="container">
        <a href="tambah.php"><button>Tambah Film</button></a>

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
    </div>
</body>
</html>