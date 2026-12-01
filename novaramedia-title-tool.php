<?php
/**
 * Plugin Name: Novara Media Title Tool
 * Plugin URI:
 * Description: Enforce Novara headline capitalisation in the editor, using the shared nm-title-style rules
 * Version: 0.2.0
 * License: GPL2
*/

class Novara_Media_Title_Tool {
  const VERSION = '0.2.0';
  const NM_TITLE_STYLE_VERSION = '0.1.0';

  public function __construct() {
/*     register_activation_hook( __FILE__, array( $this, 'after_activation' ) ); */
    add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
  }

/*
  public function after_activation() {

  }
*/

  /**
   * Load JS scripts
   * Only on post.php and post-new.php
   */

  public function enqueue_scripts( $hook ){
    if( 'post.php' != $hook && 'post-new.php' != $hook ) {
      return;
    }

    // Shared rules, copied from https://github.com/novaramedia/nm-title-style
    // at the tag in NM_TITLE_STYLE_VERSION. Update with bin/update-title-style.sh
    wp_enqueue_script( 'nm-title-style', plugins_url( '/vendor/nm-title-style.global.js', __FILE__ ), array(), self::NM_TITLE_STYLE_VERSION, true );

    wp_enqueue_script( 'novaramedia-title-tool', plugins_url( '/novaramedia-title-tool.js', __FILE__ ), array( 'jquery', 'nm-title-style' ), self::VERSION, true );
  }

}

$novaramediatitletool = new Novara_Media_Title_Tool();