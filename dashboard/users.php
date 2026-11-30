 <?php
    include "admin_header.php";
?>   

                                        
                                <table class="m-5 table table-striped text-white" style="width: 80vw;">
                                    <thead>
                                        <tr>
                                            <th scope="col">Fullname</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Wallet ID</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="crypt-table-hover">
                                        <?php
                                        $sql = $con->query("SELECT * FROM user");
                                        if ($sql->num_rows > 0) {
                                            while ($row = $sql->fetch_assoc()) {
                                                $walletid = $row['walletid'];
                                                $fnam = $row['fnam'];
                                                $snam = $row['snam'];
                                                $email = $row['email'];
                                                $stat = $row['stat'];
                                                $fullname = $fnam . " " . $snam;
                                                ?>
                                                <tr>
                                                    <td><?php echo($fullname); ?></td>
                                                    <td><?php echo($email); ?></td>
                                                    <td> <?php echo($walletid); ?></td>
                                                    <td>
                                                        <?php if ($stat == 0): ?>    
                                                            <a class="btn btn-primary" href="unblock.php?xyz=<?php echo($walletid); ?>">Unblock</a>
                                                        <?php else: ?>
                                                            <a class="btn btn-danger" href="block.php?xyz=<?php echo($walletid); ?>">Block</a>
                                                        <?php endif ?>
                                                    </td>
                                                </tr>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </tbody>
                                </table>

      <script src="js/jquery.min.js "></script>
      <script src="js/bootstrap.bundle.min.js "></script>
      <script src="js/jquery-3.0.0.min.js "></script>
      <script src="js/custom.js "></script>
   </body>
</html>