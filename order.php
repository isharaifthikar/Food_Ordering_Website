<?php include 'partials-front/menu.php'; ?>

<?php
    if(isset($_GET['food_id']))
    {
        //get the food id and details of the selected food
        $food_id=$_GET['food_id'];

        //get details of the selected food
        $sql="SELECT * from tbl_food where id=$food_id ";

        $res=mysqli_query($conn,$sql);

        $count=mysqli_num_rows($res);

        if($count==1)
        {
            //we have data
            $row=mysqli_fetch_assoc($res);

            $title=$row['title'];
            $price=$row['price'];
            $image_name=$row['image_name'];
        
        }

        else
        {
            //we havnt data
        }
    }

    else
    {
        header('localhost:'.HOMEURL);
    }
?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search">
        <div class="container">
            
            <h2 class="text-center text-white">Fill this form to confirm your order.</h2>

            <form action="" method="POST" class="order">
                <fieldset>
                    <legend>Selected Food</legend>

                    <div class="food-menu-img">
                        <?php
                            if($image_name!="") 
                               {
                                 //display image
                                ?>
                                <img src="<?php echo HOMEURL;?>images/food/<?php echo $image_name;?>" alt="Pizza" class="img-responsive img-curve">
                                <?php
                                               
                                }

                                else
                                {
                                 //display message
                                 echo "<div class='error'>Image is not available</div>";
                                }
                        ?>
                    </div>
    
                    <div class="food-menu-desc">
                        <h3><?php echo $title?></h3>
                        <input type="hidden" name ="food" value="<?php echo $title;?>">

                        <p class="food-price"><?php echo $price?></p>
                        <input type="hidden" name ="price" value="<?php echo $price;?>">

                        <div class="order-label">Quantity</div>
                        <input type="number" name="qty" class="input-responsive" value="1" required>
                        
                    </div>

                </fieldset>
                
                <fieldset>
                    <legend>Delivery Details</legend>
                    <div class="order-label">Full Name</div>
                    <input type="text" name="full-name" placeholder="E.g. Imara Imthiyas" class="input-responsive" required>

                    <div class="order-label">Phone Number</div>
                    <input type="tel" name="contact" placeholder="E.g. 9843xxxxxx" class="input-responsive" required>

                    <div class="order-label">Email</div>
                    <input type="email" name="email" placeholder="E.g. imar@gmail.com" class="input-responsive" required>

                    <div class="order-label">Address</div>
                    <textarea name="address" rows="10" placeholder="E.g. Street, City, Country" class="input-responsive" required></textarea>

                    <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary1">
                </fieldset>

            </form>

            <?php
            //check whether submit btn clicked or not
            if(isset($_POST['submit']))
            {
                //get all the details from form
                $food=$_POST['food'];
                $price=$_POST['price'];
                $qty=$_POST['qty'];
                $total=$price* $quantity;
                $order_date=date("Y-m-d h:i:sa"); //i-minute sa-am/pm

                $status="Ordered";//ordered,ondelivery,delivered,cancel

                $customer_name=$_POST['full-name'];
                $customer_contact=$_POST['contact'];
                $customer_email=$_POST['email'];
                $customer_address=$_POST['address'];

                //save order in db
                $sql2="INSERT into tbl_order set
                food='$food',
                price='$price',
                quantity='$qty',
                total=$total,
                order_date='$order_date',
                status='$status',
                customer_name='$customer_name',
                customer_contact='$customer_contact',
                customer_email='$customer_email',
                customer_address='$customer_address'
                 ";

                 $res2=mysqli_query($conn,$sql2);

                 if($res2==true)
                 {
                    $_SESSION['order']="<div class='success text-center'>Food ordered successfully</div>";
                    header('location:'.HOMEURL);
                 }

                 else
                 {
                     $_SESSION['order']="<div class='error text-center'>Failed to order</div>";
                    header('location:'.HOMEURL);
                 }
            } 
            ?>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->
<?php include 'partials-front/footer.php'; ?>