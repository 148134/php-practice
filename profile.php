

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        div{
            text-align: center;
            margin: auto;
            width: 400px;
            margin-top: 50px;
            border-radius: 10px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
            padding-bottom: 40px;
            padding-top: 40px;
            background-image: linear-gradient(to right, plum 20%, lightblue);
        }
    </style>
</head>
<body>
    <div>
    <?php

$name = $_POST['name'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$biography = $_POST['biography'];



echo "<h2>Profile Information</h2>";

echo "<b>Name:</b>  " . $name . "<br>";
echo "<b>Age:</b>  " . $age . "<br>";
echo "<b>Course:</b>  " . $course . "<br>";
echo "<b>Email:</b>  " . $email . "<br>";
echo "<b>Gender:</b>  " . $gender . "<br>";

echo "<br><b>Hobbies:</b><br>";

if(isset($_POST['hobbies'])){
    foreach($_POST['hobbies'] as $hobby){
        echo $hobby . "<br>";
    }
}

echo "<br><b>Biography:</b><br>";
echo $biography . "<br>";

echo "<br><b>Uploaded File:</b><br>";

$filename = $_FILES['profile']['name'];
print_r($filename) 

?><br><br><a href="index.php"><button>back</button></a>
    </div>
    

</body>
</html>