<?php
session_start();
$walletid = $_SESSION['walletid'];
$fnam = $_SESSION['fnam'];
include '../dbcon.php';
if ($fnam == ""){
    header("Location: ../login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- favicon -->
    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon/favicon-16.png">
    <link rel="icon" type="image/png" sizes="16x 17" href="images/favicon/favicon1.png">
    <link rel="manifest" href="images/favicon/site.webmanifest">

     <!-- basic -->
     <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <!-- favicon -->
     <link rel="apple-touch-icon" sizes="180x180" href="images/favicon/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="images/favicon/favicon-16.png">
    <link rel="icon" type="image/png" sizes="16x 17" href="images/favicon/favicon1.png">
    <link rel="manifest" href="images/favicon/site.webmanifest">
    <link rel="mask-icon" href="images/favicon/safari-pinned-tab.svg" color="#5bbad5">
    <meta name="msapplication-TileColor" content="#da532c">
    <meta name="theme-color" content="#000000">
    <!-- mobile metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="viewport" content="initial-scale=1, maximum-scale=1">
    <!-- site metas -->
    <title>Softcrypto</title>
    <meta name="keywords" content="">
    <meta name="description" content="">
    <meta name="author" content="">
    <!-- bootstrap css -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- style css -->
    <link rel="stylesheet" href="css/style.css">
    <!-- responsive-->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- awesome fontfamily -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
      <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->
    <style type="text/css">
        .na {
            justify-content: space-between;
        }
    </style>

    
</head>
<!-- body -->

<body class="main-layout">

    <div id="mySidepanel" class="sidepanel">
        <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">×</a>
        <a href="index.php">Home</a>
         <a href="funds.php">Fund Wallet</a>
         <a href="Wallets.php">My Wallets</a>
         <a href="Sendcoin.php">Sendcoin</a>
         <a href="Trade.php">Trade</a>
         <a href="history.php">Transaction History</a>
         <a href="logout.php">Logout</a>
    </div>
    <!-- header -->
    <header>
        <!-- header inner -->
        <div class="head-top">
            <div class="container-fluid">
                <div class="row d_flex na">
                    <div class="col-sm-3">
                        <div class="logo">
                            <a href="index.php">Softcrypto</a>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <ul class="d_flex text_align_right">
                            <?php
                            $fn = 0;
                            $fund = 0;
                            $funds = $con->query("SELECT * FROM funds WHERE walletid = '$walletid'");
                            if ($funds->num_rows > 0) {
                                while ($row = $funds->fetch_assoc()) {
                                    $wallet = $row['walletid'];
                                    $amt = $row['amt'];
                                    $buy = "buy";
                                    $sell = "sell";
                                    $bought = transactions($wallet, $buy);
                                    $sold = transactions($wallet, $sell);
                                    $fn += $amt;
                                }
                                $total = $bought - $sold;
                                $fund = ($fn - $total);
                            }

                            function transactions($wallet, $buy) {
                                include '../dbcon.php';
                                $amount = 0;
                                $tr = $con->query("SELECT * FROM transactions WHERE walletid = '$wallet' AND stat = '$buy'");
                                if ($tr->num_rows > 0) {
                                    while ($row = $tr->fetch_assoc()) {
                                        $amt = $row['amt'];
                                        $amount += $amt;
                                    }
                                    return $amount;
                                }
                            }
                            ?>
                            <li class="d_none" style="color: white; text-size-adjust:bold;">Welcome, <?php echo($fnam);  ?> &nbsp;&nbsp;<a href="Javascript:void(0)"><i class="fa fa-user" aria-hidden="true"></i></a></li>
                            <li class="d_none" style="color: white; text-size-adjust:bold;"><a href="Javascript:void(0)" class="text-white">Fund: <strike>N</strike> <?php echo($fund); ?></a> &nbsp;&nbsp;</li>

                           
                            <li>
                                <button class="openbtn" onclick="openNav()"><img src="images/menu_btn.png"></button>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </header>