<?php

use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Message\ResponseInterface;
use App\Artists;

class TestArtists extends TestCase
{
    private $artists;
    private $request;
    private $response;

    protected function setUp(): void
    {
        $this->artists = new Artists();
        $this->request = $this->createMock(ServerRequestInterface::class);
        $this->response = $this->createMock(ResponseInterface::class);
    }

    public function testGetAllArtists()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdoStatement = $this->createMock(\PDOStatement::class);
        $pdoStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([]));
        $pdoStatement->expects($this->once())
            ->method('fetchAll')
            ->willReturn([
                ['id' => 1, 'name' => 'Artist 1'],
                ['id' => 2, 'name' => 'Artist 2'],
            ]);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM artists'))
            ->willReturn($pdoStatement);

        $this->artists->setPdo($pdo);
        $result = $this->artists->getAllArtists($this->request, $this->response);
        $this->assertIsArray($result);
        $this->assertCount(2, $result);
    }

    public function testGetArtistById()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdoStatement = $this->createMock(\PDOStatement::class);
        $pdoStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));
        $pdoStatement->expects($this->once())
            ->method('fetch')
            ->willReturn(['id' => 1, 'name' => 'Artist 1']);
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('SELECT * FROM artists WHERE id = ?'))
            ->willReturn($pdoStatement);

        $this->artists->setPdo($pdo);
        $result = $this->artists->getArtistById($this->request, $this->response, 1);
        $this->assertIsArray($result);
        $this->assertEquals(1, $result['id']);
        $this->assertEquals('Artist 1', $result['name']);
    }

    public function testCreateArtist()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdoStatement = $this->createMock(\PDOStatement::class);
        $pdoStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['Artist 1']));
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('INSERT INTO artists (name) VALUES (?)'))
            ->willReturn($pdoStatement);

        $this->artists->setPdo($pdo);
        $result = $this->artists->createArtist($this->request, $this->response, ['name' => 'Artist 1']);
        $this->assertTrue($result);
    }

    public function testUpdateArtist()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdoStatement = $this->createMock(\PDOStatement::class);
        $pdoStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo(['Artist 1', 1]));
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('UPDATE artists SET name = ? WHERE id = ?'))
            ->willReturn($pdoStatement);

        $this->artists->setPdo($pdo);
        $result = $this->artists->updateArtist($this->request, $this->response, 1, ['name' => 'Artist 1']);
        $this->assertTrue($result);
    }

    public function testDeleteArtist()
    {
        $pdo = $this->createMock(\PDO::class);
        $pdoStatement = $this->createMock(\PDOStatement::class);
        $pdoStatement->expects($this->once())
            ->method('execute')
            ->with($this->equalTo([1]));
        $pdo->expects($this->once())
            ->method('prepare')
            ->with($this->equalTo('DELETE FROM artists WHERE id = ?'))
            ->willReturn($pdoStatement);

        $this->artists->setPdo($pdo);
        $result = $this->artists->deleteArtist($this->request, $this->response, 1);
        $this->assertTrue($result);
    }
}