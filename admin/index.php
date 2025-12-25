<?php 
    require('includes/db_config.php');
    require('includes/essentials.php');
    session_start();
    if ((isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] == true)){
       redirect('dashboard.php');
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>
    <?php require('includes/links.php'); ?>
</head>
<style>
    div.login-form {
        position: absolute;
        top: 50%; 
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
    }
</style>

<body class="bg-light">
    <div class="login-form text-center rounded bg-white shadow overflow-hidden">
        <form method="POST">
            <h4 class="bg-dark text-white py-3">ADMIN LOGIN PANEL</h4>
            <div class="p-4">
                <div class="mb-3">
                    <input type="text" name="admin_name" class="form-control shadow-none text-center" placeholder="Admin name" require>
                </div>
                <div class="mb-4"> 
                    <input type="password" name="admin_jpass" class="form-control shadow-none text-center" placeholder="Password" require>
                </div>
                <button type="submit" name="login" class="btn text-white btn-green shadow-none mt-2">Login</button>
            </div>
        </form>
    </div>

    <?php
        if(isset($_POST['login'])){
            $frm_data = filteration($_POST);
            
            $query = "SELECT * FROM `admin_cred` WHERE `admin_name`=? AND `admin_pass`=? ";
            $values = [$frm_data['admin_name'],$frm_data['admin_pass']];

            $res = select($query,$values,"ss");
            if($res->num_rows==1){
                $row = mysqli_fetch_assoc($res);
                $_SESSION['adminLogin'] = true;
                $_SESSION['adminId'] = $row['admin_id'];
                redirect('dashboard.php');

            }else{
                alert('error','Login Failed - Invalide Credentials!');
                
            }
        }
    ?>

</body>
<?php require('includes/scripts.php'); ?>

</html>
