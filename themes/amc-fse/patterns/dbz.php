<?php
/**
 * Title: DBZ binding
 * Slug: amc/dbz
 * Categories: featured
 *
 */

?>

<!-- wp:group {"style":{"background":{"backgroundImage":{"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/namek.jpg","id":48,"source":"file","title":"namek"},"backgroundSize":"cover","backgroundAttachment":"fixed","backgroundPosition":"50% 30%"},"dimensions":{"minHeight":"100vh"},"spacing":{"blockGap":"var:preset|spacing|20"}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="min-height:100vh"><!-- wp:group {"style":{"color":{"background":"#ffffff9e"},"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"},"blockGap":"var:preset|spacing|40"},"layout":{"selfStretch":"fixed","flexSize":"50vw"},"border":{"radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}}},"layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group has-background" style="border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px;background-color:#ffffff9e;padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)"><!-- wp:post-title {"fontFamily":"montserrat"} /-->

<!-- wp:paragraph {
 "metadata":{
    "bindings":{
      "content":{
        "source":"core/post-data",
        "args":{"field":"date"}
      }
    }
  }
} -->
<p></p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {
  "metadata":{
    "bindings":{
      "content":{
        "source":"core/post-meta",
        "args":{"key":"dbz_desc"}
      }
    }
  },
  "fontFamily":"secondary"
} -->
<p class="has-secondary-font-family"></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {
  "metadata":{
    "bindings":{
      "url":{
        "source":"core/post-meta",
        "args":{"key":"dbz_link"}
      },
      "text":{
        "source":"core/post-meta",
        "args":{"key":"dbz_name"}
      }
    }
  }
} -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" target="_blank"></a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group -->

<!-- wp:image {
  "metadata":{
    "bindings":{
      "url":{
        "source":"core/post-meta",
        "args":{"key":"dbz_img"}
      },
      "alt":{
        "source":"core/post-meta",
        "args":{"key":"dbz_name"}
      }
    }
  },
  "style":{"border":{"radius":{"topLeft":"12px","topRight":"12px","bottomLeft":"12px","bottomRight":"12px"}},"layout":{"selfStretch":"fixed","flexSize":"200px"}}} -->
<figure class="wp-block-image has-custom-border"><img src="" alt="" style="border-top-left-radius:12px;border-top-right-radius:12px;border-bottom-left-radius:12px;border-bottom-right-radius:12px"/></figure>
<!-- /wp:image --></div>
<!-- /wp:group -->