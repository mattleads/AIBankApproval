<?php

namespace App\Message;

final readonly class ScoreLoanApplication
{
    public function __construct(
        public int $loanApplicationId
    ) {
    }

    public function getLoanApplicationId(): int
    {
        return $this->loanApplicationId;
    }
}
