<?php

namespace Tests\Feature\Api\V1;

use App\Models\Domain;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_can_get_analytics_overview(): void
    {
        // Create a domain
        $domain = Domain::create([
            'slug' => 'test_analytics',
            'display_name' => 'Test Analytics',
            'created_by' => $this->user->id,
        ]);

        // Create the SQLite file and tables
        $dbPath = database_path("domains/{$domain->slug}.sqlite");
        
        // Clean up from previous runs
        if (file_exists($dbPath)) {
            unlink($dbPath);
        }
        
        touch($dbPath);

        config(["database.connections.domain_test_analytics" => [
            'driver' => 'sqlite',
            'database' => $dbPath,
            'prefix' => '',
        ]]);

        \Illuminate\Support\Facades\Schema::connection('domain_test_analytics')->create('students', function ($table) {
            $table->id();
            $table->string('student_id')->unique();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email')->unique();
            $table->string('gender');
            $table->timestamps();
        });

        $response = $this->getJson('/api/v1/admin/analytics/overview');

        $response->assertOk()
            ->assertJsonPath('status', 'success')
            ->assertJsonStructure([
                'status',
                'data' => [
                    'total_domains',
                    'totals',
                    'domains',
                ],
            ]);
    }

    public function test_overview_includes_all_active_domains(): void
    {
        // Create multiple domains
        Domain::create(['slug' => 'domain1', 'display_name' => 'Domain 1', 'created_by' => $this->user->id]);
        Domain::create(['slug' => 'domain2', 'display_name' => 'Domain 2', 'created_by' => $this->user->id]);
        Domain::create(['slug' => 'domain3', 'display_name' => 'Domain 3', 'created_by' => $this->user->id]);

        $response = $this->getJson('/api/v1/admin/analytics/overview');

        $response->assertOk()
            ->assertJsonPath('data.total_domains', 3);
    }

    public function test_unauthenticated_cannot_access_analytics(): void
    {
        $this->app['auth']->forgetGuards();

        $response = $this->getJson('/api/v1/admin/analytics/overview');

        $response->assertUnauthorized();
    }
}
