<?php

namespace App\Tests\Controller;

use App\Controller\ContentController;
use PHPUnit\Framework\TestCase;
use PHPUnit\Framework\MockObject\MockObject;
use PDO;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class Testالمحتوى extends TestCase
{
    private $controller;
    private $pdoMock;

    protected function setUp(): void
    {
        $this->pdoMock = $this->createMock(PDO::class);
        $this->controller = new ContentController($this->pdoMock);
    }

    public function testGetContent()
    {
        $this->pdoMock->expects($this->once())
            ->method('query')
            ->with('SELECT * FROM المحتوى')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request();
        $response = $this->controller->getContent($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testPostContent()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('INSERT INTO المحتوى (title, description) VALUES (:title, :description)')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['title' => 'Test Title', 'description' => 'Test Description']);
        $response = $this->controller->postContent($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(201, $response->getStatusCode());
    }

    public function testPutContent()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('UPDATE المحتوى SET title = :title, description = :description WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['id' => 1, 'title' => 'Test Title', 'description' => 'Test Description']);
        $response = $this->controller->putContent($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(200, $response->getStatusCode());
    }

    public function testDeleteContent()
    {
        $this->pdoMock->expects($this->once())
            ->method('prepare')
            ->with('DELETE FROM المحتوى WHERE id = :id')
            ->willReturn($this->createMock(\PDOStatement::class));

        $request = new Request([], [], ['id' => 1]);
        $response = $this->controller->deleteContent($request);

        $this->assertInstanceOf(Response::class, $response);
        $this->assertEquals(204, $response->getStatusCode());
    }
}


Note: This code assumes that the `ContentController` class has methods `getContent`, `postContent`, `putContent`, and `deleteContent` which handle the respective CRUD operations. The `ContentController` class should be defined in the `App\Controller` namespace.