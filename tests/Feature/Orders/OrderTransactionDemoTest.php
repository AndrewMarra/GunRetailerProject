<?php

namespace Tests\Feature\Orders;

use App\Models\User;
use App\Modules\Orders\Models\Order;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Demonstrates the OTHER testing strategy.
 *
 * RefreshDatabase (used elsewhere) migrates the test DB fresh. DatabaseTransactions instead
 * wraps each test in a transaction and rolls it back — leaving the database untouched. That's
 * how you safely test against a DB you can't afford to wipe (e.g. the persistent MySQL dev DB):
 * set `protected $connection = 'mysql'` and each test leaves no trace.
 *
 * It does NOT migrate, so it only runs when the schema already exists on the active connection;
 * otherwise it skips, keeping the suite green without a pre-migrated/persistent database.
 */
class OrderTransactionDemoTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        if (! Schema::hasTable('orders')) {
            $this->markTestSkipped('DatabaseTransactions demo requires a pre-migrated DB (run `php artisan migrate`).');
        }
    }

    public function test_rows_created_here_are_rolled_back_afterwards(): void
    {
        $before = Order::count();

        $user = User::factory()->create();
        Order::factory()->for($user)->create();

        $this->assertSame($before + 1, Order::count());

        // When this test finishes, DatabaseTransactions rolls everything back — the order,
        // the user, all of it — so the underlying database is left exactly as it was.
    }
}
