<?php
declare(strict_types=1);

/**
 * Session disimpan di database, bukan di file lokal server.
 * Alasannya: ada 2 web server di belakang Load Balancer. Kalau session
 * disimpan di file, login di Server 1 tidak dikenali Server 2.
 */
class DbSessionHandler implements SessionHandlerInterface
{
    public function __construct(private PDO $pdo)
    {
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $st = $this->pdo->prepare('SELECT data FROM sessions WHERE id = ?');
        $st->execute([$id]);
        $data = $st->fetchColumn();
        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool
    {
        $st = $this->pdo->prepare(
            'REPLACE INTO sessions (id, data, updated_at) VALUES (?, ?, NOW())'
        );
        return $st->execute([$id, $data]);
    }

    public function destroy(string $id): bool
    {
        $st = $this->pdo->prepare('DELETE FROM sessions WHERE id = ?');
        return $st->execute([$id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $st = $this->pdo->prepare(
            'DELETE FROM sessions WHERE updated_at < (NOW() - INTERVAL ? SECOND)'
        );
        $st->execute([$max_lifetime]);
        return $st->rowCount();
    }
}
