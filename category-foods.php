<?php include 'partials-front/menu.php'; ?>

<?php
//check whether id passed or not
if(isset($_GET['category_id']))
{
    $category_id =$_GET['category_id'];

    //get category title based on title
    $sql= "SELECT title from tbl_catergory where id=$category_id";

    //execute query
    $res =mysqli_query($conn,$sql);

    $row=mysqli_fetch_assoc($res);
    //get the title
    $category_title =$row['title'];
}
else
{
    header('location:'.HOMEURL);
}
?>

    <!-- fOOD sEARCH Section Starts Here -->
    <section class="food-search text-center">
        <div class="container">
            
            <h2>Foods on <a href="#" class="text-white">"<?php echo $category_title; ?>"</a></h2>

        </div>
    </section>
    <!-- fOOD sEARCH Section Ends Here -->



    <!-- fOOD MEnu Section Starts Here -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Food Menu</h2>

            <?php
            

            //sql to get foods based on search word

            $sql2 = "SELECT * from tbl_food where category_id =$category_id ";

            $res2 =mysqli_query($conn,$sql2);

            $count2=mysqli_num_rows($res2);



            if($count2>0)
            {
                while($row2=mysqli_fetch_assoc($res2))
                {
                    //get the value like id ,title,image_name
                    $id=$row2['id'];
                    $title=$row2['title'];
                    $price=$row2['price'];
                    $description=$row2['description'];
                    $image_name=$row2['image_name'];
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
                     <p class="food-price">Rs.<?php echo $price;?></p>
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
                echo "<div class='error'>Food not available</div>";
            }
            ?>


            <div class="clearfix"></div>
        </div>

    </section>
    <!-- fOOD Menu Section Ends Here -->

    <?php include 'partials-front/footer.php'; ?>