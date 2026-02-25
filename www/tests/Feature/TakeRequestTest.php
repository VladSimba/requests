<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\RepairRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;

class TakeRequestTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_one_master_can_take_request()
    {
        $master = User::factory()->create(['role' => 'master']);

        $request = RepairRequest::create([
            'client_name' => 'Test',
            'phone' => '123',
            'address' => 'Addr',
            'problem_text' => 'Problem',
            'status' => 'assigned',
            'assigned_to' => $master->id
        ]);

        $service = app(\App\Services\RepairRequestService::class);

        $service->takeIntoWork($request->id, $master->id);

        $this->assertEquals('in_progress', $request->fresh()->status);
    }
}
