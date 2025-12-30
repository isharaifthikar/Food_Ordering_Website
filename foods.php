<?php include 'partials-front/menu.php'; ?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <form action="<?php echo HOMEURL; ?>food-search.php" method="POST">
                <input type="search" name="search" placeholder="Search for Food.." required>
                <input type="submit" name="submit" value="Search" class="btn btn-primary1">
            </form>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php
            //create sql to display categories from db
            $sql="SELECT * from tbl_food Where active='Yes'";
            //execute query
            $res=mysqli_query($conn,$sql);
            //count rows
            $count=mysqli_num_rows($res);

            if($count>0)
            {
                //category available
                while($row=mysqli_fetch_assoc($res))
                {
                    //get the value like id ,title,image_name
                    $id =$row['id'];
                    $title=$row['title'];
                    $price=$row['price'];
                    $description=$row['description'];
                    $image_name=$row['image_name'];
                    ?>
                    <div class="food-menu-box">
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
                                 echo "<div class='error'>Add image</div>";
                                }
                                                
                        ?>

                    </div>

                    <div class="food-menu-desc">
                    <h4><?php echo $title;?></h4>
                    <p class="food-price"><?php echo $price;?></p>
                    <p class="food-detail">
                        <?php echo $description;?>
                    </p>
                    <br>

                    <a href="<?php echo HOMEURL; ?>order.php?food_id=<?php echo $id;?>" class="btn btn-primary">Order Now</a>
                </div>
            </div>
                       
                    <?php
                }
            }

            else
            {
                //category not available
                echo "<div class='error'>Category not added</div>";
            }
            ?>
            <div class="clearfix"></div>     

        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->

    <?php include 'partials-front/footer.php'; ?>