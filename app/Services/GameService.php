<?php

namespace App\Services;

use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Arr;

class GameService
{
    public function getGames(): array
    {
        return config('game.game_types');
    }

    public function getGame(string $gameType): array
    {
        $game = config("game.game_types.{$gameType}");

        if (! $game) {
            throw new HttpResponseException(abort(404));
        }

        return $game;
    }

    public function sessionKey(string $gameType): string
    {
        return "games.{$gameType}";
    }

    public function initialState(string $gameType): array
    {
        return match ($gameType) {
            'tic_tac_toe' => [
                'board' => array_fill(0, 9, null),
                'complete' => false,
                'winner' => null,
                'message' => 'Your turn. Place X to start the round.',
                'recorded' => false,
            ],
            'sos' => [
                'board' => array_fill(0, 9, null),
                'size' => 3,
                'player_score' => 0,
                'computer_score' => 0,
                'complete' => false,
                'winner' => null,
                'message' => 'Pick a cell and choose S or O.',
                'recorded' => false,
            ],
            'rps' => $this->makeRoundSeriesState('Round 1 of 3. Choose rock, paper, or scissors.'),
            'fire_water_grass' => $this->makeRoundSeriesState('Round 1 of 3. Choose your element.'),
            'red_blue_green' => $this->makeRoundSeriesState('Round 1 of 3. Pick a color.'),
            'odd_even' => $this->makeRoundSeriesState('Round 1 of 3. Predict odd or even.'),
            'coin_toss' => $this->makeRoundSeriesState('Round 1 of 3. Call the toss.'),
            'number_hunt' => $this->makeRoundSeriesState('Round 1 of 3. Choose a number from 1 to 5.'),
            'treasure_pick' => $this->makeRoundSeriesState('Round 1 of 3. Choose a treasure chest.'),
            'prime_pick' => $this->makeRoundSeriesState('Round 1 of 3. Pick prime or composite.'),
            'high_card' => $this->makeRoundSeriesState('Round 1 of 3. Draw your next card.'),
            'dice_duel' => $this->makeRoundSeriesState('Round 1 of 3. Roll the dice.'),
            default => [],
        };
    }

    public function play(string $gameType, array $state, array $payload): array
    {
        return match ($gameType) {
            'tic_tac_toe' => $this->playTicTacToe($state, $payload),
            'sos' => $this->playSos($state, $payload),
            'rps' => $this->playRps($state, $payload),
            'fire_water_grass' => $this->playChoiceSeries($gameType, $state, $payload),
            'red_blue_green' => $this->playChoiceSeries($gameType, $state, $payload),
            'odd_even' => $this->playOddEven($state, $payload),
            'coin_toss' => $this->playCoinToss($state, $payload),
            'number_hunt' => $this->playNumberHunt($state, $payload),
            'treasure_pick' => $this->playTreasurePick($state, $payload),
            'prime_pick' => $this->playPrimePick($state, $payload),
            'high_card' => $this->playHighCard($state),
            'dice_duel' => $this->playDiceDuel($state),
            default => $state,
        };
    }

    public function resolveResult(string $gameType, string $player, string $computer): string
    {
        return match ($gameType) {
            'rps' => $this->resolveRockPaperScissors($player, $computer),
            default => 'draw',
        };
    }

    private function resolveRockPaperScissors(string $player, string $computer): string
    {
        if ($player === $computer) {
            return 'draw';
        }

        $winning = [
            'rock' => 'scissors',
            'paper' => 'rock',
            'scissors' => 'paper',
        ];

        return $winning[$player] === $computer ? 'win' : 'loss';
    }

    public function getResultLabel(string $result): string
    {
        return match ($result) {
            'win' => 'Win',
            'loss' => 'Loss',
            default => 'Draw',
        };
    }

    public function pointsFor(string $result): int
    {
        return (int) config("game.points.{$result}", 0);
    }

    public function randomRpsMove(): string
    {
        return Arr::random(['rock', 'paper', 'scissors']);
    }

    public function counterMove(string $move): string
    {
        return match ($move) {
            'rock' => 'paper',
            'paper' => 'scissors',
            'scissors' => 'rock',
            default => $this->randomRpsMove(),
        };
    }

    public function completionResult(string $gameType, array $state): string
    {
        return match ($gameType) {
            'tic_tac_toe', 'sos' => match ($state['winner'] ?? null) {
                'player' => 'win',
                'computer' => 'loss',
                default => 'draw',
            },
            'rps' => $state['result'] ?? 'draw',
            default => 'draw',
        };
    }

    public function adPlaceholder(string $gameType): array
    {
        return [
            'game' => $gameType,
            'slot' => 'replace-with-google-ad-slot',
            'format' => 'auto',
        ];
    }

    protected function playRps(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = $payload['choice'] ?? null;

        if (! in_array($playerMove, ['rock', 'paper', 'scissors'], true)) {
            return $this->initialState('rps');
        }

        $computerMove = random_int(1, 100) <= 65
            ? $this->counterMove($playerMove)
            : $this->randomRpsMove();
        $result = $this->resolveResult('rps', $playerMove, $computerMove);

        if ($result === 'win') {
            $state['player_wins']++;
        } elseif ($result === 'loss') {
            $state['computer_wins']++;
        } else {
            $state['draws']++;
        }

        $state['history'][] = [
            'round' => $state['round'],
            'player_move' => $playerMove,
            'computer_move' => $computerMove,
            'result' => $result,
        ];

        $state['player_move'] = $playerMove;
        $state['computer_move'] = $computerMove;
        $state['result'] = $result;

        if ($state['round'] >= 3) {
            $finalResult = match (true) {
                $state['player_wins'] > $state['computer_wins'] => 'win',
                $state['player_wins'] < $state['computer_wins'] => 'loss',
                default => 'draw',
            };

            $state['complete'] = true;
            $state['winner'] = match ($finalResult) {
                'win' => 'player',
                'loss' => 'computer',
                default => 'draw',
            };
            $state['result'] = $finalResult;
            $state['message'] = 'Match set complete.';

            return $state;
        }

        $state['round']++;
        $state['message'] = 'Round '.$state['round'].' of 3. Choose your next move.';

        return $state;
    }

    protected function playChoiceSeries(string $gameType, array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $game = $this->getGame($gameType);
        $options = array_keys($game['options'] ?? []);
        $playerMove = (string) ($payload['choice'] ?? '');

        if (! in_array($playerMove, $options, true)) {
            return $state;
        }

        $computerMove = random_int(1, 100) <= 60
            ? $this->choiceCounter($gameType, $playerMove)
            : Arr::random($options);

        $result = $this->resolveSeriesChoiceResult($gameType, $playerMove, $computerMove);

        return $this->advanceSeriesState(
            $state,
            $game['options'][$playerMove] ?? ucfirst($playerMove),
            $game['options'][$computerMove] ?? ucfirst($computerMove),
            $result,
            'Round '.$state['round'].' complete.'
        );
    }

    protected function playOddEven(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = (string) ($payload['choice'] ?? '');

        if (! in_array($playerMove, ['odd', 'even'], true)) {
            return $state;
        }

        $computerMove = $playerMove === 'odd' ? 'even' : 'odd';
        $total = random_int(1, 6) + random_int(1, 6);
        $parity = $total % 2 === 0 ? 'even' : 'odd';
        $result = $playerMove === $parity ? 'win' : 'loss';

        return $this->advanceSeriesState(
            $state,
            ucfirst($playerMove).' (total '.$total.')',
            ucfirst($computerMove).' (total '.$total.')',
            $result,
            'Total rolled: '.$total.'.'
        );
    }

    protected function playCoinToss(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = (string) ($payload['choice'] ?? '');

        if (! in_array($playerMove, ['heads', 'tails'], true)) {
            return $state;
        }

        $computerMove = $playerMove === 'heads' ? 'tails' : 'heads';
        $coin = Arr::random(['heads', 'tails']);
        $result = $playerMove === $coin ? 'win' : 'loss';

        return $this->advanceSeriesState(
            $state,
            ucfirst($playerMove),
            ucfirst($computerMove),
            $result,
            'Coin landed on '.ucfirst($coin).'.'
        );
    }

    protected function playNumberHunt(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = (int) ($payload['choice'] ?? 0);

        if ($playerMove < 1 || $playerMove > 5) {
            return $state;
        }

        $target = random_int(1, 5);
        $computerMove = random_int(1, 5);
        $playerDistance = abs($playerMove - $target);
        $computerDistance = abs($computerMove - $target);
        $result = match (true) {
            $playerDistance < $computerDistance => 'win',
            $playerDistance > $computerDistance => 'loss',
            default => 'draw',
        };

        return $this->advanceSeriesState(
            $state,
            'Pick '.$playerMove.' (target '.$target.')',
            'Pick '.$computerMove.' (target '.$target.')',
            $result,
            'Hidden target was '.$target.'.'
        );
    }

    protected function playTreasurePick(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = (int) ($payload['choice'] ?? 0);

        if ($playerMove < 1 || $playerMove > 3) {
            return $state;
        }

        $computerMove = random_int(1, 3);
        $playerLoot = random_int(2, 12);
        $computerLoot = random_int(2, 12);
        $result = match (true) {
            $playerLoot > $computerLoot => 'win',
            $playerLoot < $computerLoot => 'loss',
            default => 'draw',
        };

        return $this->advanceSeriesState(
            $state,
            'Chest '.$playerMove.' (loot '.$playerLoot.')',
            'Chest '.$computerMove.' (loot '.$computerLoot.')',
            $result,
            'The higher loot wins the round.'
        );
    }

    protected function playPrimePick(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerMove = (string) ($payload['choice'] ?? '');

        if (! in_array($playerMove, ['prime', 'composite'], true)) {
            return $state;
        }

        $computerMove = $playerMove === 'prime' ? 'composite' : 'prime';
        $number = random_int(2, 20);
        $classification = $this->isPrime($number) ? 'prime' : 'composite';
        $result = $playerMove === $classification ? 'win' : 'loss';

        return $this->advanceSeriesState(
            $state,
            ucfirst($playerMove).' (number '.$number.')',
            ucfirst($computerMove).' (number '.$number.')',
            $result,
            'Number drawn: '.$number.'.'
        );
    }

    protected function playHighCard(array $state): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerCard = random_int(1, 13);
        $computerCard = random_int(1, 13);
        $result = match (true) {
            $playerCard > $computerCard => 'win',
            $playerCard < $computerCard => 'loss',
            default => 'draw',
        };

        return $this->advanceSeriesState(
            $state,
            'Card '.$playerCard,
            'Card '.$computerCard,
            $result,
            'Higher card wins the round.'
        );
    }

    protected function playDiceDuel(array $state): array
    {
        if ($state['complete']) {
            return $state;
        }

        $playerRoll = [random_int(1, 6), random_int(1, 6)];
        $computerRoll = [random_int(1, 6), random_int(1, 6)];
        $playerTotal = array_sum($playerRoll);
        $computerTotal = array_sum($computerRoll);
        $result = match (true) {
            $playerTotal > $computerTotal => 'win',
            $playerTotal < $computerTotal => 'loss',
            default => 'draw',
        };

        return $this->advanceSeriesState(
            $state,
            'Roll '.implode(' + ', $playerRoll).' = '.$playerTotal,
            'Roll '.implode(' + ', $computerRoll).' = '.$computerTotal,
            $result,
            'Higher dice total wins the round.'
        );
    }

    protected function playTicTacToe(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $index = (int) ($payload['cell'] ?? -1);

        if ($index < 0 || $index > 8 || $state['board'][$index] !== null) {
            return $state;
        }

        $state['board'][$index] = 'X';

        if ($this->hasLine($state['board'], 'X')) {
            $state['complete'] = true;
            $state['winner'] = 'player';
            $state['message'] = 'You win this round.';

            return $state;
        }

        if (! in_array(null, $state['board'], true)) {
            $state['complete'] = true;
            $state['winner'] = 'draw';
            $state['message'] = 'Round drawn.';

            return $state;
        }

        $computerIndex = $this->bestTicTacToeMove($state['board']);
        $state['board'][$computerIndex] = 'O';

        if ($this->hasLine($state['board'], 'O')) {
            $state['complete'] = true;
            $state['winner'] = 'computer';
            $state['message'] = 'Computer wins this round.';

            return $state;
        }

        if (! in_array(null, $state['board'], true)) {
            $state['complete'] = true;
            $state['winner'] = 'draw';
            $state['message'] = 'Round drawn.';

            return $state;
        }

        $state['message'] = 'Computer moved. Your turn.';

        return $state;
    }

    protected function playSos(array $state, array $payload): array
    {
        if ($state['complete']) {
            return $state;
        }

        $index = (int) ($payload['cell'] ?? -1);
        $letter = strtoupper((string) ($payload['letter'] ?? ''));

        if ($index < 0 || $index > 8 || $state['board'][$index] !== null || ! in_array($letter, ['S', 'O'], true)) {
            return $state;
        }

        $state['board'][$index] = $letter;
        $state['player_score'] += $this->countSos($state['board'], $index, $state['size']);

        if (! in_array(null, $state['board'], true)) {
            return $this->finalizeSos($state);
        }

        [$computerIndex, $computerLetter] = $this->bestSosMove($state['board'], $state['size']);
        $state['board'][$computerIndex] = $computerLetter;
        $state['computer_score'] += $this->countSos($state['board'], $computerIndex, $state['size']);

        if (! in_array(null, $state['board'], true)) {
            return $this->finalizeSos($state);
        }

        $state['message'] = 'Computer moved. Choose your next letter.';

        return $state;
    }

    protected function finalizeSos(array $state): array
    {
        $state['complete'] = true;
        $state['winner'] = match (true) {
            $state['player_score'] > $state['computer_score'] => 'player',
            $state['player_score'] < $state['computer_score'] => 'computer',
            default => 'draw',
        };
        $state['message'] = 'Board complete.';

        return $state;
    }

    protected function hasLine(array $board, string $symbol): bool
    {
        foreach ($this->winningLines() as $line) {
            if ($board[$line[0]] === $symbol && $board[$line[1]] === $symbol && $board[$line[2]] === $symbol) {
                return true;
            }
        }

        return false;
    }

    protected function countSos(array $board, int $index, int $size): int
    {
        $count = 0;

        foreach ($this->sosLines($size) as $line) {
            if (! in_array($index, $line, true)) {
                continue;
            }

            if (($board[$line[0]] ?? null) === 'S' && ($board[$line[1]] ?? null) === 'O' && ($board[$line[2]] ?? null) === 'S') {
                $count++;
            }
        }

        return $count;
    }

    protected function winningLines(): array
    {
        return [
            [0, 1, 2],
            [3, 4, 5],
            [6, 7, 8],
            [0, 3, 6],
            [1, 4, 7],
            [2, 5, 8],
            [0, 4, 8],
            [2, 4, 6],
        ];
    }

    protected function sosLines(int $size): array
    {
        if ($size !== 3) {
            return [];
        }

        return $this->winningLines();
    }

    protected function bestTicTacToeMove(array $board): int
    {
        $emptyCells = array_keys(array_filter($board, fn ($value) => $value === null));

        foreach ($emptyCells as $cell) {
            $trial = $board;
            $trial[$cell] = 'O';

            if ($this->hasLine($trial, 'O')) {
                return $cell;
            }
        }

        foreach ($emptyCells as $cell) {
            $trial = $board;
            $trial[$cell] = 'X';

            if ($this->hasLine($trial, 'X')) {
                return $cell;
            }
        }

        if (in_array(4, $emptyCells, true)) {
            return 4;
        }

        foreach ([0, 2, 6, 8] as $corner) {
            if (in_array($corner, $emptyCells, true)) {
                return $corner;
            }
        }

        return Arr::random($emptyCells);
    }

    protected function bestSosMove(array $board, int $size): array
    {
        $emptyCells = array_keys(array_filter($board, fn ($value) => $value === null));
        $bestMove = null;
        $bestScore = -1;

        foreach ($emptyCells as $cell) {
            foreach (['S', 'O'] as $letter) {
                $trial = $board;
                $trial[$cell] = $letter;
                $score = $this->countSos($trial, $cell, $size);

                if ($score > $bestScore) {
                    $bestScore = $score;
                    $bestMove = [$cell, $letter];
                }
            }
        }

        if ($bestScore > 0 && $bestMove !== null) {
            return $bestMove;
        }

        foreach ($emptyCells as $cell) {
            foreach (['S', 'O'] as $letter) {
                $trial = $board;
                $trial[$cell] = $letter;

                if ($this->countPotentialPlayerSos($trial, $size) < $this->countPotentialPlayerSos($board, $size)) {
                    return [$cell, $letter];
                }
            }
        }

        $preferredCells = array_values(array_intersect([4, 0, 2, 6, 8, 1, 3, 5, 7], $emptyCells));
        $cell = $preferredCells[0] ?? Arr::random($emptyCells);

        return [$cell, Arr::random(['S', 'O'])];
    }

    protected function countPotentialPlayerSos(array $board, int $size): int
    {
        $count = 0;

        foreach ($this->sosLines($size) as $line) {
            $values = [
                $board[$line[0]] ?? null,
                $board[$line[1]] ?? null,
                $board[$line[2]] ?? null,
            ];

            $matches = 0;
            $matches += ($values[0] === null || $values[0] === 'S') ? 1 : 0;
            $matches += ($values[1] === null || $values[1] === 'O') ? 1 : 0;
            $matches += ($values[2] === null || $values[2] === 'S') ? 1 : 0;

            if ($matches === 3) {
                $count++;
            }
        }

        return $count;
    }

    protected function makeRoundSeriesState(string $message): array
    {
        return [
            'round' => 1,
            'rounds_to_win' => 3,
            'player_wins' => 0,
            'computer_wins' => 0,
            'draws' => 0,
            'history' => [],
            'player_move' => null,
            'computer_move' => null,
            'result' => null,
            'complete' => false,
            'winner' => null,
            'message' => $message,
            'recorded' => false,
        ];
    }

    protected function advanceSeriesState(array $state, string $playerMove, string $computerMove, string $result, string $contextMessage): array
    {
        if ($result === 'win') {
            $state['player_wins']++;
        } elseif ($result === 'loss') {
            $state['computer_wins']++;
        } else {
            $state['draws']++;
        }

        $state['history'][] = [
            'round' => $state['round'],
            'player_move' => $playerMove,
            'computer_move' => $computerMove,
            'result' => $result,
        ];
        $state['player_move'] = $playerMove;
        $state['computer_move'] = $computerMove;
        $state['result'] = $result;

        if ($state['round'] >= $state['rounds_to_win']) {
            $finalResult = match (true) {
                $state['player_wins'] > $state['computer_wins'] => 'win',
                $state['player_wins'] < $state['computer_wins'] => 'loss',
                default => 'draw',
            };

            $state['complete'] = true;
            $state['winner'] = match ($finalResult) {
                'win' => 'player',
                'loss' => 'computer',
                default => 'draw',
            };
            $state['result'] = $finalResult;
            $state['message'] = 'Match set complete.';

            return $state;
        }

        $state['round']++;
        $state['message'] = $contextMessage.' Round '.$state['round'].' of '.$state['rounds_to_win'].'.';

        return $state;
    }

    protected function resolveSeriesChoiceResult(string $gameType, string $playerMove, string $computerMove): string
    {
        if ($playerMove === $computerMove) {
            return 'draw';
        }

        $rules = match ($gameType) {
            'fire_water_grass' => [
                'fire' => 'grass',
                'water' => 'fire',
                'grass' => 'water',
            ],
            'red_blue_green' => [
                'red' => 'green',
                'blue' => 'red',
                'green' => 'blue',
            ],
            default => [
                'rock' => 'scissors',
                'paper' => 'rock',
                'scissors' => 'paper',
            ],
        };

        return ($rules[$playerMove] ?? null) === $computerMove ? 'win' : 'loss';
    }

    protected function choiceCounter(string $gameType, string $playerMove): string
    {
        $counters = match ($gameType) {
            'fire_water_grass' => [
                'fire' => 'water',
                'water' => 'grass',
                'grass' => 'fire',
            ],
            'red_blue_green' => [
                'red' => 'blue',
                'blue' => 'green',
                'green' => 'red',
            ],
            default => [
                'rock' => 'paper',
                'paper' => 'scissors',
                'scissors' => 'rock',
            ],
        };

        return $counters[$playerMove] ?? Arr::random(array_keys($counters));
    }

    protected function isPrime(int $number): bool
    {
        if ($number < 2) {
            return false;
        }

        for ($divisor = 2; $divisor <= (int) floor(sqrt($number)); $divisor++) {
            if ($number % $divisor === 0) {
                return false;
            }
        }

        return true;
    }
}
