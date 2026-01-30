<?php

/**
 * BotMan Chatbot Backend
 * 
 * Handles incoming chat messages and generates responses using BotMan framework.
 * 
 * @package BotMan-Chatbot
 * @author  Aditya Raj Aryan
 * @version 1.0.0
 */

require 'vendor/autoload.php';

// Suppress deprecation warnings for BotMan compatibility with PHP 8+
error_reporting(E_ALL & ~E_DEPRECATED);

// =============================================================================
// Security Headers
// =============================================================================
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

// =============================================================================
// CORS Configuration
// =============================================================================
$allowedOrigins = [
    'http://localhost:8000',
    'http://127.0.0.1:8000',
    // Add your production domain here
];

$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins, true)) {
    header("Access-Control-Allow-Origin: $origin");
    header('Access-Control-Allow-Methods: POST, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');
    header('Access-Control-Max-Age: 86400');
}

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// =============================================================================
// JSON Request Parsing
// =============================================================================
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';

    if (strpos($contentType, 'application/json') !== false) {
        $rawInput = file_get_contents('php://input');
        $data = json_decode($rawInput, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            // Sanitize input data
            array_walk_recursive($data, function (&$value): void {
                if (is_string($value)) {
                    $value = htmlspecialchars(strip_tags(trim($value)), ENT_QUOTES, 'UTF-8');
                }
            });
            $_POST = array_merge($_POST, $data);
        }
    }
}

use BotMan\BotMan\BotMan;
use BotMan\BotMan\BotManFactory;
use BotMan\BotMan\Drivers\DriverManager;
use BotMan\BotMan\Messages\Outgoing\Question;
use BotMan\BotMan\Messages\Outgoing\Actions\Button;

// =============================================================================
// BotMan Configuration
// =============================================================================
DriverManager::loadDriver(\BotMan\Drivers\Web\WebDriver::class);

$config = [
    'web' => [
        'matchingData' => [
            'driver' => 'web',
        ],
    ],
];

$botman = BotManFactory::create($config);

// =============================================================================
// Bot Message Handlers
// =============================================================================

/**
 * Greeting handler - responds to hi/hello
 */
$botman->hears('hi|hello|hey', function (BotMan $bot): void {
    $greetings = [
        'Hello! 👋 How can I help you today?',
        'Hi there! What can I do for you?',
        'Hey! Nice to see you. How may I assist?',
    ];

    $question = Question::create($greetings[array_rand($greetings)])
        ->addButtons([
            Button::create('Help')->value('help'),
            Button::create('About')->value('about'),
            Button::create('Bye')->value('bye'),
        ]);

    $bot->reply($question);
});

/**
 * Help handler - shows available commands
 */
$botman->hears('help|commands|menu', function (BotMan $bot): void {
    $helpMessage = "Here's what I can help you with:\n\n" .
        "👋 Greetings: hi, hello, hey\n" .
        "❓ Help: help, commands, menu\n" .
        "ℹ️ About: about, info\n" .
        "👋 Goodbye: bye, goodbye, see you";

    $question = Question::create($helpMessage)
        ->addButtons([
            Button::create('Say Hi')->value('hi'),
            Button::create('About Me')->value('about'),
            Button::create('Goodbye')->value('bye'),
        ]);

    $bot->reply($question);
});

/**
 * About handler - provides bot information
 */
$botman->hears('about|info|who are you', function (BotMan $bot): void {
    $question = Question::create("I'm a friendly chatbot built with BotMan! 🤖\n\nI'm here to assist you with any questions.")
        ->addButtons([
            Button::create('See Commands')->value('help'),
            Button::create('Say Goodbye')->value('bye'),
        ]);

    $bot->reply($question);
});

/**
 * Goodbye handler
 */
$botman->hears('bye|goodbye|see you|cya', function (BotMan $bot): void {
    $farewells = [
        'Goodbye! Have a wonderful day! 👋',
        'See you later! Take care! 😊',
        'Bye for now! Come back anytime!',
    ];
    $bot->reply($farewells[array_rand($farewells)]);
});

/**
 * Thank you handler
 */
$botman->hears('thanks|thank you|thx', function (BotMan $bot): void {
    $bot->reply("You're welcome! 😊 Is there anything else I can help with?");
});

/**
 * Fallback handler - for unrecognized commands
 */
$botman->fallback(function (BotMan $bot): void {
    $question = Question::create("I'm not sure I understand that. 🤔")
        ->addButtons([
            Button::create('Help')->value('help'),
            Button::create('Say Hi')->value('hi'),
        ]);

    $bot->reply($question);
});

// Start listening for messages
$botman->listen();
