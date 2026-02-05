<?php
$id=$_GET['id'];
$select= "SELECT * FROM tbemployee WHERE id='$id'";
$execute=$conn ->query($select);
$row=mysqli_fetch_assoc($execute);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- cdn font awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body class="p-4" >
    <a href="SQLtable.php">
        <i class="fa-solid fa-left-long fs-2"></i>
    </a>
     
    <div class="container w-50 mt-4 p-5 shadow rounded-2">
        <h2 class="text-center">Form</h2>

        <form action="SQLinsert.php" method="post">
             <div class="mb-2">
                <label class="form-label">Employee Name</label>
                <input name="name" type="text" class="form-control" placeholder="Employee name..." value="<?php echo $row['name']; ?>">
            </div>

            <div class="mb-2">
                <label class="form-label">Gender</label>
                <select name="gender" class="form-select">
                    <option value="" disabled selected>-- other --</option>
                    <option value="male" <?php if ($row['gender'] == 'male') echo 'selected'; ?>>Male</option>
                    <option value="female" <?php if ($row['gender'] == 'female') echo 'selected'; ?>>Female</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input name="email" type="email" value="<?php echo $row['email'] ?>" class="form-control" placeholder="Email...">
            </div>

             <div class="mb-2">
                <label class="form-label">Employee Position</label>
                <select name="position" class="form-select" name="position" id="position" required>
                    <option 
                    value="" disabled selected>-- Position --</option>
                    <option 
                    value="manager" <?php if ($row['position'] == 'manager') echo 'selected'; ?>>Manager</option>
                    <option 
                    value="assistant_manager" <?php if ($row['position'] == 'assistant_manager') echo 'selected'; ?>>Assistant Manager</option>
                    <option 
                    value="hr" <?php if ($row['position'] == 'hr') echo 'selected'; ?>>HR Officer</option>
                    <option 
                    value="accountant" <?php if ($row['position'] == 'accountant') echo 'selected'; ?>>Accountant</option>
                    <option 
                    value="developer" <?php if ($row['position'] == 'developer') echo 'selected'; ?>>Software Developer</option>
                    <option 
                    value="designer" <?php if ($row['position'] == 'designer') echo 'selected'; ?>>UI/UX Designer</option>
                    <option 
                    value="marketing" <?php if ($row['position'] == 'marketing') echo 'selected'; ?>>Marketing Officer</option>
                    <option 
                    value="sales" <?php if ($row['position'] == 'sales') echo 'selected'; ?>>Sales Executive</option>
                    <option 
                    value="support" <?php if ($row['position'] == 'support') echo 'selected'; ?>>Customer Support</option>
                    <option 
                    value="intern" <?php if ($row['position'] == 'intern') echo 'selected'; ?>>Intern</option>
                </select>
            </div>

            <div class="mb-2">
                <label class="form-label">Salary</label>
                <input type="number" class="form-control" name="salary" placeholder="salary...">
            </div>

            <button name="btnUpdate" class="btn btn-success d-flex mx-auto">Update</button>
        </form>
    </div>

</body>

</html>
