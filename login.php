<?php
    session_start();
    include "header1.php";
?>


    <div class="container pb-5">
        <div class="row justify-content-side">
            <div class="col-lg-6 col-md-8"> 
                <div class="text-center pt-5 pb-5">
                    <h1 class="p-5">Welcome to Softcrypto</h1>
                    <div class="crypt-form shadow-lg rounded p-5 mt-3">
                        <div class="crypt-form-top text-center">
                            <form method="POST">
                            <div>
                                <h2>Log In</h2>
                                
                               
                            <div class="form-group">
                                <div class="form-label-group">
                               
                                    <label class="form-label" for="login1-email">Email</label>
                                    
                                </div>
                                <input type="text" class="form-control" name="email" id="login1-email">
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="login1-password">Password</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="password" class="form-control" name="password">
                                </div>
                            </div>
                            <div class="form-group">
                            </div>
                              
                           <br> <input class="button" name="btnLogin" type="submit" value="Sign In" /><br>
                                
                            </div>
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    <?php
 include "dbcon.php";

 if (isset($_POST["btnLogin"])){
    $email=strip_tags(htmlspecialchars($_POST['email']));
    $password = strip_tags(htmlspecialchars($_POST['password']));
    if ($email == "admin" && $password == "admin") {
        echo"<script>location.href='dashboard/admin.php';</script>";
        $_SESSION['walletid'] = "admin";
        $_SESSION['fnam'] = "admin";
    }
    else {
        $sql= "SELECT * FROM user WHERE email = '$email' AND password = '$password'";

        $do = mysqli_query($con,$sql);
        if ($do){
           
            while($row = mysqli_fetch_array($do,MYSQLI_ASSOC)) {
             
                $_SESSION['walletid'] = $row['walletid'];
                $_SESSION['fnam'] =$row['fnam'] . " " . $row['snam'];
               if ($row['stat'] == 0) {
                   echo "<script>alert('Dear Customer, your account has been restricted!');</script>";
               }
               else {
                    echo "<script>location.href='dashboard/';</script>";
               }
        
            }
            echo "<script>alert('Invalid Login Details');location.href='login.php';</script>";
        
        }
    }
 
}

    include "footer.php";
?>    