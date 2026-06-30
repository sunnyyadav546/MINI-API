<?php
$result = "";

if(isset($_GET['name'])){
    $name = htmlspecialchars($_GET['name']);

    try{
        $json = file_get_contents("http://localhost/mini-api/api/greet.php?name=".$name);
        $data = json_decode($json, true);
        $result = $data['message'];
    }catch(Exception $e){
        $result = "Error!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mini API</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- sunnyraj870931@gmail.com-->

<h2>Mini API Project</h2>

<form method="GET">
    <input type="text" name="name" placeholder="Enter Name">
    <button type="submit">Submit</button>
</form>

<p><?php echo $result; ?></p>

</body>
</html>