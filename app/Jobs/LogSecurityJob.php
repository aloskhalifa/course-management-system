<?php

namespace App\Jobs;

use App\Services\Logs\SecurityLogger;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;

class LogSecurityJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        protected string $event,
        protected string $status,
        protected array $metadata = [],
        protected ?string $userId = null
    )
    {
        //
    }

    public function handle(): void
    {
        SecurityLogger::log(
            event: $this->event,
            status: $this->status,
            metadata: $this->metadata,
            userId: $this->userId
        );
    }
}
