<?php
/**
 * Plugin Name: Simple Top Corner Weather
 * Description: Displays current weather in the top right corner.
 * Version: 1.0
 */

if (!defined('ABSPATH')) exit;

function display_top_weather() {
    // Set your Latitude and Longitude (Example: London)
    $lat = '49.09'; 
    $lon = '-123.08';
    
    // Fetch weather data from Open-Meteo (No API Key needed)
    $url = "https://api.open-meteo.com/v1/forecast?latitude={$lat}&longitude={$lon}&current_weather=true";
    $response = wp_remote_get($url);

    

    if (is_wp_error($response)) return;

    $data = json_decode(wp_remote_retrieve_body($response));
    $temp = $data->current_weather->temperature;

    echo "<div id='top-right-weather'>
            ☀️ {$temp}°C
          </div>";
}

// Hook to display at the top of the body
add_action('wp_body_open', 'display_top_weather');

function weather_plugin_styles() {
    echo "
    <style>
        #top-right-weather {
            position: fixed;
            top: 45px;
            right: 183px;
            background: rgba(0, 0, 0, 0.7);
            color: #fff;
            padding: 8px 15px;
            border-radius: 20px;
            font-family: sans-serif;
            font-size: 14px;
            z-index: 9999;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }
    </style>";
}
add_action('wp_head', 'weather_plugin_styles');
