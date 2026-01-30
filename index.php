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
use BotMan\BotMan\Messages\Outgoing\OutgoingMessage;
use BotMan\BotMan\Messages\Attachments\Image;
use BotMan\BotMan\Messages\Attachments\Video;
use BotMan\BotMan\Messages\Attachments\Audio;
use BotMan\BotMan\Messages\Attachments\File;
use BotMan\BotMan\Messages\Attachments\Location;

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
        "👋 Goodbye: bye, goodbye, see you\n\n" .
        "📎 Attachments:\n" .
        "🖼️ image - Show an image\n" .
        "🎬 video - Play a video\n" .
        "🎵 audio - Play audio\n" .
        "📄 file - Download a file\n" .
        "📍 location - Show location\n\n" .
        "⚡ Interactive:\n" .
        "🎯 buttons - Button menu demo\n" .
        "🧠 quiz - Take a trivia quiz\n" .
        "⏳ typing - See typing indicator\n" .
        "📨 multi - Multiple messages";

    $question = Question::create($helpMessage)
        ->addButtons([
            Button::create('🎯 Buttons Demo')->value('buttons'),
            Button::create('🧠 Quiz Me!')->value('quiz'),
            Button::create('�️ Image')->value('image'),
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
 * Image attachment demo
 */
$botman->hears('image|picture|photo|show image', function (BotMan $bot): void {
    // Using a working public image (the old botman.io URL redirects to docs)
    $attachment = new Image('https://botman.io/img/botman.png');
    $message = OutgoingMessage::create('Here\'s the BotMan logo! 🤖')
        ->withAttachment($attachment);
    $bot->reply($message);
});

/**
 * Video attachment demo
 */
$botman->hears('video|show video|play video', function (BotMan $bot): void {
    $attachment = new Video('https://www.w3schools.com/html/mov_bbb.mp4');
    $message = OutgoingMessage::create('Check out this video! 🎬')
        ->withAttachment($attachment);
    $bot->reply($message);
});

/**
 * Audio attachment demo
 */
$botman->hears('audio|music|play audio|sound', function (BotMan $bot): void {
    $attachment = new Audio('https://www.w3schools.com/html/horse.mp3');
    $message = OutgoingMessage::create('Listen to this audio clip! 🎵')
        ->withAttachment($attachment);
    $bot->reply($message);
});

/**
 * File attachment demo
 */
$botman->hears('file|document|download|send file', function (BotMan $bot): void {
    $attachment = new File('https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf');
    $message = OutgoingMessage::create('Here\'s a sample PDF document! 📄')
        ->withAttachment($attachment);
    $bot->reply($message);
});

/**
 * Location attachment demo
 */
$botman->hears('location|where|map|gps', function (BotMan $bot): void {
    // Coordinates for San Francisco
    $attachment = new Location(37.7749, -122.4194);
    $message = OutgoingMessage::create('Here\'s a location - San Francisco! 📍')
        ->withAttachment($attachment);
    $bot->reply($message);
});

/**
 * Typing indicator demo
 */
$botman->hears('typing|think|thinking', function (BotMan $bot): void {
    $bot->typesAndWaits(2);
    $bot->reply('I was thinking... and here\'s my response! 💭');
});

/**
 * Multi-message demo
 */
$botman->hears('multi|multiple|many', function (BotMan $bot): void {
    $bot->reply('This is the first message! 1️⃣');
    $bot->reply('Here comes the second one! 2️⃣');
    $bot->reply('And finally, the third! 3️⃣');
});

/**
 * Buttons demo - simulates Facebook Button Template style
 */
$botman->hears('buttons|menu demo|show buttons', function (BotMan $bot): void {
    $question = Question::create("🎯 Choose an action below:\n\nThis demonstrates interactive buttons similar to Facebook Button Templates!")
        ->addButtons([
            Button::create('🖼️ Show Image')->value('image'),
            Button::create('🎬 Play Video')->value('video'),
            Button::create('🎵 Play Audio')->value('audio'),
            Button::create('📍 Show Location')->value('location'),
            Button::create('📄 Get File')->value('file'),
        ]);
    $bot->reply($question);
});

/**
 * Quiz demo - interactive question flow
 */
$botman->hears('quiz|trivia|game', function (BotMan $bot): void {
    $question = Question::create("🧠 Pop Quiz Time!\n\nWhat is BotMan?")
        ->addButtons([
            Button::create('A PHP Chatbot Framework')->value('correct'),
            Button::create('A JavaScript Library')->value('wrong'),
            Button::create('A Database System')->value('wrong'),
        ]);
    $bot->reply($question);
});

/**
 * Quiz answer handlers
 */
$botman->hears('correct', function (BotMan $bot): void {
    $bot->reply('🎉 Correct! BotMan is indeed a PHP chatbot framework. Well done!');
});

$botman->hears('wrong', function (BotMan $bot): void {
    $question = Question::create('❌ Not quite! BotMan is a PHP chatbot framework.\n\nWant to try another quiz?')
        ->addButtons([
            Button::create('Yes, quiz me!')->value('quiz'),
            Button::create('No thanks')->value('bye'),
        ]);
    $bot->reply($question);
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
