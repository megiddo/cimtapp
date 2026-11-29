<?php

declare(strict_types=1);

namespace App\Application\Actions\LogBook\Vials;

use App\Application\Actions\AuthenticatedAction;
use App\Domain\Auth\UserStorePort;
use App\Domain\Dose\FieldParser;
use App\Domain\LogBook\VialService;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Log\LoggerInterface;

final class PatchVialAction extends AuthenticatedAction
{
    public function __construct(
        LoggerInterface $logger,
        UserStorePort $userStore,
        private readonly VialService $vials,
    ) {
        parent::__construct($logger, $userStore);
    }

    protected function action(): Response
    {
        $updated = $this->vials->adjustRemaining(
            $this->userPdo(),
            (string) $this->resolveArg('id'),
            FieldParser::from($this->getFormData()),
        );

        return $this->respondWithData($updated);
    }
}
