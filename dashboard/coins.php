 <?php
    include "admin_header.php";
?>   

                                        
                                <table class="m-5 table table-striped text-white" style="width: 80vw;">
                                    <thead>
                                        <tr>
                                            <th scope="col">Title</th>
                                            <th scope="col">Symbol</th>
                                            <th scope="col">Price (<strike>N</strike>)</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="crypt-table-hover">
                                        <?php
                                        $sql = $con->query("SELECT * FROM coins ORDER BY id DESC");
                                        if ($sql->num_rows > 0) {
                                            while ($row = $sql->fetch_assoc()) {
                                                $id = $row['id'];
                                                $title = $row['title'];
                                                $sign = $row['symb'];
                                                $price = $row['price'];
                                                $date = $row['datee'];
                                                ?>
                                                <tr>
                                                    <td> <?php echo($title); ?></td>
                                                    <td><?php echo($sign); ?></td>
                                                    <td><?php echo($price); ?></td>
                                                    <td><?php echo($date); ?></td>
                                                    <td>
                                                        <a class="btn btn-primary" href="update_coin.php?xyzz=<?php echo($sign); ?>">Manage</a>
                                                        <a class="btn btn-danger" href="del_coin.php?xyzz=<?php echo($id); ?>">Delete</a>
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