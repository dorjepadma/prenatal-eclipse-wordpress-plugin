<?php
/**
 * Plugin Name: Prenatal Eclipse Calculator
 * Description: A widget to calculate prenatal eclipse reports
 * Version: 1.0
 * Author: Your Name
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

class Prenatal_Eclipse_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'prenatal_eclipse_widget',
            __('Prenatal Eclipse Calculator'),
            array('description' => __('Calculate prenatal eclipse reports'))
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];
        
        if (!empty($instance['title'])) {
            echo $args['before_title'] . apply_filters('widget_title', $instance['title']) . $args['after_title'];
        }
        
        $this->render_form();
        
        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = !empty($instance['title']) ? $instance['title'] : __('Prenatal Eclipse Calculator');
        $api_url = !empty($instance['api_url']) ? $instance['api_url'] : 'http://localhost:3000';
        ?>
        <p>
            <label for="<?php echo $this->get_field_id('title'); ?>"><?php _e('Title:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('title'); ?>" 
                   name="<?php echo $this->get_field_name('title'); ?>" type="text" 
                   value="<?php echo esc_attr($title); ?>">
        </p>
        <p>
            <label for="<?php echo $this->get_field_id('api_url'); ?>"><?php _e('API URL:'); ?></label>
            <input class="widefat" id="<?php echo $this->get_field_id('api_url'); ?>" 
                   name="<?php echo $this->get_field_name('api_url'); ?>" type="text" 
                   value="<?php echo esc_attr($api_url); ?>">
        </p>
        <?php
    }

    public function update($new_instance, $old_instance) {
        $instance = array();
        $instance['title'] = (!empty($new_instance['title'])) ? strip_tags($new_instance['title']) : '';
        $instance['api_url'] = (!empty($new_instance['api_url'])) ? strip_tags($new_instance['api_url']) : 'http://localhost:3000';
        return $instance;
    }

    public function render_form() {
        ?>
        <div id="prenatal-eclipse-calculator">
            <form id="eclipse-form">
                <div class="form-section">
                    <h4>Personal Information</h4>
                    
                    <div class="form-group">
                        <label for="firstName">First Name *</label>
                        <input type="text" id="firstName" name="firstName" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="middleName">Middle Name</label>
                        <input type="text" id="middleName" name="middleName">
                    </div>
                    
                    <div class="form-group">
                        <label for="lastName">Last Name *</label>
                        <input type="text" id="lastName" name="lastName" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Birth Information</h4>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="birthYear">Birth Year *</label>
                            <input type="number" id="birthYear" name="birthYear" min="1900" max="2024" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="birthMonth">Birth Month *</label>
                            <select id="birthMonth" name="birthMonth" required>
                                <option value="">Select Month</option>
                                <option value="1">January</option>
                                <option value="2">February</option>
                                <option value="3">March</option>
                                <option value="4">April</option>
                                <option value="5">May</option>
                                <option value="6">June</option>
                                <option value="7">July</option>
                                <option value="8">August</option>
                                <option value="9">September</option>
                                <option value="10">October</option>
                                <option value="11">November</option>
                                <option value="12">December</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="birthDay">Birth Day *</label>
                            <input type="number" id="birthDay" name="birthDay" min="1" max="31" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="birthHour">Birth Hour (24-hour format)</label>
                            <input type="number" id="birthHour" name="birthHour" min="0" max="23" placeholder="12">
                        </div>
                        
                        <div class="form-group">
                            <label for="birthMinute">Birth Minute</label>
                            <input type="number" id="birthMinute" name="birthMinute" min="0" max="59" placeholder="0">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>
                            <input type="checkbox" id="useSunrise" name="useSunrise">
                            Use sunrise time if exact birth time is unknown
                        </label>
                    </div>
                </div>

                <div class="form-section">
                    <h4>Birth Location</h4>
                    
                    <div class="form-group">
                        <label for="city">City *</label>
                        <input type="text" id="city" name="city" required>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="state">State/Province</label>
                            <input type="text" id="state" name="state">
                        </div>
                        
                        <div class="form-group">
                            <label for="country">Country *</label>
                            <input type="text" id="country" name="country" required>
                        </div>
                    </div>
                </div>

                <button type="submit" id="calculate-btn">Calculate Prenatal Eclipse Report</button>
            </form>

            <div id="loading" style="display: none;">
                <p>Calculating your prenatal eclipse report...</p>
            </div>

            <div id="results" style="display: none;"></div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            $('#eclipse-form').on('submit', function(e) {
                e.preventDefault();
                
                const formData = {
                    action: 'prenatal_eclipse_calculate',
                    nonce: '<?php echo wp_create_nonce('prenatal_eclipse_nonce'); ?>',
                    firstName: $('#firstName').val(),
                    middleName: $('#middleName').val(),
                    lastName: $('#lastName').val(),
                    email: $('#email').val(),
                    birthDate: {
                        year: parseInt($('#birthYear').val()),
                        month: parseInt($('#birthMonth').val()),
                        day: parseInt($('#birthDay').val()),
                        hour: parseInt($('#birthHour').val()) || 12,
                        minute: parseInt($('#birthMinute').val()) || 0
                    },
                    birthLocation: {
                        city: $('#city').val(),
                        state: $('#state').val(),
                        country: $('#country').val()
                    },
                    useSunrise: $('#useSunrise').is(':checked')
                };
                
                $('#loading').show();
                $('#results').hide();
                $('#calculate-btn').prop('disabled', true);
                
                // Use WordPress AJAX instead of direct API call
                $.ajax({
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    method: 'POST',
                    data: formData,
                    success: function(response) {
                        if (response.success) {
                            displayResults(response.data);
                        } else {
                            displayError('Error: ' + response.data.message);
                        }
                    },
                    error: function(xhr, status, error) {
                        displayError('Error calculating eclipse report: ' + error);
                    },
                    complete: function() {
                        $('#loading').hide();
                        $('#calculate-btn').prop('disabled', false);
                    }
                });
            });
            
            function displayResults(data) {
                let resultsHtml = `
                    <div class="result-section">
                        <h4>Personal Information</h4>
                        <div class="result-item">
                            <span class="result-label">Name:</span>
                            <span class="result-value">${data.firstName} ${data.middleName} ${data.lastName}</span>
                        </div>
                    </div>
                    
                    <div class="result-section">
                        <h4>Birth Information</h4>
                        <div class="result-item">
                            <span class="result-label">Birth Date:</span>
                            <span class="result-value">${data.birthDate}</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">Birth Time:</span>
                            <span class="result-value">${data.birthTime}</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">Birth Place:</span>
                            <span class="result-value">${data.birthPlace}</span>
                        </div>
                        <div class="result-item">
                            <span class="result-label">House System:</span>
                            <span class="result-value">${data.houseSystem}</span>
                        </div>
                    </div>
                `;
                
                // Solar Eclipse Section
                if (data.hasSolarEclipse && data.solarEclipse) {
                    resultsHtml += `
                        <div class="result-section solar-eclipse">
                            <h4>🌞 Prenatal Solar Eclipse</h4>
                            <div class="result-item">
                                <span class="result-label">Eclipse Date:</span>
                                <span class="result-value">${data.solarEclipse.date}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Days Before Birth:</span>
                                <span class="result-value">${data.solarEclipse.daysBefore}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Zodiac Sign:</span>
                                <span class="result-value">${data.solarEclipse.sign}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Astrological House:</span>
                                <span class="result-value">${data.solarEclipse.house}</span>
                            </div>
                            ${data.solarEclipse.position ? `
                            <div class="result-item">
                                <span class="result-label">Eclipse Position:</span>
                                <span class="result-value">${data.solarEclipse.position.longitude.toFixed(0)}° (${data.solarEclipse.position.zodiacDegrees.toFixed(0)}° in ${data.solarEclipse.sign})</span>
                            </div>
                            ` : ''}
                        </div>
                    `;
                }
                
                // Lunar Eclipse Section
                if (data.hasLunarEclipse && data.lunarEclipse) {
                    resultsHtml += `
                        <div class="result-section lunar-eclipse">
                            <h4>🌙 Prenatal Lunar Eclipse</h4>
                            <div class="result-item">
                                <span class="result-label">Eclipse Date:</span>
                                <span class="result-value">${data.lunarEclipse.date}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Days Before Birth:</span>
                                <span class="result-value">${data.lunarEclipse.daysBefore}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Zodiac Sign:</span>
                                <span class="result-value">${data.lunarEclipse.sign}</span>
                            </div>
                            <div class="result-item">
                                <span class="result-label">Astrological House:</span>
                                <span class="result-value">${data.lunarEclipse.house}</span>
                            </div>
                            ${data.lunarEclipse.position ? `
                            <div class="result-item">
                                <span class="result-label">Eclipse Position:</span>
                                <span class="result-value">${data.lunarEclipse.position.longitude.toFixed(0)}° (${data.lunarEclipse.position.zodiacDegrees.toFixed(0)}° in ${data.lunarEclipse.sign})</span>
                            </div>
                            ` : ''}
                        </div>
                    `;
                }
                
                // No eclipses found message
                if (!data.hasSolarEclipse && !data.hasLunarEclipse) {
                    resultsHtml += `
                        <div class="result-section">
                            <h4>Prenatal Eclipse Report</h4>
                            <div class="result-item">
                                <span class="result-value">No prenatal eclipses found within the search period.</span>
                            </div>
                        </div>
                    `;
                }
                
                $('#results').html(resultsHtml).show();
            }
            
            function displayError(message) {
                $('#results').html(`<div class="error">${message}</div>`).show();
            }
        });
        </script>
        <?php
    }
}

function register_prenatal_eclipse_widget() {
    register_widget('Prenatal_Eclipse_Widget');
}
add_action('widgets_init', 'register_prenatal_eclipse_widget');

// Server-side AJAX handler
function prenatal_eclipse_ajax_handler() {
    // Verify nonce for security
    if (!wp_verify_nonce($_POST['nonce'], 'prenatal_eclipse_nonce')) {
        wp_die('Security check failed');
    }
    
    // Get API URL from options or use default
    $api_url = get_option('prenatal_eclipse_api_url', 'http://localhost:3000');
    
    // Prepare data for API call
    $form_data = array(
        'firstName' => sanitize_text_field($_POST['firstName']),
        'middleName' => sanitize_text_field($_POST['middleName']),
        'lastName' => sanitize_text_field($_POST['lastName']),
        'email' => sanitize_email($_POST['email']),
        'birthDate' => array(
            'year' => intval($_POST['birthDate']['year']),
            'month' => intval($_POST['birthDate']['month']),
            'day' => intval($_POST['birthDate']['day']),
            'hour' => intval($_POST['birthDate']['hour']),
            'minute' => intval($_POST['birthDate']['minute'])
        ),
        'birthLocation' => array(
            'city' => sanitize_text_field($_POST['birthLocation']['city']),
            'state' => sanitize_text_field($_POST['birthLocation']['state']),
            'country' => sanitize_text_field($_POST['birthLocation']['country'])
        ),
        'useSunrise' => $_POST['useSunrise'] === 'true'
    );
    
    // Make API call using WordPress HTTP API
    $response = wp_remote_post($api_url . '/calculate-prenatal-eclipse', array(
        'method' => 'POST',
        'headers' => array(
            'Content-Type' => 'application/json',
        ),
        'body' => json_encode($form_data),
        'timeout' => 30
    ));
    
    if (is_wp_error($response)) {
        wp_send_json_error(array('message' => 'Failed to connect to API: ' . $response->get_error_message()));
    }
    
    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body, true);
    
    // Debug: Log the API response
    error_log('API Response: ' . $body);
    error_log('Parsed Data: ' . print_r($data, true));
    
    if (json_last_error() !== JSON_ERROR_NONE) {
        wp_send_json_error(array('message' => 'Invalid response from API'));
    }
    
    wp_send_json_success($data);
}

// Register AJAX handlers
add_action('wp_ajax_prenatal_eclipse_calculate', 'prenatal_eclipse_ajax_handler');
add_action('wp_ajax_nopriv_prenatal_eclipse_calculate', 'prenatal_eclipse_ajax_handler');

// Enqueue styles and scripts
function prenatal_eclipse_enqueue_assets() {
    wp_enqueue_style(
        'prenatal-eclipse-style',
        plugin_dir_url(__FILE__) . 'prenatal-eclipse-style.css',
        array(),
        '1.0.0'
    );
    
    wp_enqueue_script('jquery');
}
add_action('wp_enqueue_scripts', 'prenatal_eclipse_enqueue_assets');

// Shortcode functionality
function prenatal_eclipse_shortcode($atts) {
    $attributes = shortcode_atts(array(
        'api_url' => 'http://localhost:3000',
        'title' => 'Prenatal Eclipse Calculator'
    ), $atts);
    
    // Store API URL in options for the AJAX handler
    update_option('prenatal_eclipse_api_url', $attributes['api_url']);
    
    ob_start();
    
    $widget = new Prenatal_Eclipse_Widget();
    echo '<div class="prenatal-eclipse-shortcode">';
    if (!empty($attributes['title'])) {
        echo '<h3>' . esc_html($attributes['title']) . '</h3>';
    }
    $widget->render_form();
    echo '</div>';
    
    return ob_get_clean();
}
add_shortcode('prenatal_eclipse', 'prenatal_eclipse_shortcode');
?>
