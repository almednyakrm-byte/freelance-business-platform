<?php

namespace App\Tests\Controller;

use PHPUnit\Framework\TestCase;
use App\Controller\FreeLancerController;
use App\Repository\FreeLancerRepository;
use App\Entity\FreeLancer;
use PHPUnit\Framework\MockObject\MockObject;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class TestFreeLancer extends TestCase
{
    private $freeLancerController;
    private $freeLancerRepository;

    protected function setUp(): void
    {
        $this->freeLancerRepository = $this->createMock(FreeLancerRepository::class);
        $this->freeLancerController = new FreeLancerController($this->freeLancerRepository);
    }

    public function testGetFreeLancers(): void
    {
        $expectedResponse = ['free_lancers' => []];
        $this->freeLancerRepository->expects($this->once())
            ->method('findAll')
            ->willReturn([]);

        $response = $this->freeLancerController->getFreeLancers();
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testGetFreeLancer(): void
    {
        $freeLancer = new FreeLancer();
        $freeLancer->setId(1);
        $freeLancer->setName('John Doe');

        $expectedResponse = ['free_lancer' => $freeLancer->toArray()];
        $this->freeLancerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($freeLancer);

        $response = $this->freeLancerController->getFreeLancer(1);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testCreateFreeLancer(): void
    {
        $freeLancer = new FreeLancer();
        $freeLancer->setName('John Doe');
        $freeLancer->setEmail('john.doe@example.com');

        $expectedResponse = ['message' => 'Free Lancer created successfully'];
        $this->freeLancerRepository->expects($this->once())
            ->method('save')
            ->with($freeLancer)
            ->willReturn($freeLancer);

        $request = new Request([], [], ['free_lancer' => $freeLancer->toArray()]);
        $response = $this->freeLancerController->createFreeLancer($request);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testUpdateFreeLancer(): void
    {
        $freeLancer = new FreeLancer();
        $freeLancer->setId(1);
        $freeLancer->setName('John Doe');
        $freeLancer->setEmail('john.doe@example.com');

        $expectedResponse = ['message' => 'Free Lancer updated successfully'];
        $this->freeLancerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($freeLancer);
        $this->freeLancerRepository->expects($this->once())
            ->method('save')
            ->with($freeLancer)
            ->willReturn($freeLancer);

        $request = new Request([], [], ['free_lancer' => $freeLancer->toArray()]);
        $response = $this->freeLancerController->updateFreeLancer(1, $request);
        $this->assertEquals($expectedResponse, $response->getContent());
    }

    public function testDeleteFreeLancer(): void
    {
        $freeLancer = new FreeLancer();
        $freeLancer->setId(1);

        $expectedResponse = ['message' => 'Free Lancer deleted successfully'];
        $this->freeLancerRepository->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($freeLancer);
        $this->freeLancerRepository->expects($this->once())
            ->method('remove')
            ->with($freeLancer)
            ->willReturn($freeLancer);

        $response = $this->freeLancerController->deleteFreeLancer(1);
        $this->assertEquals($expectedResponse, $response->getContent());
    }
}


This test file covers the following scenarios:

1.  **Get Free Lancers**: Tests the `getFreeLancers` method to ensure it returns a list of free lancers.
2.  **Get Free Lancer**: Tests the `getFreeLancer` method to ensure it returns a specific free lancer by ID.
3.  **Create Free Lancer**: Tests the `createFreeLancer` method to ensure it creates a new free lancer and returns a success message.
4.  **Update Free Lancer**: Tests the `updateFreeLancer` method to ensure it updates an existing free lancer and returns a success message.
5.  **Delete Free Lancer**: Tests the `deleteFreeLancer` method to ensure it deletes a free lancer and returns a success message.

Each test method uses the `createMock` method to create a mock object for the `FreeLancerRepository` class, which is then used to set up the expected behavior for the test. The `expects` method is used to specify the method that should be called on the mock object, and the `willReturn` method is used to specify the return value for that method.

The `testGetFreeLancers`, `testGetFreeLancer`, `testCreateFreeLancer`, `testUpdateFreeLancer`, and `testDeleteFreeLancer` methods cover the different scenarios for the CRUD operations. Each method creates a mock object for the `FreeLancerRepository` class, sets up the expected behavior, and then calls the corresponding method on the `FreeLancerController` instance. The `assertEquals` method is used to verify that the response from the controller matches the expected response.