<?php

namespace modrakir\Progression\Controller;

use function modrakir\Progression\Model\generateProgression;
use function modrakir\Progression\Model\checkAnswer;
use function modrakir\Progression\Model\initDatabase;
use function modrakir\Progression\Model\saveGameResult;
use function modrakir\Progression\Model\getGameHistory;
use function modrakir\Progression\View\showWelcome;
use function modrakir\Progression\View\askPlayerName;
use function modrakir\Progression\View\showMenu;
use function modrakir\Progression\View\showProgression;
use function modrakir\Progression\View\askAnswer;
use function modrakir\Progression\View\showCorrectResult;
use function modrakir\Progression\View\showWrongResult;
use function modrakir\Progression\View\showGameHistory;
use function modrakir\Progression\View\showInvalidChoice;
use function modrakir\Progression\View\showGoodbye;

function startGame(): void
{
    $pdo = initDatabase();

    showWelcome();
    $playerName = askPlayerName();

    $running = true;
    while ($running) {
        $choice = showMenu();

        switch ($choice) {
            case '1':
                playRound($pdo, $playerName);
                break;
            case '2':
                $games = getGameHistory($pdo);
                showGameHistory($games);
                break;
            case '3':
                showGoodbye();
                $running = false;
                break;
            default:
                showInvalidChoice();
                break;
        }
    }
}

function playRound(\PDO $pdo, string $playerName): void
{
    $gameData = generateProgression();
    $progression = $gameData['progression'];
    $hiddenIndex = $gameData['hiddenIndex'];
    $hiddenValue = $gameData['hiddenValue'];

    showProgression($progression, $hiddenIndex);

    $answerRaw = askAnswer();
    $answerInt = (int) $answerRaw;

    if (checkAnswer($answerInt, $hiddenValue)) {
        showCorrectResult();
        $result = 'win';
    } else {
        showWrongResult($hiddenValue, $progression);
        $result = 'loss';
    }

    saveGameResult(
        $pdo,
        $playerName,
        $result,
        $progression,
        $hiddenValue,
        $hiddenIndex,
        $answerInt
    );
}