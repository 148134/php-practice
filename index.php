<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile Form</title>

<style>
 div{
            /* text-align: center; */
            margin: auto;
            width: 450px;
            margin-top: 50px;
            border-radius: 10px;
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.5);
            padding-bottom: 40px;
            padding-top: 40px;
            padding-left: 50px;
            background-image: linear-gradient(to right, plum 20%, lightblue);
        }

        
</style>

</head>
<body>

<div>
<form action="profile.php" method="post" enctype="multipart/form-data">

<label>Fullname:</label>
<input type="text" name="name"  placeholder="Fullname"><br><br>

<label>Age:</label>
<input type="number" name="age" placeholder="Age"><br><br>

<label>Course:</label>
<input type="text" name="course" placeholder="Course"><br><br>

<label>Email:</label>
<input type="email" name="email" placeholder="Email"><br><br>

<label>Gender:</label>
<input type="radio" name="gender" value="Male"> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

<label>Hobbies:</label><br>
<input type="checkbox" name="hobbies[]" value="Eating"> Eating <br>
<input type="checkbox" name="hobbies[]" value="Cooking"> Cooking <br>
<input type="checkbox" name="hobbies[]" value="Dancing"> Dancing <br>
<input type="checkbox" name="hobbies[]" value="Singing"> Singing <br>
<input type="checkbox" name="hobbies[]" value="Thinking"> Thinking <br><br>

<label>Short Biography</label><br>
<textarea name="biography" placeholder="Biography"></textarea><br><br>

<label>Upload profile image</label>
<input type="file" name="profile"><br><br>
<?php

if(isset($_POST['submit'])){

$name = $_POST['name'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$biography = $_POST['biography'];

if(empty($name) || empty($age) || empty($course) || empty($email) || empty($gender) || empty($biography)){
    echo "Please fill all inputs.";
}
else{
    echo "Form submitted successfully!";
}

}
?>
<input type="submit" name="submit">

</form>
</div>

</body>
</html>