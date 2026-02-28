<?php

namespace modrakir\Progression\View;

use function cli\line;
use function cli\prompt;

function showWelcome(): void
{
    line('');
    line('==========================================');
    line('   Игра "Арифметическая прогрессия"');
    line('==========================================');
    line('Определите пропущенное число в прогрессии.');
    line('');
}

function askPlayerName(): string
{
    return prompt('Введите ваше имя');
}

function showMenu(): string
{
    line('');
    line('--- Меню ---');
    line('1. Играть');
    line('2. История игр');
    line('3. Выход');

    return prompt('Выберите действие (1-3)');
}

function showProgression(array $progression, int $hiddenIndex): void
{
    $display = [];
    foreach ($progression as $i => $value) {
        $display[] = ($i === $hiddenIndex) ? '..' : (string) $value;
    }

    line('');
    line('Прогрессия:');
    line(implode('  ', $display));
}

function askAnswer(): string
{
    return prompt('Ваш ответ');
}

function showCorrectResult(): void
{
    line('');
    line('✓ Правильно! Поздравляем!');
}

function showWrongResult(int $correctAnswer, array $progression): void
{
    line('');
    line('✗ Неправильно!');
    line('Правильный ответ: ' . $correctAnswer);
    line('Полная прогрессия:');
    line(implode('  ', $progression));
}

function showGameHistory(array $games): void
{
    line('');

    if (empty($games)) {
        line('История игр пуста.');
        return;
    }

    line('=== История игр ===');

    $separator = str_repeat('-', 90);
    line($separator);
    line(
        str_pad('ID', 5)
        . str_pad('Игрок', 16)
        . str_pad('Дата', 22)
        . str_pad('Результат', 12)
        . str_pad('Скрытое', 10)
        . str_pad('Ответ', 8)
        . 'Прогрессия'
    );
    line($separator);

    foreach ($games as $game) {
        $resultLabel = ($game['result'] === 'win') ? 'Верно' : 'Ошибка';

        line(
            str_pad((string) $game['id'], 5)
            . str_pad($game['player_name'], 16)
            . str_pad($game['game_date'], 22)
            . str_pad($resultLabel, 12)
            . str_pad((string) $game['hidden_number'], 10)
            . str_pad((string) ($game['player_answer'] ?? '-'), 8)
            . $game['progression']
        );
    }

    line($separator);
}

function showInvalidChoice(): void
{
    line('Неверный выбор. Попробуйте снова.');
}

function showGoodbye(): void
{
    line('');
    line('До свидания!');
}