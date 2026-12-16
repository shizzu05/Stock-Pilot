<?php

namespace Tests\Feature;

use App\Mail\BorrowRequestNotification;
use App\Mail\WeeklyOverdueDigest;
use App\Models\AuditLog;
use App\Models\BorrowRequest;
use App\Models\CustodyTransaction;
use App\Models\EmailLog;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class StockPilotWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $director;
    private User $officer;
    private User $member;
    private User $adviser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->director = User::factory()->create(['role' => 'director', 'is_active' => true]);
        $this->officer  = User::factory()->create(['role' => 'officer',  'is_active' => true]);
        $this->member   = User::factory()->create(['role' => 'member',   'is_active' => true]);
        $this->adviser  = User::factory()->create(['role' => 'adviser',  'is_active' => true]);
    }

    public function test_inactive_user_is_blocked_from_authenticated_routes(): void
    {
        $inactive = User::factory()->create(['role' => 'member', 'is_active' => false]);

        $response = $this->actingAs($inactive)->get('/dashboard');

        $response->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_role_based_access_control_enforces_403_on_unauthorized_routes(): void
    {
        $item = $this->createSampleItem();

        // Member restrictions
        $this->actingAs($this->member)->get('/items/create')->assertForbidden();
        $this->actingAs($this->member)->get('/transactions/create')->assertForbidden();
        $this->actingAs($this->member)->get("/items/{$item->id}/inspect")->assertForbidden();
        $this->actingAs($this->member)->get('/users')->assertForbidden();
        $this->actingAs($this->member)->get('/reports/utilization')->assertForbidden();
        $this->actingAs($this->member)->get('/audit-log')->assertForbidden();

        // Officer allowed vs restricted
        $this->actingAs($this->officer)->get('/items/create')->assertOk();
        $this->actingAs($this->officer)->get('/transactions/create')->assertOk();
        $this->actingAs($this->officer)->get('/users')->assertForbidden();
        $this->actingAs($this->officer)->get('/reports/utilization')->assertForbidden();
        $this->actingAs($this->officer)->get('/audit-log')->assertForbidden();

        // Adviser strict read-only
        $this->actingAs($this->adviser)->get('/dashboard')->assertOk();
        $this->actingAs($this->adviser)->get('/reports/utilization')->assertOk();
        $this->actingAs($this->adviser)->get('/reports/lost-damaged')->assertOk();
        $this->actingAs($this->adviser)->get('/reports/custody-ledger')->assertOk();
        $this->actingAs($this->adviser)->get('/audit-log')->assertOk();
        $this->actingAs($this->adviser)->get('/items/create')->assertForbidden();
        $this->actingAs($this->adviser)->get('/borrow-requests/create')->assertForbidden();
        $this->actingAs($this->adviser)->get('/transactions/create')->assertForbidden();
        $this->actingAs($this->adviser)->get('/users')->assertForbidden();
    }

    public function test_item_registration_generates_asset_code_svg_qr_and_audit_log(): void
    {
        Storage::fake('public');

        $response = $this->actingAs($this->director)->post('/items', [
            'name'              => 'Logitech G Pro Headset',
            'category'          => 'Equipment',
            'description'       => 'Tournament gaming headset',
            'quantity_total'    => 3,
            'recorded_location' => 'Esport Office Cabinet A',
        ]);

        $item = Item::firstOrFail();
        $response->assertRedirect(route('items.show', $item));
        $this->assertSame('SP-EQP-0001', $item->asset_code);
        $this->assertSame(3, $item->quantity_available);
        $this->assertSame('available', $item->status);
        $this->assertNotNull($item->qrCode);
        Storage::disk('public')->assertExists($item->qrCode->qr_image_path);

        $this->actingAs($this->director)->get("/items/{$item->id}/qr")->assertOk();
        $this->actingAs($this->director)->get("/items/{$item->id}/qr/download")->assertOk();

        $this->assertDatabaseHas('audit_logs', [
            'action'         => 'item.created',
            'auditable_id'   => $item->id,
            'user_id'        => $this->director->id,
        ]);
    }

    public function test_item_registration_validation_rejects_invalid_input(): void
    {
        $response = $this->actingAs($this->officer)->post('/items', [
            'name'           => '',
            'category'       => 'InvalidCategory',
            'quantity_total' => 0,
        ]);

        $response->assertSessionHasErrors(['name', 'category', 'quantity_total']);
        $this->assertDatabaseCount('items', 0);
    }

    public function test_borrow_request_submission_sends_email_and_approval_updates_inventory(): void
    {
        Mail::fake();
        $item = $this->createSampleItem(['quantity_total' => 2, 'quantity_available' => 2]);

        $createResp = $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'MSU Inter-Collegiate Cup',
            'event_date'           => today()->addDays(2)->format('Y-m-d'),
            'expected_return_date' => today()->addDays(4)->format('Y-m-d'),
            'items'                => [
                ['item_id' => $item->id, 'quantity' => 2],
            ],
        ]);

        $createResp->assertRedirect(route('borrow-requests.index'));
        $borrowRequest = BorrowRequest::firstOrFail();
        $this->assertSame('pending', $borrowRequest->status);

        Mail::assertSent(BorrowRequestNotification::class, function ($mail) {
            return $mail->hasTo($this->director->email);
        });
        $this->assertDatabaseHas('email_logs', [
            'type'       => 'borrow_request_notify',
            'related_id' => $borrowRequest->id,
            'status'     => 'sent',
        ]);

        // Non-director cannot approve
        $this->actingAs($this->officer)
             ->patch("/borrow-requests/{$borrowRequest->id}/approve")
             ->assertForbidden();

        // Director approves
        $this->actingAs($this->director)
             ->patch("/borrow-requests/{$borrowRequest->id}/approve", ['review_notes' => 'Approved for event'])
             ->assertRedirect();

        $borrowRequest->refresh();
        $item->refresh();
        $this->assertSame('approved', $borrowRequest->status);
        $this->assertSame(0, $item->quantity_available);
        $this->assertSame('borrowed', $item->status);
        $this->assertDatabaseHas('custody_transactions', [
            'item_id'           => $item->id,
            'transaction_type'  => 'borrowing',
            'borrow_request_id' => $borrowRequest->id,
            'quantity'          => 2,
            'to_user_id'        => $this->member->id,
        ]);
    }

    public function test_borrow_request_negative_cases_and_unavailable_items_excluded(): void
    {
        Mail::fake();
        $availItem = $this->createSampleItem(['quantity_total' => 1, 'quantity_available' => 1, 'status' => 'available']);
        $maintItem = $this->createSampleItem(['asset_code' => 'SP-EQP-0002', 'name' => 'Broken Monitor', 'status' => 'under_maintenance']);

        // Unavailable items do not show in borrow create view
        $this->actingAs($this->member)
             ->get('/borrow-requests/create')
             ->assertOk()
             ->assertSee($availItem->name)
             ->assertDontSee($maintItem->name);

        // Requesting more than available returns 422
        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Too Many Items',
            'event_date'           => today()->addDay()->format('Y-m-d'),
            'expected_return_date' => today()->addDays(2)->format('Y-m-d'),
            'items'                => [['item_id' => $availItem->id, 'quantity' => 5]],
        ])->assertStatus(422);

        // Invalid past date fails validation
        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Past Event',
            'event_date'           => today()->subDay()->format('Y-m-d'),
            'expected_return_date' => today()->subDays(2)->format('Y-m-d'),
            'items'                => [['item_id' => $availItem->id, 'quantity' => 1]],
        ])->assertSessionHasErrors(['event_date', 'expected_return_date']);

        // Conflicting second pending request fails on approve once stock drops to 0
        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Event A',
            'event_date'           => today()->addDay()->format('Y-m-d'),
            'expected_return_date' => today()->addDays(2)->format('Y-m-d'),
            'items'                => [['item_id' => $availItem->id, 'quantity' => 1]],
        ])->assertRedirect();

        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Event B',
            'event_date'           => today()->addDay()->format('Y-m-d'),
            'expected_return_date' => today()->addDays(2)->format('Y-m-d'),
            'items'                => [['item_id' => $availItem->id, 'quantity' => 1]],
        ])->assertRedirect();

        [$reqA, $reqB] = BorrowRequest::orderBy('id')->get();
        $this->actingAs($this->director)->patch("/borrow-requests/{$reqA->id}/approve")->assertRedirect();
        $this->actingAs($this->director)->patch("/borrow-requests/{$reqB->id}/approve")->assertStatus(422);
    }

    public function test_return_transaction_closes_open_borrowing_updates_request_and_handles_damage(): void
    {
        Mail::fake();
        $item = $this->createSampleItem(['quantity_total' => 2, 'quantity_available' => 2]);

        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Campus LAN',
            'event_date'           => today()->format('Y-m-d'),
            'expected_return_date' => today()->addDay()->format('Y-m-d'),
            'items'                => [['item_id' => $item->id, 'quantity' => 2]],
        ]);
        $borrowRequest = BorrowRequest::firstOrFail();
        $this->actingAs($this->director)->patch("/borrow-requests/{$borrowRequest->id}/approve");

        $openBorrowTx = CustodyTransaction::where('borrow_request_id', $borrowRequest->id)
            ->where('transaction_type', 'borrowing')
            ->firstOrFail();

        // Officer records return with 'damaged' condition
        $this->actingAs($this->officer)->post('/transactions', [
            'item_id'               => $item->id,
            'transaction_type'      => 'return',
            'quantity'              => 2,
            'from_user_id'          => $this->member->id,
            'transaction_date'      => today()->format('Y-m-d'),
            'condition_after'       => 'damaged',
            'borrow_request_id'     => $borrowRequest->id,
            'parent_transaction_id' => $openBorrowTx->id,
            'notes'                 => 'Cable frayed on return',
        ])->assertRedirect(route('transactions.index'));

        $openBorrowTx->refresh();
        $borrowRequest->refresh();
        $item->refresh();

        $this->assertNotNull($openBorrowTx->actual_return_date);
        $this->assertSame('returned', $borrowRequest->status);
        $this->assertSame(2, $item->quantity_available);
        $this->assertSame('under_maintenance', $item->status);
    }

    public function test_borrower_can_return_approved_borrow_request_and_other_members_are_blocked(): void
    {
        Mail::fake();
        $item = $this->createSampleItem(['quantity_total' => 2, 'quantity_available' => 2]);
        $otherMember = User::factory()->create(['role' => 'member', 'is_active' => true]);

        $this->actingAs($this->member)->post('/borrow-requests', [
            'event_name'           => 'Esports Finals',
            'event_date'           => today()->format('Y-m-d'),
            'expected_return_date' => today()->addDays(2)->format('Y-m-d'),
            'items'                => [['item_id' => $item->id, 'quantity' => 2]],
        ]);
        $borrowRequest = BorrowRequest::firstOrFail();

        // Cannot return while still pending
        $this->actingAs($this->member)
             ->patch("/borrow-requests/{$borrowRequest->id}/return", ['condition_after' => 'good'])
             ->assertStatus(422);

        // Director approves
        $this->actingAs($this->director)->patch("/borrow-requests/{$borrowRequest->id}/approve")->assertRedirect();

        // Borrower sees Return button on request detail & member dashboard
        $this->actingAs($this->member)
             ->get("/borrow-requests/{$borrowRequest->id}")
             ->assertOk()
             ->assertSee('Return Borrowed Items');
        $this->actingAs($this->member)
             ->get('/dashboard')
             ->assertOk()
             ->assertSee('Return Items');

        // Another member or adviser is forbidden
        $this->actingAs($otherMember)
             ->patch("/borrow-requests/{$borrowRequest->id}/return", ['condition_after' => 'good'])
             ->assertForbidden();
        $this->actingAs($this->adviser)
             ->patch("/borrow-requests/{$borrowRequest->id}/return", ['condition_after' => 'good'])
             ->assertForbidden();

        // Requesting borrower returns items in good condition
        $this->actingAs($this->member)
             ->patch("/borrow-requests/{$borrowRequest->id}/return", [
                 'condition_after' => 'good',
                 'notes'           => 'Returned complete set',
             ])
             ->assertRedirect();

        $borrowRequest->refresh();
        $item->refresh();
        $this->assertSame('returned', $borrowRequest->status);
        $this->assertSame(2, $item->quantity_available);
        $this->assertSame('available', $item->status);
        $this->assertDatabaseHas('custody_transactions', [
            'borrow_request_id' => $borrowRequest->id,
            'transaction_type'  => 'return',
            'recorded_by'       => $this->member->id,
            'condition_after'   => 'good',
        ]);
        $this->assertSame(0, CustodyTransaction::where('borrow_request_id', $borrowRequest->id)
            ->where('transaction_type', 'borrowing')
            ->whereNull('actual_return_date')
            ->count());
        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'borrow_request.returned',
            'auditable_id' => $borrowRequest->id,
            'user_id'      => $this->member->id,
        ]);
    }

    public function test_condition_inspection_automatically_updates_item_status(): void
    {
        $item = $this->createSampleItem(['status' => 'available']);

        $this->actingAs($this->officer)->post("/items/{$item->id}/inspect", [
            'inspection_date'  => today()->format('Y-m-d'),
            'condition_result' => 'damaged',
            'notes'            => 'Broken switch on mechanical keyboard',
        ])->assertRedirect(route('items.show', $item));

        $item->refresh();
        $this->assertSame('under_maintenance', $item->status);
        $this->assertDatabaseHas('condition_inspections', [
            'item_id'                => $item->id,
            'condition_result'       => 'damaged',
            'triggers_status_change' => true,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'action'       => 'item.status_changed',
            'auditable_id' => $item->id,
        ]);
    }

    public function test_reports_csv_exports_and_weekly_overdue_digest_command(): void
    {
        Mail::fake();
        $item = $this->createSampleItem(['status' => 'borrowed', 'quantity_available' => 0]);

        CustodyTransaction::create([
            'item_id'              => $item->id,
            'transaction_type'     => 'borrowing',
            'quantity'             => 1,
            'to_user_id'           => $this->member->id,
            'recorded_by'          => $this->director->id,
            'transaction_date'     => today()->subDays(10),
            'expected_return_date' => today()->subDays(3),
            'actual_return_date'   => null,
        ]);

        // Reports + CSV downloads
        $this->actingAs($this->adviser)->get('/reports/utilization/export')->assertOk();
        $this->actingAs($this->adviser)->get('/reports/lost-damaged/export')->assertOk();
        $this->actingAs($this->adviser)->get('/reports/custody-ledger/export')->assertOk();

        // Weekly overdue digest command
        $this->artisan('stockpilot:send-overdue-digest')->assertExitCode(0);
        Mail::assertSent(WeeklyOverdueDigest::class, function ($mail) {
            return $mail->hasTo($this->director->email);
        });
        $this->assertSame(1, EmailLog::where('type', 'weekly_overdue_digest')->where('status', 'sent')->count());
    }

    public function test_director_cannot_deactivate_own_account(): void
    {
        $this->actingAs($this->director)
             ->patch("/users/{$this->director->id}/toggle-active")
             ->assertForbidden();

        $this->actingAs($this->director)
             ->patch("/users/{$this->officer->id}/toggle-active")
             ->assertRedirect();

        $this->assertFalse($this->officer->fresh()->is_active);
    }

    private function createSampleItem(array $overrides = []): Item
    {
        return Item::create(array_merge([
            'asset_code'         => 'SP-EQP-0001',
            'name'               => 'HyperX Alloy Keyboard',
            'category'           => 'Equipment',
            'description'        => 'RGB mechanical keyboard',
            'quantity_total'     => 1,
            'quantity_available' => 1,
            'status'             => 'available',
            'recorded_location'  => 'Storage Room 1',
            'registered_by'      => $this->director->id,
        ], $overrides));
    }
}
