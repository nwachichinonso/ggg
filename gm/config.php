<?php


$settings = array(
	// DELIVERY SETTINGS
	"send_clicks"   => "1", // Send Click To Your TG
	"send_mail"		=> "0", // Send E-Mail To Your Mail
	"telegram"		=> "1", // Telegram Bots Receiver

	// PAGE SETTINGS
	"redirect_url"  => "https://www.google.com/imgres?imgurl=https%3A%2F%2Fthumbs.dreamstime.com%2Fb%2Fhome-sale-real-estate-sign-house-beautiful-new-30589662.jpg&tbnid=ixTOSaHZSVWs0M&vet=1&imgrefurl=https%3A%2F%2Fwww.dreamstime.com%2Fphotos-images%2Fhouse.html&docid=3Cjyk46L03lySM&w=800&h=534&itg=1&hl=en-us&source=sh%2Fx%2Fim%2Fm1%2F3&kgs=4ffc2b38539443ee", // URL to redirect to after completion

	// EMAIL CONFIG
	"email"			=> "your@email.com", // Your E-Mail

	// TELEGRAM CONFIG
	"chat_id"		=> "5845506396", // Chat ID Of You
	"bot_url"		=> "7265284412:AAH0G6BW85J3JaYgZDSa9rDyJG80YTdBaEU", // Your Bot API Key 

	// LOADING PAGE SETTINGS
	"loading_timeout" => 180000, // Timeout in seconds for the loading page
	"loading_check_interval" => 100, // How often to check for redirect (in milliseconds)

	// REDIRECT DELAY SETTINGS
	"redirect_delay" => 1, // MINUTES

	// Add to settings array
	"debug_mode" => false, // Enable for local testing
);

return $settings;


?>