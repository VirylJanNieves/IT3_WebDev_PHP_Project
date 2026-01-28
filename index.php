<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Junior Software Engineer</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <div class="container">

    <h1>Junior Software Engineer</h1>

    <p class="name">Name: <span>Viryl Jan Nieves</span></p>

    <p class="quote">"Ready to learn PHP and MySQL this semester!"</p>

    <h3>Current Tech Stack:</h3>
    <ul>
      <li>HTML5 & CSS3</li>
      <li>JavaScript (Basics)</li>
      <li>XAMPP Environment</li>
    </ul>

<button class="btn">Initiate System</button>


    <div class="server-box">
      <div class="line"></div>
      <div class="server-info">
        <h3>Server Information</h3>
        <p><b>Server Date:</b> Wednesday, January 28, 2026</p>
        <p><b>Server Time:</b> 10:31 AM</p>
        <p><b>PHP Version:</b> 8.2.12</p>
      </div>
    </div>

  </div>
  <script>
        const btn = document.getElementById("initBtn");
        btn.addEventlistener("click", function() {
            alert("Welcome to the Team!");
        });
 </script>


</body>
</html>
<style>
body {
  font-family: Arial, sans-serif;
  background: #f4f7f6;
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.container {
  background: white;
  width: 420px;
  padding: 30px;
  border-radius: 10px;
  text-align: center;
  box-shadow: 0px 5px 15px rgba(0,0,0,0.15);
}

h1 {
  color: #2f7d5c;
  margin-bottom: 15px;
}

.name {
  font-weight: bold;
  margin-bottom: 10px;
}

.name span {
  font-weight: normal;
  color: gray;
}

.quote {
  font-style: italic;
  color: #444;
  margin-bottom: 20px;
}

ul {
  list-style: none;
  padding: 0;
  margin-bottom: 20px;
}

ul li {
  margin: 8px 0;
}

.btn {
  background: #1e90ff;
  color: white;
  border: none;
  padding: 10px 25px;
  border-radius: 6px;
  cursor: pointer;
  font-size: 16px;
}

.btn:hover {
  background: #1873cc;
}

.server-box {
  margin-top: 25px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 15px;
  background: #f1f1f1;
  padding: 20px;
  border-radius: 8px;
}

.line {
  width: 6px;
  height: 110px;
  background: #2f7d5c;
  border-radius: 5px;
}

.server-info {
  text-align: left;
}

.server-info h3 {
  margin-top: 0;
  margin-bottom: 10px;
}
</style>