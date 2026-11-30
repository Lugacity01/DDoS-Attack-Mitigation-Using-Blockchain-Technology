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
                            <div>
                                <h2>Admin Log In</h2>
                              </div>  
                            <form method="POST"  action="dashboard/admin.php">
                               
                            <div class="form-group">
                                <div class="form-label-group">
                               
                                    <label class="form-label" for="login1-email">Username</label>
                                    
                                </div>
                                <input type="text" class="form-control" name="unam" id="login1-email" value="admin">
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="login1-password">Password</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="password" class="form-control" name="pass" value="admin">
                                </div>
                            </div>
                              
                           <br> <input class="button" name="btnLogin" type="submit" value="Sign In" /><br>
                              <?php
                               if (isset($_POST["btnLogin"])){
                                    $unam = strtolower($_POST['unam']);
                                    $password = strtolower($_POST['pass']);
                                    $_SESSION['admin'] = $unam;                             
                                }
                              ?>  
                        </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    <?php
    include "footer.php";
?>    