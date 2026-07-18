<?php

declare(strict_types=1);

namespace App\Tests\Api\Framework;

use App\Tests\Api\Framework\Arrange\Mother\AbstractMother;
use App\Tests\Api\Framework\Concerns\InteractsWithEntityProbe;
use App\Tests\Api\Framework\Concerns\InteractsWithResponseAssertions;
use App\Tests\Api\Framework\Persistence\EloquentEntityPersister;
use Illuminate\Database\Connection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Testing\TestResponse;
use Tests\TestCase;

abstract class ApiTestCase extends TestCase
{
    use InteractsWithEntityProbe;
    use InteractsWithResponseAssertions;

    protected function setUp(): void
    {
        parent::setUp();

        AbstractMother::setEntityPersister(new EloquentEntityPersister());
        $this->ensureImaginBaseFileExists();
        $this->truncateDatabase();
    }

    /**
     * @template T of object
     *
     * @param class-string<T> $apiClientClass
     *
     * @return T
     */
    protected function getApiClient(string $apiClientClass): object
    {
        return new $apiClientClass($this);
    }

    public function findEntityByUuid(string $class, string $uuid): ?object
    {
        $entityProbe = $this->getEntityProbe();
        $entityProbe->refresh();

        return $entityProbe->findOneByUuid($class, $uuid);
    }

    public function getEntitiesCount(string $class, array $criteria = []): int
    {
        $entityProbe = $this->getEntityProbe();
        $entityProbe->refresh();

        return $entityProbe->count($class, $criteria);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    public function callApi(string $method, string $uri, array $payload = [], array $headers = []): TestResponse
    {
        return $this->json($method, $uri, $payload, $headers);
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<string, string> $headers
     */
    public function callApiMultipart(string $method, string $uri, array $payload = [], array $headers = []): TestResponse
    {
        return $this->post($uri, $payload, $headers);
    }

    public static function getService(string $class): object
    {
        return test()->app->make($class);
    }

    public static function mockService(string $class, object $mock): void
    {
        test()->app->instance($class, $mock);
    }

    private function ensureImaginBaseFileExists(): void
    {
        if (!Storage::exists('imagin/imagin_base.json')) {
            Storage::makeDirectory('imagin');
            Storage::put('imagin/imagin_base.json', '{}');
        }
    }

    private function truncateDatabase(): void
    {
        $this->truncateConnection(DB::connection());

        if ($this->shouldTruncateEurotaxTestDatabase()) {
            $this->truncateConnection(DB::connection('eurotax'));
        }
    }

    private function shouldTruncateEurotaxTestDatabase(): bool
    {
        return str_ends_with((string) DB::connection('eurotax')->getDatabaseName(), '-tests');
    }

    private function truncateConnection(Connection $connection): void
    {
        $connection->statement('SET SESSION lock_wait_timeout = 10;');
        $connection->statement('SET FOREIGN_KEY_CHECKS=0;');

        $dbName = $connection->getDatabaseName();
        if ($dbName !== 'vash-tests' && $dbName !== 'vehis-eurotax-tests') {
            var_dump('dd', $dbName);
            die;
        }

        if (false === str_ends_with($dbName, '-tests')) {
            throw new \RuntimeException(sprintf(
                'Refusing to truncate database "%s" because it does not end with "-tests".',
                $dbName
            ));
        }

        foreach (Schema::connection($connection->getName())->getTableListing() as $tableName) {
            if ($tableName !== 'migrations') {
                $connection->table($tableName)->truncate();
            }
        }

        $connection->statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
