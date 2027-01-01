<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Pterodactyl\Services\Nests\NestCreationService;
use Pterodactyl\Contracts\Repository\NestRepositoryInterface;

class NestSeeder extends Seeder
{
    /**
     * @var NestCreationService
     */
    private $creationService;

    /**
     * @var NestRepositoryInterface
     */
    private $repository;

    /**
     * NestSeeder constructor.
     */
    public function __construct(
        NestCreationService $creationService,
        NestRepositoryInterface $repository,
    ) {
        $this->creationService = $creationService;
        $this->repository = $repository;
    }

    /**
     * Run the seeder to add missing nests to the Panel.
     */
    public function run()
    {
        $items = $this->repository->findWhere([
            'author' => 'support@pterodactyl.io',
        ])->keyBy('name')->toArray();

        $this->createNodeJsNest(data_get($items, 'Node.js'));
    }

    /**
     * Create the Node.js nest to be used later on.
     */
    private function createNodeJsNest(?array $nest = null): void
    {
        if (is_null($nest)) {
            $this->creationService->handle([
                'name' => 'Node.js',
                'description' => 'Node.js - generic JavaScript/Node.js applications.',
            ], 'support@pterodactyl.io');
        }
    }
}