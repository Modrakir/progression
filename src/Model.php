<?php

namespace modrakir\Progression\Model;

function generateProgression(): array
{
    $start = rand(1, 50);
    $step = rand(2, 15);
    $length = 10;
    $progression = [];

    for ($i = 0; $i < $length; $i++) {
        $progression[] = $start + $i * $step;
    }

    $hiddenIndex = rand(0, $length - 1);

    return [
        'progression' => $progression,
        'hiddenIndex' => $hiddenIndex,
        'hiddenValue' => $progression[$hiddenIndex],
        'step' => $step,
    ];
}

function checkAnswer(int $answer, int $correctValue): bool
{
    return $answer === $correctValue;
}

function getDbPath(): string
{
    return __DIR__ . '/../data/game.db';
}

function initDatabase(): \PDO
{
    $dbPath = getDbPath();
    $dbDir = dirname($dbPath);

    if (!is_dir($dbDir)) {
        mkdir($dbDir, 0777, true);
    }

    $pdo = new \PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS games (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            player_name TEXT NOT NULL,
            game_date DATETIME DEFAULT CURRENT_TIMESTAMP,
            result TEXT NOT NULL,
            progression TEXT NOT NULL,
            hidden_number INTEGER NOT NULL,
            hidden_position INTEGER NOT NULL,
            player_answer INTEGER
        )'
    );

    return $pdo;
}

function saveGameResult(
    \PDO $pdo,
    string $playerName,
    string $result,
    array $progression,
    int $hiddenNumber,
    int $hiddenPosition,
    int $playerAnswer
): void {
    $stmt = $pdo->prepare(
        'INSERT INTO games
            (player_name, result, progression, hidden_number, hidden_position, player_answer)
         VALUES
            (:name, :result, :progression, :hidden_number, :hidden_position, :player_answer)'
    );

    $stmt->execute([
        ':name' => $playerName,
        ':result' => $result,
        ':progression' => implode(', ', $progression),
        ':hidden_number' => $hiddenNumber,
        ':hidden_position' => $hiddenPosition,
        ':player_answer' => $playerAnswer,
    ]);
}

function getGameHistory(\PDO $pdo): array
{
    $stmt = $pdo->query('SELECT * FROM games ORDER BY game_date DESC');
    return $stmt->fetchAll(\PDO::FETCH_ASSOC);
}