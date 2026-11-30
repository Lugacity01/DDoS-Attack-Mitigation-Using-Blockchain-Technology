<?php
    include "admin_header.php";
?>


    <div class="container pb-5">
        <div class="row justify-content-side">
            <div class="col-lg-6 col-md-8"> 
                <div class="text-center pt-5 pb-5">
                    <div class="crypt-form shadow-lg rounded p-5 mt-3">
                        <div class="crypt-form-top text-center">
                            <form method="POST">
                            <div>
                                <h2>Edit Coin</h2>
                            </div> 
                            <?php
                            $id = $_GET['xyzz'];
                            $search = $con->query("SELECT * FROM coins WHERE symb = '$id'");
                            if ($search->num_rows > 0) {
                                $row = $search->fetch_assoc();
                                $title = $row['title'];
                                $sign = $row['symb'];
                                $price = $row['price'];
                                $ptg = $row['ptg'];
                            }
                            ?>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="title">Title</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="title" id="title" value="<?php echo($title); ?>" readonly>
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="sign">SYMBOL</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="sign" id="sign" value="<?php echo($sign); ?>" readonly>
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="price">Price (<strike>N</strike>)</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="price" id="price" value="<?php echo($price); ?>" readonly>
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="ptg">Percentage (%)</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="ptg" id="ptg" value="<?php echo($ptg); ?>" required>
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="price">Rate</label>
                                   
                                <div class="form-control-wrap">
                                    <select name="rate" id="rate" class="form-control" required>
                                        <option selected disabled>Select</option>
                                        <option value="+">Increase</option>
                                        <option value="-">Decrease</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-group">
                            </div>
                              
                           <br> <input class="btn btn-block btn-primary" name="add" type="submit" value="Update" /><br>
                                
                        </form>
                        <?php
                        if (isset($_POST['add'])) {
                            $title = $_POST['title'];
                            $price = $_POST['price'];
                            $ptg = $_POST['ptg'];
                            $rate = $_POST['rate'];
                            $today = date("Y-m-d H:i:s");
                            $sql = $con->query("UPDATE coins SET price = '$price', datee = '$today', ptg = '$ptg', ratee = '$rate' WHERE symb = '$sign'");
                            if ($sql) {
                                echo("<script>alert('Updated!')</script>");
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