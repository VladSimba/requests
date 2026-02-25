<?php

namespace App\Services;

use App\Models\RepairRequest;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpKernel\Exception\ConflictHttpException;

class RepairRequestService
{
    public function assign(RepairRequest $request, int $masterId): void
    {
        if ($request->status !== 'new') {
            throw new \DomainException('Only new requests can be assigned');
        }

        $request->update([
            'status' => 'assigned',
            'assigned_to' => $masterId
        ]);
    }

    /**
     * Защита от гонки через pessimistic locking
     */
    public function takeIntoWork(int $requestId, int $masterId): void
    {
        DB::transaction(function () use ($requestId, $masterId) {

            $request = RepairRequest::where('id', $requestId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($request->status !== 'assigned') {
                throw new ConflictHttpException('Request already taken');
            }

            if ($request->assigned_to !== $masterId) {
                throw new ConflictHttpException('Not your request');
            }

            $request->update([
                'status' => 'in_progress'
            ]);
        });
    }

    public function finish(RepairRequest $request): void
    {
        if ($request->status !== 'in_progress') {
            throw new \DomainException('Only in_progress can be finished');
        }

        $request->update([
            'status' => 'done'
        ]);
    }
}
