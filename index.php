<?php
// index.php
get_header(); // header render হবে

if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        the_content(); // content show করবে
    endwhile;
else :
    echo '<p>No content found</p>';
endif;

get_footer(); // footer render হবে
