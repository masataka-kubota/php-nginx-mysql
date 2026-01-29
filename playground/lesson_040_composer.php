<?php

declare(strict_types=1);

// Require the Composer autoloader, if not already loaded
require_once __DIR__.'/vendor/autoload.php';

use DebugBar\StandardDebugBar;

// Generate DebugBar instance
$debugbar = new StandardDebugBar;
$debugbarRenderer = $debugbar->getJavascriptRenderer();

/** @var \DebugBar\DataCollector\MessagesCollector $messagesCollector */
$messagesCollector = $debugbar['messages'];
$messagesCollector->addMessage('Hello, DebugBar!');

echo $debugbarRenderer->renderHead();
echo $debugbarRenderer->render();
?>

<html>
    <head>
        <?php echo $debugbarRenderer->renderHead() ?>
    </head>
    <body>
        ...
        <?php echo $debugbarRenderer->render() ?>
    </body>
</html>