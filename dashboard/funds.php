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
                                <h2>Fund Wallet</h2>
                                
                               
                            <div class="form-group">
                                <div class="form-label-group">
                               
                                    <label class="form-label" for="bank">Bank</label>
                                    
                                </div>
                                <select class="form-control" required name="bank" id="bank">
                                    <option selected disabled>Select</option>
                                    <option value="Access Bank">Access Bank</option>
                                    <option value="FCMB">FCMB</option>
                                    <option value="First Bank">First Bank</option>
                                    <option value="Eco Bank">Eco Bank</option>
                                    <option value="GTB">Guarantee Trust Bank (GTB)</option>
                                    <option value="UBN">Union Bank of Nigeria (UBN)</option>
                                    <option value="UBA">United Bank of Africa (UBA)</option>
                                    <option value="Zenith">Zenith Bank</option>
                                </select>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="amt">Amount</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="amt" id="amt">
                                </div>
                            </div>
                            <div class="form-group">
                            </div>
                              
                           <br> <input class="btn btn-block btn-primary" name="fund" type="submit" value="Fund" /><br>
                                
                            </div>
                        </form>
                        <?php
                        if (isset($_POST['fund'])) {
                            $bank = $_POST['bank'];
                            $amt = strip_tags(htmlspecialchars($_POST['amt']);
                            $today = date("Y-m-d H:i:s");
                            $sql = $con->query("INSERT INTO funds (walletid, bank, amt, datee) VALUES ('$walletid', '$bank', '$amt', '$today')");
                            if ($sql) {
                                echo("<script>alert('Success!')</script>");
                            }
                            else {
                                echo("<script>alert('Failed!')</script>");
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