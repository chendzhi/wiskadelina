<?php
/**
 * Wiskadelina Theme — Functions
 */

// ── Theme Setup ──────────────────────────────────────────
function wiskadelina_setup() {
  // Title tag
  add_theme_support( 'title-tag' );
}
add_action( 'after_setup_theme', 'wiskadelina_setup' );

// Set site description once on theme activation (not on every page load)
add_action( 'after_switch_theme', function() {
  update_option( 'blogdescription', 'Pantallas CarPlay para autos con asesoria personalizada sin compromiso.' );
});

// ── Enqueue Styles & Scripts ─────────────────────────────
function wiskadelina_enqueue() {
  // Main stylesheet
  wp_enqueue_style(
    'wiskadelina-style',
    get_theme_file_uri( 'style.css' ),
    array(),
    '1.0'
  );

  // JavaScript
  wp_enqueue_script(
    'wiskadelina-script',
    get_theme_file_uri( 'js/script.js' ),
    array(),
    '1.0',
    true
  );
}
add_action( 'wp_enqueue_scripts', 'wiskadelina_enqueue' );

// ── Remove WP default junk ───────────────────────────────
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
remove_action( 'wp_head', 'rest_output_link_wp_head' );
remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

// ── Create leads table on theme activation ────────────────
function wiskadelina_create_leads_table() {
  global $wpdb;
  $table = $wpdb->prefix . 'wiskadelina_leads';
  $charset = $wpdb->get_charset_collate();

  $sql = "CREATE TABLE IF NOT EXISTS $table (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    model VARCHAR(50) NOT NULL,
    name VARCHAR(120) NOT NULL,
    phone VARCHAR(30) NOT NULL,
    country VARCHAR(60) NOT NULL,
    city VARCHAR(120) NOT NULL,
    address VARCHAR(255) NOT NULL,
    car_brand VARCHAR(60) DEFAULT NULL,
    car_model VARCHAR(60) DEFAULT NULL,
    car_year SMALLINT UNSIGNED DEFAULT NULL,
    message TEXT DEFAULT NULL,
    submitted_at DATETIME NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) $charset;";

  require_once ABSPATH . 'wp-admin/includes/upgrade.php';
  dbDelta( $sql );
}
add_action( 'after_switch_theme', 'wiskadelina_create_leads_table' );

// ── REST API: receive leads ────────────────────────────────
add_action( 'rest_api_init', function () {
  register_rest_route( 'wiskadelina/v1', '/lead', array(
    'methods'             => 'POST',
    'callback'            => 'wiskadelina_handle_lead',
    'permission_callback' => '__return_true',
  ));
});

function wiskadelina_handle_lead( WP_REST_Request $request ) {
  global $wpdb;
  $table = $wpdb->prefix . 'wiskadelina_leads';

  // Validate required fields
  $required = array( 'model', 'name', 'phone', 'country', 'city', 'address' );
  foreach ( $required as $field ) {
    $value = trim( $request->get_param( $field ) );
    if ( empty( $value ) ) {
      return new WP_REST_Response( array(
        'ok'      => false,
        'message' => "Falta el campo obligatorio: $field",
      ), 400 );
    }
  }

  // Phone validation
  $phone = preg_replace( '/[\s()\-]/', '', trim( $request->get_param( 'phone' ) ) );
  if ( ! preg_match( '/^\+?\d{8,15}$/', $phone ) ) {
    return new WP_REST_Response( array(
      'ok'      => false,
      'message' => 'Telefono invalido',
    ), 400 );
  }

  // Year validation
  $year = trim( $request->get_param( 'carYear' ) );
  $yearInt = null;
  if ( $year !== '' ) {
    $yearInt = intval( $year );
    if ( $yearInt < 1990 || $yearInt > 2026 ) {
      return new WP_REST_Response( array(
        'ok'      => false,
        'message' => 'Ano del auto fuera de rango',
      ), 400 );
    }
  }

  // Insert into MySQL
  $inserted = $wpdb->insert( $table, array(
    'model'        => sanitize_text_field( $request->get_param( 'model' ) ),
    'name'         => sanitize_text_field( $request->get_param( 'name' ) ),
    'phone'        => $phone,
    'country'      => sanitize_text_field( $request->get_param( 'country' ) ),
    'city'         => sanitize_text_field( $request->get_param( 'city' ) ),
    'address'      => sanitize_text_field( $request->get_param( 'address' ) ),
    'car_brand'    => $request->get_param( 'carBrand' ) ? sanitize_text_field( $request->get_param( 'carBrand' ) ) : null,
    'car_model'    => $request->get_param( 'carModel' ) ? sanitize_text_field( $request->get_param( 'carModel' ) ) : null,
    'car_year'     => $yearInt,
    'message'      => $request->get_param( 'message' ) ? sanitize_textarea_field( $request->get_param( 'message' ) ) : null,
    'submitted_at' => sanitize_text_field( $request->get_param( 'submittedAt' ) ),
  ), array( '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%d', '%s', '%s' ) );

  if ( $inserted === false ) {
    return new WP_REST_Response( array(
      'ok'      => false,
      'message' => 'Error al guardar en la base de datos',
    ), 500 );
  }

  return new WP_REST_Response( array(
    'ok'      => true,
    'message' => 'Consulta recibida. Un asesor te contactara pronto.',
  ), 200 );
}

// ── Admin: simple leads viewer ─────────────────────────────
add_action( 'admin_menu', function () {
  add_menu_page(
    'Consultas',
    'Consultas',
    'manage_options',
    'wiskadelina-leads',
    'wiskadelina_render_leads_page',
    'dashicons-email-alt',
    30
  );
});

function wiskadelina_render_leads_page() {
  global $wpdb;
  $table = $wpdb->prefix . 'wiskadelina_leads';

  // Handle delete
  if ( isset( $_GET['delete'] ) && current_user_can( 'manage_options' ) ) {
    $wpdb->delete( $table, array( 'id' => intval( $_GET['delete'] ) ), array( '%d' ) );
    echo '<div class="notice notice-success is-dismissible"><p>Consulta eliminada.</p></div>';
  }

  $rows = $wpdb->get_results( "SELECT * FROM $table ORDER BY created_at DESC" );
  ?>
  <div class="wrap">
    <h1>Consultas recibidas</h1>
    <table class="wp-list-table widefat fixed striped">
      <thead>
        <tr>
          <th>ID</th><th>Fecha</th><th>Modelo</th><th>Nombre</th><th>Telefono</th><th>Pais</th><th>Ciudad</th><th>Direccion</th><th>Auto</th><th>Ano</th><th>Mensaje</th><th></th>
        </tr>
      </thead>
      <tbody>
      <?php if ( $rows ) : foreach ( $rows as $r ) : ?>
        <tr>
          <td><?php echo esc_html( $r->id ); ?></td>
          <td><?php echo esc_html( $r->submitted_at ); ?></td>
          <td><?php echo esc_html( $r->model ); ?></td>
          <td><?php echo esc_html( $r->name ); ?></td>
          <td><?php echo esc_html( $r->phone ); ?></td>
          <td><?php echo esc_html( $r->country ); ?></td>
          <td><?php echo esc_html( $r->city ); ?></td>
          <td><?php echo esc_html( $r->address ); ?></td>
          <td><?php echo esc_html( $r->car_brand . ' ' . $r->car_model ); ?></td>
          <td><?php echo esc_html( $r->car_year ); ?></td>
          <td><?php echo esc_html( $r->message ); ?></td>
          <td><a href="<?php echo add_query_arg( 'delete', $r->id ); ?>" class="button button-small" onclick="return confirm('Eliminar?')">Eliminar</a></td>
        </tr>
      <?php endforeach; else : ?>
        <tr><td colspan="12">No hay consultas todavia.</td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>
  <?php
}

// ── Disable Gutenberg on specific pages (optional) ───────
// Uncomment if you want to use classic editor for these templates
// add_filter( 'use_block_editor_for_post', '__return_false' );
