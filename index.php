<!-- mdrizwan45648@gmail.com -->

<?php
$result = "";

try {

    if(isset($_GET['name'])){

        $name = urlencode($_GET['name']);

        $json = file_get_contents("http://localhost/mini-api/api/greet.php?name=$name");

        if($json === false){
            throw new Exception("API Error");
        }

        $data = json_decode($json, true);

        if(!$data){
            throw new Exception("Invalid JSON");
        }

        $result = htmlspecialchars($data['message']);

    }

} catch(Exception $e){

    $result = "Something went wrong!";

}
?>

<!DOCTYPE html>
<html>
<head>

<title>Mini API</title>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container">

<h1>Mini API Project</h1>

<form method="GET">

<input
type="text"
name="name"
placeholder="Enter your name"
required>

<button type="submit">
Get Greeting
</button>

</form>

<?php
if($result!=""){
echo "<h2>$result</h2>";
}
?>

</div>

</body>
</html>