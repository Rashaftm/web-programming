<html>
<head><title>Student Names</title>
<style>
body {
    font-family: Arial;
    background: grey;
    text-align: center;
    padding: 30px;
}
.container {
    background: white;
    width: 350px;
    margin: auto;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 2px 8px #aaa;
}
h2 { color: purple; }
input, button {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    box-sizing: border-box;
    border-radius: 5px;
}
input { border: 1px solid #ccc; }
button {
    background: purple;
    color: white;
    border: none;
    cursor: pointer;
}
button:hover { background: #5e1685; }
pre {
    background: #f3eafa;
    padding: 10px;
    border-radius: 5px;
    text-align: left;
}
</style>
</head>
<body>
<div class="container">
<h2>Student Name Sorting</h2>
<form method="post">
    <input type="text" name="names"
    placeholder="Enter names separated by commas" required>
    <button type="submit">Display & Sort</button>
</form>
<?php
if(isset($_POST['names'])) {
    $students = array_map('trim', explode(',', $_POST['names']));
    $students = array_filter($students, function($name) {
        return $name !== '';
    });
    echo "<b>Original Array:</b>";
    echo "<pre>";
    print_r($students);
    echo "</pre>";
    asort($students);
    echo "<b>Ascending Order:</b>";
    echo "<pre>";
    print_r($students);
    echo "</pre>";
    arsort($students);
    echo "<b>Descending Order:</b>";
    echo "<pre>";
    print_r($students);
    echo "</pre>";
}
?>
</div>
</body>
</html>
