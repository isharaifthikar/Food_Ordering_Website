<?php include 'partials-front/menu.php'; ?>
    <!-- CAtegories Section Starts Here -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore Categories</h2>

            
            <?php
            //create sql to display categories from db
            $sql="SELECT * from tbl_catergory Where active='Yes'";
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
                    $image_name=$row['image_name'];
                    ?>
                        <a href="<?php echo HOMEURL; ?>category-foods.php?category_id=<?php echo $id;?>">
                        <div class="box-3 float-container">

                        <?php 
                             if($image_name!="") 
                               {
                                 //display image
                                ?>
                                <img src="<?php echo HOMEURL;?>images/category/<?php echo $image_name;?>" alt="Pizza" class="img-responsive img-curve">
                                <?php
                                               
                                }

                                else
                                {
                                 //display message
                                 echo "<div class='error'>Add image</div>";
                                }
                                                
                        ?>

                        

                        <h3 class="float-text text-white"><?php echo $title;?></h3>
                        </div>
                        </a>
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
    <!-- Categories Section Ends Here -->


    <?php include 'partials-front/footer.php'; ?>