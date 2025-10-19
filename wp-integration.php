<?php
/**
 * Carbon Hub - Example WordPress integration snippet
 * Save your API key as an option: update_option('ch_api_key', 'carbonhub_12345xyz');
 * Place in theme's functions.php or a simple plugin.
 */

function ch_get_carbonhub_api_key() {
    return get_option('ch_api_key', 'changeme_api_key_please_update');
}

function ch_call_emissions_api($companyId, $year, $month, $energy_kwh) {
    $url = 'https://api.carbonhub.com.br/api/emissoes/energia';
    $api_key = ch_get_carbonhub_api_key();

    $body = array(
        'companyId' => $companyId,
        'year' => intval($year),
        'month' => intval($month),
        'energy_kwh' => floatval($energy_kwh)
    );

    $args = array(
        'headers' => array(
            'Content-Type' => 'application/json',
            'X-API-KEY' => $api_key
        ),
        'body' => wp_json_encode($body),
        'timeout' => 15
    );

    $response = wp_remote_post( $url, $args );

    if ( is_wp_error( $response ) ) {
        return array('status'=>'error','message'=>$response->get_error_message());
    }

    $code = wp_remote_retrieve_response_code( $response );
    $data = json_decode( wp_remote_retrieve_body( $response ), true );

    return array('status'=>'ok','http_code'=>$code,'data'=>$data);
}

// Example shortcode to render a simple form and result
function ch_emissions_form_shortcode() {
    ob_start();
    ?>
    <form id="ch-emissions-form" method="post">
        <label>Company ID: <input type="text" name="companyId" /></label><br/>
        <label>Year: <input type="number" name="year" value="<?php echo date('Y'); ?>" /></label><br/>
        <label>Month: <input type="number" name="month" min="1" max="12" value="<?php echo date('n'); ?>" /></label><br/>
        <label>Energy (kWh): <input type="number" step="0.01" name="energy_kwh" /></label><br/>
        <input type="submit" name="ch_submit" value="Calcular Emissões" />
    </form>
    <?php
    if ( isset($_POST['ch_submit']) ) {
        $res = ch_call_emissions_api( $_POST['companyId'], $_POST['year'], $_POST['month'], $_POST['energy_kwh'] );
        if ($res['status'] === 'ok') {
            echo '<pre>' . esc_html( print_r( $res['data'], true ) ) . '</pre>';
        } else {
            echo '<div class="error">' . esc_html($res['message']) . '</div>';
        }
    }
    return ob_get_clean();
}
add_shortcode('ch_emissions_form', 'ch_emissions_form_shortcode');
