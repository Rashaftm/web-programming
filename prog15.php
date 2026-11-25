<html>
<head><title>Indian Cricket Players</title>
<style>
body {
    font-family: Arial;
    background: #F07857;
    text-align: center;
    padding: 30px;
}
.container {
    background: white;
    width: 400px;
    margin: auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 10px #aaa;
}
h2 { color: #154360; }
input, button {
    padding: 10px;
    margin: 8px;
    border-radius: 5px;
    border: 1px solid #aaa;
}
button {
    background: #2471a3;
    color: white;
    cursor: pointer;
}
button:hover { background: #154360; }
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
}
th, td {
    border: 1px solid #aaa;
    padding: 10px;
}
th {
    background: #2471a3;
    color: white;
}
tr:nth-child(even) { background: #eaf2f8; }
</style>
</head>
<body>
<div class="container">
<h2>Indian Cricket Players</h2>
<form method="post">
<input type="text" name="players"
placeholder="Enter player names" required>
<br>
<button type="submit">Add Player</button>
</form>
<?php
session_start();
if(!isset($_SESSION['players']))
    $_SESSION['players'] = array();
if(isset($_POST['players'])) {
    $name = trim($_POST['players']);
    if($name != "")
        $_SESSION['players'][] = $name;
}
if(!empty($_SESSION['players'])) {
    echo "<table>";
    echo "<tr><th>No.</th><th>Player Name</th></tr>";

    foreach($_SESSION['players'] as $i => $name) {
        echo "<tr><td>".($i+1)."</td><td>".
        htmlspecialchars($name)."</td></tr>";
    }
    echo "</table>";
}
?>
</div>
</body>
</html>
