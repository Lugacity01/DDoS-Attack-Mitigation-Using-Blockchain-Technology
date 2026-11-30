<?php
    include "header.php";
?>


    <div class="container pb-5">
        <div class="row justify-content-side">
            <div class="col-lg-6 col-md-8"> 
                <div class="text-center pt-5 pb-5">
                    <div class="crypt-form shadow-lg rounded p-5 mt-3">
                        <div class="crypt-form-top text-center">
                            <form method="POST">
                            <div>
                                <h2>Send Coin</h2>
                            </div> 
                            <div class="form-label form-label-group">
                                    <label class="form-label" for="title">Title</label>
                                   
                                <div class="form-control-wrap">
                                    <select name="coin" class="form-control">
                                       <option>Select</option>
                                       <?php
                                       $sql = $con->query("SELECT DISTINCT coin_id FROM transactions WHERE walletid = '$walletid'");
                                       if ($sql->num_rows > 0) {
                                          while ($row = $sql->fetch_assoc()) {
                                              $sign = $row['coin_id'];
                                              echo "<option value='$sign'>$sign</option>";
                                          }
                                       }
                                       ?>
                                   </select>
                                </div>
                            </div>
                            <div class="form-label form-label-group">
                                    <label class="form-label" for="qty">Quantity</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="qty" id="qty">
                                </div>
                            </div>
                            <div class="form-label form-label-group">
                                    <label class="form-label" for="dest">Destination</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="dest" id="dest">
                                </div>
                            </div>
                              
                           <br> <input class="btn btn-block btn-primary" name="add" type="submit" value="Send" /><br>
                                
                        </form>
                        <?php
                        if (isset($_POST['add'])) {
                           $coin = $_POST['coin'];
                           $qty = $_POST['qty'];
                           $dest = $_POST['dest'];
                           $rate = coin($coin);
                           $amt = $qty * $rate;
                           $buy = "buy";
                           $sell = "sell";
                           $send = "send";
                           $receive = "receive";
                           $bought = boughtsold($coin, $walletid, $buy);
                           $sold = boughtsold($coin, $walletid, $sell);
                           $send = sendreceive($coin, $walletid, $send);
                           $receive = sendreceive($coin, $walletid, $receive);
                           // $quantity = $bought - $sold;
                           $quantity = ($bought + $receive) - ($sold + $send);
                           // ebf67abe9aae9e207ddca873d9ff8eaf015c9e3e3dc90bf1f1fdf806d361
                           $today = date("Y-m-d H:i:s");
                           if ($qty > $quantity) {
                              echo "<script>alert('Insufficient Balance!')</script>";
                           }
                           else {

                              $sql = $con->query("INSERT INTO transactions (coin_id, walletid, amt, qty, datee, stat, wallet_id) VALUES ('$coin', '$walletid', '$amt', '$qty', '$today', 'send', '$dest')");
                              if ($sql) {
                                 $query = $con->query("INSERT INTO transactions (coin_id, walletid, amt, qty, datee, stat, wallet_id) VALUES ('$coin', '$dest', '$amt', '$qty', '$today', 'receive', '$walletid')");
                                 if ($query) {
                                    // code...
                                    echo("<script>alert('Success!')</script>");
                                 }
                              }
                              else {
                                 echo("<script>alert('Failed!')</script>");
                              }
                           }
                        }


                        function coin($rate) {
                            include '../dbcon.php';
                            $price = 0;
                            $sql = $con->query("SELECT * FROM coins WHERE symb = '$rate'");
                            if ($sql->num_rows > 0) {
                                $row = $sql->fetch_assoc();
                                $price = $row['price'];
                                $ptg = $row['ptg'];
                                $rate = $row['ratee'];
                                $pctg = $ptg * $price;
                                if ($rate == "+") {
                                    // code...
                                    $price = $price + $pctg;
                                }
                                else {
                                    $price = $price - $pctg;
                                }
                                return $price;
                            }
                        }


                        function boughtsold($rate, $walletid, $sell) {
                            include '../dbcon.php';
                            $qty = 0;
                            $sql = $con->query("SELECT * FROM transactions WHERE coin_id = '$rate' AND walletid = '$walletid' AND stat = '$sell'");
                            if ($sql->num_rows > 0) {
                                while ($row = $sql->fetch_assoc()) {
                                    $quantity = $row['qty'];
                                    $qty += $quantity;
                                }
                                return $qty;
                            }
                        }

                        function sendreceive($rate, $walletid, $receive) {
                            include '../dbcon.php';
                            $qty = 0;
                            $sql = $con->query("SELECT * FROM transactions WHERE coin_id = '$rate' AND walletid = '$walletid' AND stat = '$receive'");
                            if ($sql->num_rows > 0) {
                                while ($row = $sql->fetch_assoc()) {
                                    $quantity = $row['qty'];
                                    $qty += $quantity;
                                }
                                return $qty;
                            }
                        }
                        ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
   
    <?php
    include "footer.php";
?>    