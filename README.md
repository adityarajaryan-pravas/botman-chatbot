# BotMan Chatbot

A lightweight, embeddable chatbot application built with the [BotMan](https://botman.io/) PHP framework. This project provides a simple yet modern chat interface that can be integrated into any website.

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white)
![BotMan](https://img.shields.io/badge/BotMan-2.0-00B5AD)
![License](https://img.shields.io/badge/License-MIT-green)

---

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Project Structure](#project-structure)
- [Requirements](#requirements)
- [Installation](#installation)
- [Usage](#usage)
- [Configuration](#configuration)
- [Bot Commands](#bot-commands)
- [Customization](#customization)
- [Architecture](#architecture)
- [Troubleshooting](#troubleshooting)
- [Contributing](#contributing)

---

## Overview

This chatbot application consists of two main parts:

1. **Backend (PHP)**: A BotMan-powered server that processes incoming messages and generates responses
2. **Frontend (HTML/CSS/JS)**: A modern chat widget that provides the user interface

The chatbot uses the **Web Driver** to communicate between the frontend widget and the PHP backend via HTTP POST requests.

---

## Features

- ✅ **Lightweight**: Minimal dependencies, fast loading
- ✅ **Modern UI**: Sleek chat interface with Inter font, smooth animations
- ✅ **Responsive**: Works on desktop and mobile devices
- ✅ **Auto-scroll**: Chat window automatically scrolls to latest messages
- ✅ **Customizable**: Easy to modify colors, branding, and responses
- ✅ **PHP 8+ Compatible**: Includes deprecation warning suppression for compatibility
- ✅ **Embeddable Widget**: Can be embedded on any webpage via script tag

---

## Project Structure

```
botman-chatbot/
├── index.php           # Backend: BotMan server & message handler
├── chat.html           # Frontend: Main page with embedded chat widget
├── chat_frame.html     # Frontend: Iframe content with custom chat styles
├── composer.json       # PHP dependencies
├── composer.lock       # Locked dependency versions
├── vendor/             # Composer dependencies (gitignored)
├── .gitignore          # Git ignore rules
└── README.md           # This documentation
```

### File Descriptions

| File              | Purpose                                                                                                   |
| ----------------- | --------------------------------------------------------------------------------------------------------- |
| `index.php`       | Core backend logic. Creates BotMan instance, defines message handlers, and listens for incoming messages. |
| `chat.html`       | Entry point HTML page. Configures and loads the BotMan web widget.                                        |
| `chat_frame.html` | Custom iframe template for the chat window with enhanced styling.                                         |
| `composer.json`   | Defines PHP dependencies (BotMan core + Web Driver).                                                      |

---

## Requirements

- **PHP 8.0+** (compatible with 8.1, 8.2, 8.3)
- **Composer** (PHP dependency manager)
- **Web Server** (Apache, Nginx, or PHP's built-in server)

---

## Installation

### 1. Clone or Download

```bash
git clone <repository-url>
cd botman-chatbot
```

### 2. Install Dependencies

```bash
composer install
```

This will install:

- `botman/botman` (^2.0) - Core BotMan framework
- `botman/driver-web` (^1.0) - Web driver for HTTP communication

### 3. Start the Server

**Option A: PHP Built-in Server (Development)**

```bash
php -S localhost:8000
```

**Option B: Apache/Nginx (Production)**

Point your web server document root to the project directory.

### 4. Open in Browser

Navigate to `http://localhost:8000/chat.html` and click the chat icon in the bottom-right corner.

---

## Usage

### Starting a Conversation

1. Open `chat.html` in your browser
2. Click the chat bubble icon (bottom-right)
3. The bot will greet you with an intro message
4. Type a message and press Enter to send

### Embedding on Your Website

Add this snippet to any HTML page:

```html
<script>
  var botmanWidget = {
    chatServer: "https://your-domain.com/index.php",
    frameEndpoint: "https://your-domain.com/chat_frame.html",
    title: "My Chatbot",
    introMessage: "Hello! How can I help you?",
    mainColor: "#408591",
    bubbleBackground: "#408591",
  };
</script>
<script src="https://cdn.jsdelivr.net/npm/botman-web-widget@0/build/js/widget.js"></script>
```

---

## Configuration

### Widget Configuration (`chat.html`)

The `botmanWidget` object accepts these options:

| Property           | Type   | Description                           |
| ------------------ | ------ | ------------------------------------- |
| `chatServer`       | string | URL to the PHP backend (`index.php`)  |
| `frameEndpoint`    | string | URL to the custom chat frame template |
| `title`            | string | Title shown in the chat header        |
| `introMessage`     | string | Initial greeting message from the bot |
| `mainColor`        | string | Primary theme color (hex)             |
| `bubbleBackground` | string | Chat bubble button background color   |
| `aboutText`        | string | Text shown in the about section       |
| `aboutLink`        | string | URL for the about link                |

### Backend Configuration (`index.php`)

The BotMan driver configuration:

```php
$config = [
    "web" => [
        "matchingData" => [
            "driver" => "web",
        ],
    ]
];
```

---

## Bot Commands

The chatbot responds to the following commands:

| Command           | Response                                                                |
| ----------------- | ----------------------------------------------------------------------- |
| `hi` or `hello`   | "Hello! How can I help you today?"                                      |
| `help`            | "Available commands: hi, hello, help, bye"                              |
| `bye`             | "Goodbye! Have a nice day."                                             |
| _(anything else)_ | "I do not understand that command. Type 'help' for a list of commands." |

### Adding New Commands

Edit `index.php` to add new message handlers:

```php
// Simple text response
$botman->hears('about', function (BotMan $bot) {
    $bot->reply('I am a demo chatbot built with BotMan!');
});

// Regex pattern matching
$botman->hears('my name is {name}', function (BotMan $bot, $name) {
    $bot->reply("Nice to meet you, {$name}!");
});

// Multiple patterns
$botman->hears('thanks|thank you|thx', function (BotMan $bot) {
    $bot->reply("You're welcome!");
});
```

---

## Customization

### Changing the Chat Theme

Edit `chat_frame.html` to modify the chat UI:

**User Message Bubble (lines 103-107):**

```css
ol.chat li.visitor .msg {
  background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%);
  color: #ffffff;
  border-bottom-right-radius: 4px;
}
```

**Bot Message Bubble (lines 120-125):**

```css
ol.chat li.chatbot .msg {
  background: #f1f5f9;
  color: #1e293b;
  border-bottom-left-radius: 4px;
  border: 1px solid #e2e8f0;
}
```

### Changing the Widget Button Color

Edit `chat.html`:

```javascript
var botmanWidget = {
  mainColor: "#your-color",
  bubbleBackground: "#your-color",
  // ...
};
```

---

## Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                        Browser                               │
│  ┌────────────────┐    ┌──────────────────────────────────┐ │
│  │   chat.html    │    │         chat_frame.html          │ │
│  │                │    │  ┌──────────────────────────┐    │ │
│  │  BotMan Widget ├────┤▶ │   Custom Chat Interface   │    │ │
│  │   (launcher)   │    │  │  - Message list (ol.chat) │    │ │
│  │                │    │  │  - Input field            │    │ │
│  └────────────────┘    │  │  - Auto-scroll logic      │    │ │
│                        │  └──────────────────────────┘    │ │
│                        └──────────────────────────────────┘ │
└────────────────────────────────┬────────────────────────────┘
                                 │ HTTP POST (JSON)
                                 ▼
┌─────────────────────────────────────────────────────────────┐
│                      index.php (Backend)                     │
│  ┌────────────────────────────────────────────────────────┐ │
│  │  1. Parse JSON body → $_POST                           │ │
│  │  2. Load WebDriver                                     │ │
│  │  3. Create BotMan instance                             │ │
│  │  4. Match message patterns                             │ │
│  │  5. Execute handler & reply                            │ │
│  └────────────────────────────────────────────────────────┘ │
└─────────────────────────────────────────────────────────────┘
```

### Request Flow

1. User types a message in the chat input
2. Widget sends HTTP POST to `index.php` with JSON body
3. PHP parses JSON and populates `$_POST`
4. BotMan matches the message against registered patterns
5. Matching handler generates a reply
6. Response is sent back to the widget
7. Widget displays the bot's response

---

## Troubleshooting

### Common Issues

| Issue                          | Solution                                                                        |
| ------------------------------ | ------------------------------------------------------------------------------- |
| **Chat widget doesn't appear** | Ensure the external widget script is loading (check browser console for errors) |
| **Bot doesn't respond**        | Verify `chatServer` URL is correct and PHP server is running                    |
| **CORS errors**                | Ensure backend and frontend are on the same domain, or configure CORS headers   |
| **PHP deprecation warnings**   | Already handled in `index.php` (line 5) for PHP 8+ compatibility                |

### Enabling Debug Mode

Add this to `index.php` before `$botman->listen()`:

```php
header('Content-Type: application/json');
error_log("Received: " . json_encode($_POST));
```

---

## Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

---

## License

This project is open source. See [BotMan License](https://github.com/botman/botman/blob/2.0/LICENSE) for the framework license.

---

## Resources

- [BotMan Documentation](https://botman.io/2.0/welcome)
- [BotMan Web Widget](https://github.com/botman/web-widget)
- [BotMan GitHub](https://github.com/botman/botman)
