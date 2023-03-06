<?php

namespace HiroTeam\HiroCore\player\instances\scoreboard;

class ScoreboardContent
{
    public function __construct(
        public int $column,
        public int $line,
        public string $text
    )
    {

    }
}