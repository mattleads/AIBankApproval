<?php

namespace App\MessageHandler;

use App\Message\ScoreLoanApplication;
use App\Repository\LoanApplicationRepository;
use App\Service\LoanAutomationService;
use Symfony\Component\Messenger\Attribute\AsMessageHandler;

#[AsMessageHandler]
final readonly class ScoreLoanApplicationHandler
{
    public function __construct(
        private LoanAutomationService     $automationService,
        private LoanApplicationRepository $repository
    ) {
    }

    public function __invoke(ScoreLoanApplication $message): void
    {
        $loanApplication = $this->repository->find($message->getLoanApplicationId());

        if (!$loanApplication) {
            // Or handle with a logger
            return;
        }

        // The handler now delegates the core logic.
        // The EntityManager will be flushed within the service.
        $this->automationService->processApplication($loanApplication);
    }
}
