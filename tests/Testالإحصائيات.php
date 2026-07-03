<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Client;
use Symfony\Component\Routing\RouterInterface;
use Symfony\Component\Security\Core\Authentication\Token\Storage\TokenStorageInterface;
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use App\Controller\StatController;
use App\Repository\StatRepository;
use App\Entity\Stat;
use PHPUnit\Framework\MockObject\MockObject;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Query\QueryException;

class TestStatController extends TestCase
{
    private $client;
    private $router;
    private $tokenStorage;
    private $statController;
    private $statRepository;
    private $entityManager;

    protected function setUp(): void
    {
        $this->client = new Client();
        $this->router = $this->createMock(RouterInterface::class);
        $this->tokenStorage = $this->createMock(TokenStorageInterface::class);
        $this->statController = new StatController($this->router, $this->tokenStorage);
        $this->statRepository = $this->createMock(StatRepository::class);
        $this->entityManager = $this->createMock(EntityManagerInterface::class);
        $this->statController->setStatRepository($this->statRepository);
        $this->statController->setEntityManager($this->entityManager);
    }

    public function testGetStats()
    {
        $stat = new Stat();
        $stat->setId(1);
        $stat->setName('Stat 1');
        $stat->setDescription('This is stat 1');

        $this->statRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([$stat]);

        $response = $this->client->request('GET', '/stats');
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode([$stat->toArray()]), $response->getContent());
    }

    public function testGetStat()
    {
        $stat = new Stat();
        $stat->setId(1);
        $stat->setName('Stat 1');
        $stat->setDescription('This is stat 1');

        $this->statRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($stat);

        $response = $this->client->request('GET', '/stats/1');
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($stat->toArray()), $response->getContent());
    }

    public function testCreateStat()
    {
        $stat = new Stat();
        $stat->setName('Stat 1');
        $stat->setDescription('This is stat 1');

        $this->statRepository->expects($this->once())
            ->method('save')
            ->with($stat);

        $response = $this->client->request('POST', '/stats', ['json' => $stat->toArray()]);
        $this->assertEquals(Response::HTTP_CREATED, $response->getStatusCode());
        $this->assertEquals(json_encode($stat->toArray()), $response->getContent());
    }

    public function testUpdateStat()
    {
        $stat = new Stat();
        $stat->setId(1);
        $stat->setName('Stat 1');
        $stat->setDescription('This is stat 1');

        $this->statRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($stat);

        $this->statRepository->expects($this->once())
            ->method('save')
            ->with($stat);

        $response = $this->client->request('PUT', '/stats/1', ['json' => $stat->toArray()]);
        $this->assertEquals(Response::HTTP_OK, $response->getStatusCode());
        $this->assertEquals(json_encode($stat->toArray()), $response->getContent());
    }

    public function testDeleteStat()
    {
        $stat = new Stat();
        $stat->setId(1);
        $stat->setName('Stat 1');
        $stat->setDescription('This is stat 1');

        $this->statRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($stat);

        $this->statRepository->expects($this->once())
            ->method('remove')
            ->with($stat);

        $response = $this->client->request('DELETE', '/stats/1');
        $this->assertEquals(Response::HTTP_NO_CONTENT, $response->getStatusCode());
    }
}


Note: This is a basic example and you may need to adjust it according to your actual code and requirements. Also, you should replace `App\Controller\StatController`, `App\Repository\StatRepository`, `App\Entity\Stat` with your actual controller, repository and entity classes.