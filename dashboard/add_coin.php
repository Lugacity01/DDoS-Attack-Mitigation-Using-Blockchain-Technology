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
                                <h2>Add Coin</h2>
                            </div> 
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="title">Title</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="title" id="title">
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="sign">SYMBOL</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="text" class="form-control" name="sign" id="sign">
                                </div>
                            </div>
                            <div class="form-label<div class="form-label-group>
                                    <label class="form-label" for="price">Price (<strike>N</strike>)</label>
                                   
                                <div class="form-control-wrap">
                                    <input type="number" class="form-control" name="price" id="price">
                                </div>
                            </div>
                            <div class="form-group">
                            </div>
                              
                           <br> <input class="btn btn-block btn-primary" name="add" type="submit" value="Add" /><br>
                                
                        </form>
                        <?php
                        if (isset($_POST['add'])) {
                            $title = strip_tags(htmlspecialchars($_POST['title']));
                            $sign = strip_tags(htmlspecialchars($_POST['sign']));
                            $price = strip_tags(htmlspecialchars($_POST['price']));
                            $today = date("Y-m-d H:i:s");
                            $query = $con->query("SELECT * FROM coins WHERE title = '$title' OR symb = '$sign'");
                            if ($query->num_rows > 0) {
                                echo("<script>alert('Coin Already Exist!')</script>");
                            }
                            else {
                                $sql = $con->query("INSERT INTO coins (title, symb, price, datee) VALUES ('$title', '$sign', '$price', '$today')");
                                if ($sql) {
                                    echo("<script>alert('Success!')</script>");
                                }
                                else {
                                    echo("<script>alert('Failed!')</script>");
                                }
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