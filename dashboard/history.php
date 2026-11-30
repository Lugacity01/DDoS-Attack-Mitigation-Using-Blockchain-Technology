 <?php
    include "header.php";
?>   

                                        
                                <table class="m-5 table table-striped text-white" style="width: 80vw;">
                                    <h2>Fund</h2>
                                    <thead>
                                        <tr>
                                            <th scope="col">Bank</th>
                                            <th scope="col">Amount (<strike>N</strike>)</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="crypt-table-hover">
                                        <?php
                                        $sql = $con->query("SELECT * FROM funds WHERE walletid = '$walletid'");
                                        if ($sql->num_rows > 0) {
                                            while ($row = $sql->fetch_assoc()) {
                                                $bank = $row['bank'];
                                                $amount = $row['amt'];
                                                $date = $row['datee'];
                                                ?>
                                                <tr>
                                                    <td> <?php echo($bank); ?></td>
                                                    <td><?php echo($amount); ?></td>
                                                    <td><?php echo($date); ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                </table>

                                <table class="m-5 table table-striped text-white" style="width: 80vw;">
                                    <h2>Transaction</h2>
                                    <thead>
                                        <tr>
                                            <th scope="col">Title</th>
                                            <th scope="col">Amount (<strike>N</strike>)</th>
                                            <th scope="col">Quantity</th>
                                            <th scope="col">Status</th>
                                            <th scope="col">Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="crypt-table-hover">
                                        <?php
                                        $sql = $con->query("SELECT * FROM transactions WHERE walletid = '$walletid'");
                                        if ($sql->num_rows > 0) {
                                            while ($row = $sql->fetch_assoc()) {
                                                $coin = $row['coin_id'];
                                                $amount = $row['amt'];
                                                $qty = $row['qty'];
                                                $stat = $row['stat'];
                                                $date = $row['datee'];
                                                ?>
                                                <tr>
                                                    <td> <?php echo($coin); ?></td>
                                                    <td><?php echo($amount); ?></td>
                                                    <td><?php echo($qty); ?></td>
                                                    <td><?php echo($stat); ?></td>
                                                    <td><?php echo($date); ?></td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                </table>

      <script src="js/jquery.min.js "></script>
      <script src="js/bootstrap.bundle.min.js "></script>
      <script src="js/jquery-3.0.0.min.js "></script>
      <script src="js/custom.js "></script>
   </body>
</html>