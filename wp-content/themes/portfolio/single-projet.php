<?php include 'templates/header.php'; ?>

  <main>
    <h1><?php the_title(); ?></h1>
    <p><?php the_content(); ?></p>

    <b>Médias :</b>
    <ul>
      <?php 
        $output = "";
        $post_fields = get_fields(get_the_ID());
        $post_medias = $post_fields['projet_medias'];
        
        foreach ($post_medias as $post_media) {
          $media = get_post($post_media)->to_array();
          $mime_type = $media['post_mime_type'];

        ?>
          <li>
          <?php 
            if (str_contains($mime_type, 'image/')) {
              echo(sprintf('<img style="width:100px;" src="%1s">', $media['guid']));
            } else {
              echo(sprintf('<a href="%1s" target="_blank">%2s</a>', $media['guid'], $media['post_title']));
            }
          ?>
          </li>
        <?php }; ?>
    </ul>
  </main>

<?php include 'templates/footer.php'; ?>
