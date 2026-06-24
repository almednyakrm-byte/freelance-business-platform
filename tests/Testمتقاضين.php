<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use PDOStatement;

class Testمتقاضين extends TestCase
{
    private MockObject $pdo;

    protected function setUp(): void
    {
        $this->pdo = $this->createMock(PDO::class);
    }

    public function testGetمتقاضين(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $stmt->expects($this->once())
            ->method('fetchAll')
            ->willReturn([['id' => 1, 'name' => 'Test']]);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('SELECT * FROM متقاضين WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->getمتقاضين(1);
        $this->assertEquals([['id' => 1, 'name' => 'Test']], $result);
    }

    public function testPostمتقاضين(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['name' => 'Test']);

        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO متقاضين (name) VALUES (:name)')
            ->willReturn($stmt);

        $result = $this->postمتقاضين(['name' => 'Test']);
        $this->assertEquals(1, $result);
    }

    public function testPutمتقاضين(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1, 'name' => 'Test']);

        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('UPDATE متقاضين SET name = :name WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->putمتقاضين(1, ['name' => 'Test']);
        $this->assertEquals(1, $result);
    }

    public function testDeleteمتقاضين(): void
    {
        $stmt = $this->createMock(PDOStatement::class);
        $stmt->expects($this->once())
            ->method('execute')
            ->with(['id' => 1]);

        $stmt->expects($this->once())
            ->method('rowCount')
            ->willReturn(1);

        $this->pdo->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM متقاضين WHERE id = :id')
            ->willReturn($stmt);

        $result = $this->deleteمتقاضين(1);
        $this->assertEquals(1, $result);
    }

    private function getمتقاضين(int $id): array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM متقاضين WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->fetchAll();
    }

    private function postمتقاضين(array $data): int
    {
        $stmt = $this->pdo->prepare('INSERT INTO متقاضين (name) VALUES (:name)');
        $stmt->execute($data);
        return $stmt->rowCount();
    }

    private function putمتقاضين(int $id, array $data): int
    {
        $stmt = $this->pdo->prepare('UPDATE متقاضين SET name = :name WHERE id = :id');
        $stmt->execute(array_merge($data, ['id' => $id]));
        return $stmt->rowCount();
    }

    private function deleteمتقاضين(int $id): int
    {
        $stmt = $this->pdo->prepare('DELETE FROM متقاضين WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount();
    }
}