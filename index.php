<?php
require 'vendor/autoload.php';

// Suppress deprecation warnings for BotMan compatibility with PHP 8+
error_reporting(E_ALL & ~E_DEPRECATED);

// Standalone PHP: Populate $_POST with JSON body if applicable
if ($_SERVER['REQUEST_METHOD'] === 'POST' && strpos($_SERVER['CONTENT_TYPE'] ?? '', 'application/json') !== false) {
    $data = json_decode(file_get_contents('php://input'), true);
    if (json_last_error() === JSON_ERROR_NONE) {
        $_POST = array_merge($_POST, $data);
    }
}


use BotMan\BotMan\BotMan;
use BotMan\BotMan\BotManFactory;
use BotMan\BotMan\Drivers\DriverManager;

// Load the driver(s) you want to use
DriverManager::loadDriver(\BotMan\Drivers\Web\WebDriver::class);

$config = [
    // User-specific configuration
    "web" => [
        "matchingData" => [
            "driver" => "web",
        ],
    ]
];

// Create an instance
$botman = BotManFactory::create($config);

// Give the bot something to listen for.
$botman->hears('hi|hello', function (BotMan $bot) {
    $bot->reply('Hello! How can I help you today?');
});

$botman->hears('help', function (BotMan $bot) {
    $bot->reply('Available commands: hi, hello, help, bye');
});

$botman->hears('bye', function (BotMan $bot) {
    $bot->reply('Goodbye! Have a nice day.');
});

$botman->fallback(function($bot) {
    $bot->reply('I do not understand that command. Type "help" for a list of commands.');
});

// Start listening
$botman->listen();
