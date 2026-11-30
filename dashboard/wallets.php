 <?php
    include "header.php";
?>   

                            <div role="tabpanel" class="tab-pane show" style="margin-bottom: 50vh;" id="usd">
                                <p style="margin: 2em;"><b>Wallet ID:</b> <?php echo($walletid); ?></p><b>
                                <table class="table table-striped text-white">
                                    <thead>
                                        <tr>
                                            <th scope="col">Coin</th>
                                            <th scope="col">Price (<strike>N</strike>)</th>
                                            <th scope="col">Rate</th>
                                            <th scope="col">Change</th>
                                        </tr>
                                    </thead>
                                    <tbody class="crypt-table-hover">
                                        <?php
                                        $price = 0;
                                        $funds = $con->query("SELECT DISTINCT coin_id FROM transactions WHERE walletid = '$walletid' ORDER BY coin_id DESC");
                                        if ($funds->num_rows > 0) {
                                            while ($row = $funds->fetch_assoc()) {
                                                $coin = $row['coin_id'];
                                                $buy = "buy";
                                                $sell = "sell";
                                                $rate = coin($coin);
                                                $rates = coinrate($coin);
                                                $pctg = coinptg($coin);
                                                $bought = transaction($wallet, $buy, $coin);
                                                $sold = transaction($wallet, $sell, $coin);
                                                $price = $bought - $sold;
                                                $rate = round(($price / $rate), 5);
                                                ?>
                                                <tr>
                                                    <td class="align-middle"> <?php echo($coin); ?></td>
                                                    <td class="crypt-up align-middle"><span class="pr-2" data-toggle="tooltip" data-placement="right"><?php echo($price); ?></span></td>
                                                    <td class="crypt-up align-middle"><span class="pr-2" data-toggle="tooltip" data-placement="right"><?php echo($rate); ?></span></td>
                                                    <td> <b class="crypt-up"><?php echo($rates . $pctg); ?>%</b>  </td>
                                                </tr>
                                                <?php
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
                                                $pctg = $ptg * $price;
                                                return $pctg;
                                            }
                                        }

                                        function transaction($wallet, $buy, $coin) {
                                            include '../dbcon.php';
                                            $amount = 0;
                                            $tr = $con->query("SELECT * FROM transactions WHERE walletid = '$wallet' AND stat = '$buy' AND coin_id = '$coin'");
                                            if ($tr->num_rows > 0) {
                                                $row = $tr->fetch_assoc();
                                                $amt = $row['amt'];
                                                $amount += $amt;
                                                return $amount;
                                            }
                                        }

                                        function coinrate($rates) {
                                            include '../dbcon.php';
                                            $rate = null;
                                            $sql = $con->query("SELECT * FROM coins WHERE symb = '$rates'");
                                            if ($sql->num_rows > 0) {
                                                $row = $sql->fetch_assoc();
                                                $rate = $row['ratee'];
                                                return $rate;
                                            }
                                        }

                                        function coinptg($pctg) {
                                            include '../dbcon.php';
                                            $ptg = null;
                                            $sql = $con->query("SELECT * FROM coins WHERE symb = '$pctg'");
                                            if ($sql->num_rows > 0) {
                                                $row = $sql->fetch_assoc();
                                                $ptg = $row['ptg'];
                                                return $ptg;
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                                <footer class="mt-5">
      
      <div class="col-sm-5">
                        <ul class="social_icon text_align_right d_none">
                            <li> <a href="Javascript:void(0)"><i class="fa fa-facebook-f"></i></a></li>
                            <li> <a href="Javascript:void(0)"><i class="fa fa-twitter"></i></a></li>
                            <li> <a href="Javascript:void(0)"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                            <li> <a href="Javascript:void(0)"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                            <li> <a href="Javascript:void(0)"><i class="fa fa-youtube-play" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
      </footer>
      <!-- end footer -->
      <!-- Javascript files-->
      <script src="js/jquery.min.js "></script>
      <script src="js/bootstrap.bundle.min.js "></script>
      <script src="js/jquery-3.0.0.min.js "></script>
      <script src="js/custom.js "></script>
   </body>
</html>