<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar Login</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    .navbar {
      background-color: rgba(199, 199, 199, 1);
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px 20px;
      position: sticky;
      top: 0;
      z-index: 1000;
    }


    .navbar ul {
      list-style: none;
      display: flex;
      gap: 20px;
    }

    .navbar ul li a {
      text-decoration: none;
      color: rgb(0, 0, 0);
      font-weight: 500;
      transition: 0.3s;
    }

    .navbar ul li a:hover {
      color: #ffcc00;
    }

    .menu-toggle {
      display: none;
      flex-direction: column;
      cursor: pointer;
      gap: 5px;
    }

    .menu-toggle span {
      width: 25px;
      height: 3px;
      background: rgb(0, 0, 0);
      border-radius: 5px;
    }

    @media (max-width: 768px) {
      .navbar ul {
        position: absolute;
        top: 60px;
        right: 0;
        background: rgba(255, 255, 255, 1);
        flex-direction: column;
        width: 200px;
        display: none;
        padding: 10px;
      }

      .navbar ul.active {
        display: flex;
      }

      .menu-toggle {
        display: flex;
      }
    }
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="menu-toggle" onclick="toggleMenu()">
      <span></span>
      <span></span>
      <span></span>
    </div>

    <ul id="nav-links">
      <li><a href="index.php">Home</a></li>
      <li><a href="tambah.php">Tambah Film</a></li>
    </ul>
  </nav>

  <script>
    function toggleMenu() {
      document.getElementById("nav-links").classList.toggle("active");
    }
  </script>
</body>
</html>
