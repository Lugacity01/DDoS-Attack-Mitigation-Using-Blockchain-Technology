<?php
    include "header.php";
?>    
    <!-- end header -->


            <div class="row">
                <div class="col-md-12">
                    <div class="titlepage text_align_center">
                        <h2>Registration<h2>
                    </div>
                </div>
                <div class=" col-md-10 offset-md-1">
                    
                        <div class="row">
                            
                   
                
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="./style.css">

</head>
<body>
<!-- partial:index.partial.html -->
<div class="form_wrapper">
  <div class="form_container">
    <div class="title_container">
      
    </div>
    
       

           <form method="POST">
          <div class="input_field"> <span><i aria-hidden="true" class="fa fa-user"></i></span>
              <input type="text" name="fnam" placeholder="First Name" />
            </div>
            
            <br/>
              <div class="input_field"> <span><i aria-hidden="true" class="fa fa-user"></i></span>
                <input type="text" name="onam" placeholder="Middle Name" />
              </div>
         <br/>
              <div class="input_field"> <span><i aria-hidden="true" class="fa fa-user"></i></span>
                <input type="text" name="snam" placeholder="Last Name" required />
              </div>
              <br/>
            
          
            	<div class="input_field">
                    <span><i aria-hidden="true" class="fa fa-user"></i></span>
             <select name="gender" style="width:180px;">
                  <option selected disabled>Select  Gender</option>
                  <option value="Female">Female</option>
                  <option value="Male">Male</option>
                </select>
              </div>


              <br/>
              <div class="input_field select_option">
                <span><i aria-hidden="true" class="fa fa-globe"></i></span>
                <select name="country" style="width:180px;">
                  <option selected disabled>Select a country</option>
                  <option value="Nigeria">Nigeria</option>
                  <option value="South Africa">South Africa</option>
                  <option value="Ghana">Ghana</option>
                </select>
                <div class="select_arrow"></div>
              </div>
              <br/>
                <div class="input_field"> <span><i aria-hidden="true" class= "fa fa-envelope"></i></span>
            <input type="email" name="email" placeholder="Email" required />
          </div>
          <br/>
          <div class="input_field"> <span><i aria-hidden="true" class="fa fa-lock"></i></span>
            <input type="password" name="password" placeholder="Password" required />
          </div>
          <br/>
          <div class="input_field"> <span><i aria-hidden="true" class="fa fa-lock"></i></span>
            <input type="password" name="cpassword" placeholder="Re-type Password" required />
          </div>
          <br/>
            <br/>
          <input type="submit"  name="btnregister" value="Register" />
        </form>
     
      </div>
    </div>
  </div>
</div>
  <?php
       if (isset($_POST["btnregister"]))
       {
         
           include "dbcon.php";
          
           $fnam = strip_tags(htmlspecialchars($_POST["fnam"]));
           $onam= strip_tags(htmlspecialchars($_POST["onam"]));
            $snam= strip_tags(htmlspecialchars($_POST["snam"]));
           
            $gender= strip_tags(htmlspecialchars($_POST["gender"]));
            $country= strip_tags(htmlspecialchars($_POST["country"]));
            $email=  strip_tags(htmlspecialchars($_POST["email"]));
            $password= $_POST["password"];
            $cpassword= $_POST["cpassword"];
            
    if ($password != $cpassword){
            echo "<script>alert('Password mismatch'); window.location.href = 'registration.php'</script>";
            
        
    }
    $walletid =  bin2hex(random_bytes(30));
    $check_wid = apiToken($walletid);
    $checkmail = checkmail($email);
    if ($check_wid == "YES") {
        $walletid = bin2hex(random_bytes(30));
        $check_wid = apiToken($walletid);
       
                            }
                            
    if ($checkmail == "YES") {
           echo "<script>alert('Email Already Exist'); window.location.href = 'registration.php'</script>";
    }
    
 
    $sql = "INSERT INTO user(walletid,fnam,onam,snam,gender,country,email,password) VALUES ('$walletid','$fnam','$onam','$snam','$gender','$country','$email','$password')";
    
    $check = mysqli_query($con, $sql);
    if ($check){
         $_SESSION['walletid'] = $walletid;
         $_SESSION['fnam']=$fnam;
        
          echo "<script>alert('Success!'); location.href='phase.php?hubjs=$walletid';</script>";
    
    //      $message = 'Success!: Check your Email to Proceed'; 
        //  $color = "color:green";
        //  exit();
    }
    else{
    
             echo "<script>alert('Failed!: Unknown Error Try Again'); location.href='registration.php';</script>";
    }
       }
       
       
       function checkmail($email) {
    $mailstatus="NO";
    include 'dbcon.php';
    $sql1= $con->query("SELECT * FROM  user WHERE email = '$email';");
    while($row1 = $sql1->fetch_assoc()) {
        $cemail=$row1['email'];
        if ($email == $cemail){
            $mailstatus ="YES";
    }
    }
    return $mailstatus;
}

    function apiToken($email) {
       // $email = encryptString($email, "021993");
    $mailstatus="NO";
    include 'dbcon.php';
    $sql1 = $con->query("SELECT * FROM  user WHERE walletid = '$email';");
    while($row1 = $sql1->fetch_assoc()) {
        $cemail=$row1['walletid'];
        if ($email == $cemail){
            $mailstatus ="YES";
    }
    }
    return $mailstatus;
}

       
     
    include "footer.php";
?>   