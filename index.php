<?php include "blog_data.php"; ?>
<?php include "header.php"; ?>


<div class="blog-container">
    <?php foreach ($blogPosts as $post): ?>

        <div class="blog-data">
             
            <h3><?php echo $post['title']; ?></h3>
            <p class="meta">By <?php echo $post['author']; ?> | <?php echo date('F d, Y', strtotime($post['date'])); ?></p>
            <p class="excerpt"><?php echo $post['excerpt']; ?></p>
                   </div>
    <?php endforeach; ?>
</div> 

<?php include "footer.php"; ?>