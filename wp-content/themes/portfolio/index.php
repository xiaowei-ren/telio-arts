<?php include 'templates/header.php'; ?> 
    <h1>Telio Arts</h1>
    <p>Liste des projets par catégorie :</p>

    <?php 
        $args = [
            'post_type' => 'projet',
            'numberposts' => 10,
            'tax_query' => [
                [
                    'taxonomy' => 'categorie',
                    'field'    => 'slug',
                    'terms'    => 'animation',
                ],
            ],
        ];
        $query = new WP_Query( $args );
        $postslist = get_posts( $args );
    ?>
    <section>
        <h2>Animations</h2>
        <ul>
            <?php foreach ($postslist as $post) {  ?>
                <li>
                    <a href="<?php the_permalink(); ?>"><?= the_title(); ?></a>
                </li>
            <?php } ?>
        </ul>
    </section>

    
    <section>
        <h2>Clothing</h2>
        <ul>
            <?php 
                $args['tax_query'][0]['terms'] = 'clothing';
                $query = new WP_Query( $args );
                $postslist = get_posts( $args );

                foreach ($postslist as $post) {  ?>
                <li>
                    <a href="<?php the_permalink(); ?>"><?= the_title(); ?></a>
                </li>
            <?php } ?>
        </ul>
    </section>
<?php include 'templates/footer.php'; ?> 