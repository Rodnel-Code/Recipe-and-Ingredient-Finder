<?php
declare(strict_types=1);

/**
 * MongoDB Connection & Repository Wrapper
 *
 * Supports both mongodb/mongodb (MongoDB\Client via Composer) and the native
 * ext-mongodb extension (MongoDB\Driver\Manager) with environment variable
 * configuration and safe fallback defaults.
 */

$autoloadPath = __DIR__ . '/../vendor/autoload.php';
if (file_exists($autoloadPath)) {
    require_once $autoloadPath;
}

final class RecipeDatabase
{
    private string $uri;
    private string $dbName;
    private string $collectionName;
    private ?\MongoDB\Driver\Manager $manager = null;
    private mixed $clientCollection = null;

    public function __construct(?string $uri = null, ?string $dbName = null, ?string $collectionName = null)
    {
        $this->loadLocalEnvFile();

        $this->uri = $uri ?: $this->getEnvVar('MONGODB_URI', 'mongodb://localhost:27017');
        $this->dbName = $dbName ?: $this->getEnvVar('MONGODB_DB', 'recipe_finder');
        $this->collectionName = $collectionName ?: $this->getEnvVar('MONGODB_COLLECTION', 'recipes');

        $this->connect();
    }

    private function getEnvVar(string $key, string $default): string
    {
        $val = getenv($key);
        if ($val !== false && trim((string) $val) !== '') {
            return trim((string) $val);
        }
        if (isset($_ENV[$key]) && trim((string) $_ENV[$key]) !== '') {
            return trim((string) $_ENV[$key]);
        }
        if (isset($_SERVER[$key]) && trim((string) $_SERVER[$key]) !== '') {
            return trim((string) $_SERVER[$key]);
        }
        return $default;
    }

    private function loadLocalEnvFile(): void
    {
        $envPath = __DIR__ . '/../.env';
        if (!is_file($envPath) || !is_readable($envPath)) {
            return;
        }
        $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if ($lines === false) {
            return;
        }
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
                continue;
            }
            [$name, $value] = explode('=', $trimmed, 2);
            $name = trim($name);
            $value = trim($value, " \t\n\r\0\x0B\"'");
            if ($name !== '' && getenv($name) === false && !isset($_ENV[$name])) {
                putenv("{$name}={$value}");
                $_ENV[$name] = $value;
            }
        }
    }

    private function connect(): void
    {
        if (!extension_loaded('mongodb')) {
            throw new RuntimeException(
                'The PHP "mongodb" extension (ext-mongodb) is not installed or enabled. ' .
                'Enable extension=mongodb in php.ini to connect to MongoDB.'
            );
        }

        try {
            if (class_exists(\MongoDB\Client::class)) {
                $client = new \MongoDB\Client($this->uri);
                $this->clientCollection = $client->selectDatabase($this->dbName)->selectCollection($this->collectionName);
            }
            $this->manager = new \MongoDB\Driver\Manager($this->uri);
            // Ping server to verify connectivity early
            $command = new \MongoDB\Driver\Command(['ping' => 1]);
            $this->manager->executeCommand($this->dbName, $command);
        } catch (\Throwable $e) {
            throw new RuntimeException(
                'Unable to connect to MongoDB at "' . $this->uri . '" (database: "' . $this->dbName . '"): ' . $e->getMessage(),
                0,
                $e
            );
        }
    }

    public function getNamespace(): string
    {
        return $this->dbName . '.' . $this->collectionName;
    }

    public function getDatabaseName(): string
    {
        return $this->dbName;
    }

    public function getCollectionName(): string
    {
        return $this->collectionName;
    }

    /**
     * Count documents matching a filter.
     *
     * @param array<string, mixed> $filter
     */
    public function count(array $filter = []): int
    {
        if ($this->clientCollection !== null) {
            return (int) $this->clientCollection->countDocuments($filter);
        }

        $command = new \MongoDB\Driver\Command([
            'count' => $this->collectionName,
            'query' => (object) $filter,
        ]);
        $cursor = $this->manager->executeCommand($this->dbName, $command);
        $result = current($cursor->toArray());
        return isset($result->n) ? (int) $result->n : 0;
    }

    /**
     * Find all documents matching a filter, sorted by newest first.
     *
     * @param array<string, mixed> $filter
     * @param array<string, mixed> $options
     * @return array<int, array<string, mixed>>
     */
    public function findAll(array $filter = [], array $options = ['sort' => ['createdAt' => -1]]): array
    {
        if ($this->clientCollection !== null) {
            $cursor = $this->clientCollection->find($filter, $options);
            $docs = [];
            foreach ($cursor as $doc) {
                $docs[] = $this->normalizeDocument($doc);
            }
            return $docs;
        }

        $query = new \MongoDB\Driver\Query($filter, $options);
        $cursor = $this->manager->executeQuery($this->getNamespace(), $query);
        $docs = [];
        foreach ($cursor as $doc) {
            $docs[] = $this->normalizeDocument($doc);
        }
        return $docs;
    }

    /**
     * Find a single recipe by its string ObjectId.
     *
     * @return array<string, mixed>|null
     */
    public function findById(string $id): ?array
    {
        $objectId = $this->parseObjectId($id);
        if ($objectId === null) {
            return null;
        }

        $docs = $this->findAll(['_id' => $objectId], ['limit' => 1]);
        return $docs[0] ?? null;
    }

    /**
     * Insert a single recipe document and return its string ID.
     *
     * @param array<string, mixed> $document
     */
    public function insertOne(array $document): string
    {
        if (!isset($document['_id'])) {
            $document['_id'] = new \MongoDB\BSON\ObjectId();
        }
        if (!isset($document['createdAt'])) {
            $document['createdAt'] = new \MongoDB\BSON\UTCDateTime();
        }

        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->insertOne($document);
            return (string) $result->getInsertedId();
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $insertedId = $bulk->insert($document);
        $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return (string) ($insertedId ?? $document['_id']);
    }

    /**
     * Insert multiple recipe documents.
     *
     * @param array<int, array<string, mixed>> $documents
     */
    public function insertMany(array $documents): int
    {
        if (empty($documents)) {
            return 0;
        }

        $prepared = [];
        foreach ($documents as $doc) {
            if (!isset($doc['_id'])) {
                $doc['_id'] = new \MongoDB\BSON\ObjectId();
            }
            if (!isset($doc['createdAt'])) {
                $doc['createdAt'] = new \MongoDB\BSON\UTCDateTime();
            }
            $prepared[] = $doc;
        }

        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->insertMany($prepared);
            return $result->getInsertedCount();
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        foreach ($prepared as $doc) {
            $bulk->insert($doc);
        }
        $result = $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return (int) $result->getInsertedCount();
    }

    /**
     * Update a recipe by its string ObjectId.
     *
     * @param array<string, mixed> $fields
     */
    public function updateById(string $id, array $fields): bool
    {
        $objectId = $this->parseObjectId($id);
        if ($objectId === null) {
            return false;
        }

        $fields['updatedAt'] = new \MongoDB\BSON\UTCDateTime();

        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->updateOne(
                ['_id' => $objectId],
                ['$set' => $fields]
            );
            return $result->getMatchedCount() > 0;
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['_id' => $objectId],
            ['$set' => $fields],
            ['multi' => false, 'upsert' => false]
        );
        $result = $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return $result->getMatchedCount() > 0;
    }

    /**
     * Delete a recipe by its string ObjectId.
     */
    public function deleteById(string $id): bool
    {
        $objectId = $this->parseObjectId($id);
        if ($objectId === null) {
            return false;
        }

        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->deleteOne(['_id' => $objectId]);
            return $result->getDeletedCount() > 0;
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $bulk->delete(['_id' => $objectId], ['limit' => 1]);
        $result = $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return $result->getDeletedCount() > 0;
    }

    /**
     * Check if any recipe exists matching any of the given exact names.
     *
     * @param array<int, string> $names
     */
    public function existsAnyByName(array $names): bool
    {
        if (empty($names)) {
            return false;
        }
        return $this->count(['name' => ['$in' => array_values($names)]]) > 0;
    }

    /**
     * Delete recipes matching any of the given exact names.
     *
     * @param array<int, string> $names
     */
    public function deleteByNames(array $names): int
    {
        if (empty($names)) {
            return 0;
        }
        $filter = ['name' => ['$in' => array_values($names)]];

        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->deleteMany($filter);
            return (int) $result->getDeletedCount();
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $bulk->delete($filter, ['limit' => 0]);
        $result = $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return (int) $result->getDeletedCount();
    }

    /**
     * Remove duplicate recipe documents sharing the same name (case-insensitive), keeping the newest one.
     */
    public function deduplicateByName(): int
    {
        $all = $this->findAll([], ['sort' => ['createdAt' => -1]]);
        $seen = [];
        $duplicateObjectIds = [];

        foreach ($all as $doc) {
            $key = strtolower(trim((string) ($doc['name'] ?? '')));
            if ($key === '') {
                continue;
            }
            if (isset($seen[$key])) {
                $oid = $this->parseObjectId((string) ($doc['_id'] ?? ''));
                if ($oid !== null) {
                    $duplicateObjectIds[] = $oid;
                }
            } else {
                $seen[$key] = true;
            }
        }

        if (empty($duplicateObjectIds)) {
            return 0;
        }

        $filter = ['_id' => ['$in' => $duplicateObjectIds]];
        if ($this->clientCollection !== null) {
            $result = $this->clientCollection->deleteMany($filter);
            return (int) $result->getDeletedCount();
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $bulk->delete($filter, ['limit' => 0]);
        $result = $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
        return (int) $result->getDeletedCount();
    }

    /**
     * Upsert a recipe document matched by exact recipe name (prevents duplicates on re-seed).
     *
     * @param array<string, mixed> $document
     */
    public function upsertByName(array $document): void
    {
        $name = (string) ($document['name'] ?? '');
        if ($name === '') {
            return;
        }

        $setFields = $document;
        unset($setFields['_id'], $setFields['createdAt']);
        $setFields['updatedAt'] = new \MongoDB\BSON\UTCDateTime();
        $createdAt = $document['createdAt'] ?? new \MongoDB\BSON\UTCDateTime();

        if ($this->clientCollection !== null) {
            $this->clientCollection->updateOne(
                ['name' => $name],
                [
                    '$set' => $setFields,
                    '$setOnInsert' => ['createdAt' => $createdAt],
                ],
                ['upsert' => true]
            );
            return;
        }

        $bulk = new \MongoDB\Driver\BulkWrite();
        $bulk->update(
            ['name' => $name],
            [
                '$set' => $setFields,
                '$setOnInsert' => ['createdAt' => $createdAt],
            ],
            ['multi' => false, 'upsert' => true]
        );
        $this->manager->executeBulkWrite($this->getNamespace(), $bulk);
    }

    public function parseObjectId(string $id): ?\MongoDB\BSON\ObjectId
    {
        $id = trim($id);
        if (!preg_match('/^[a-f0-9]{24}$/i', $id)) {
            return null;
        }
        try {
            return new \MongoDB\BSON\ObjectId($id);
        } catch (\Throwable) {
            return null;
        }
    }

    /**
     * Convert BSON document/object into a clean associative array.
     *
     * @return array<string, mixed>
     */
    private function normalizeDocument(mixed $doc): array
    {
        $arr = json_decode(json_encode($doc, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);

        if (isset($doc->_id) && $doc->_id instanceof \MongoDB\BSON\ObjectId) {
            $arr['_id'] = (string) $doc->_id;
        } elseif (isset($arr['_id']['$oid'])) {
            $arr['_id'] = $arr['_id']['$oid'];
        }

        if (isset($doc->createdAt) && $doc->createdAt instanceof \MongoDB\BSON\UTCDateTime) {
            $arr['createdAt'] = $doc->createdAt->toDateTime()->format(DATE_ATOM);
        } elseif (isset($arr['createdAt']['$date']['$numberLong'])) {
            $ms = (int) $arr['createdAt']['$date']['$numberLong'];
            $arr['createdAt'] = gmdate('c', (int) floor($ms / 1000));
        } elseif (isset($arr['createdAt']['$date']) && is_string($arr['createdAt']['$date'])) {
            $arr['createdAt'] = $arr['createdAt']['$date'];
        }

        $arr['name'] = (string) ($arr['name'] ?? '');
        $arr['category'] = (string) ($arr['category'] ?? 'Dinner');
        $rawImage = trim((string) ($arr['image_url'] ?? ($arr['image'] ?? '')));
        $arr['image_url'] = $rawImage !== '' ? $rawImage : 'assets/images/recipes/placeholder.svg';
        $arr['ingredients'] = array_values(array_map('strval', (array) ($arr['ingredients'] ?? [])));
        $arr['instructions'] = array_values(array_map('strval', (array) ($arr['instructions'] ?? [])));

        return $arr;
    }
}

if (!function_exists('getRecipeDb')) {
    function getRecipeDb(): RecipeDatabase
    {
        static $instance = null;
        if ($instance === null) {
            $instance = new RecipeDatabase();
        }
        return $instance;
    }
}
