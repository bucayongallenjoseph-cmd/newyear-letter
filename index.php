
<?php
$data = null;

if(isset($_POST['submit'])){
    $data = $_POST;

    
    $data['hobbies'] = isset($_POST['hobbies']) 
        ? implode(", ", $_POST['hobbies']) 
        : "None";
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Profile Generator</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

<style>
body{
background:#f2f2f2;
display:flex;
align-items:center;
justify-content:center;
height:100vh;
}
.card{
border-radius:10px;
}
</style>
</head>

<body>

<div class="container col-md-5">

<?php if(!$data): ?>

<div class="card p-4">
<h3 class="text-center">Create Profile</h3>

<form method="POST">

<input name="name" class="form-control mb-2" placeholder="Name" required>

<div class="row">
<div class="col">
<input type="number" name="age" class="form-control mb-2" placeholder="Age" required>
</div>

<div class="col">
<input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
</div>
</div>

<input name="course" class="form-control mb-2" placeholder="Course" required>

Gender:
<input type="radio" name="gender" value="Male" checked> Male
<input type="radio" name="gender" value="Female"> Female
<br><br>

Hobbies:
<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
<input type="checkbox" name="hobbies[]" value="Music"> Music
<br><br>

<textarea name="bio" class="form-control mb-2" placeholder="Bio"></textarea>

<button name="submit" class="btn btn-primary w-100">Generate</button>

</form>
</div>

<?php else: ?>

<div class="card p-4 text-center">

<h3><?php echo $data['name']; ?></h3>
<p><?php echo $data['course']; ?> | <?php echo $data['age']; ?> yrs</p>

<hr>

<p>Email: <?php echo $data['email']; ?></p>
<p>Gender: <?php echo $data['gender']; ?></p>
<p>Hobbies: <?php echo $data['hobbies']; ?></p>
<p><?php echo nl2br($data['bio']); ?></p>

<a href="" class="btn btn-secondary">Create Again</a>

</div>

<?php endif; ?>

</div>

</body>
</html>
