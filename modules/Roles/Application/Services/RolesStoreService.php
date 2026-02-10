<?php

namespace Modules\Roles\Application\Services;

use Modules\Roles\Domain\Contracts\Repositories\RolesRepository;
use Modules\Roles\Infrastructure\Http\Requests\RolesStoreRequest;
use Modules\Roles\Domain\Entities\RolesEntity;
use Modules\Roles\Infrastructure\Eloquent\Mappers\RolesMapper;

class RolesStoreService
{
    public function __construct(private RolesRepository $repository) {}

    public function execute(RolesStoreRequest $request): array
    {

        $data = $request->validated();

        $slug = $this->generateSlug($data['displayName']);

        $entity = new RolesEntity(
            name: $slug,
            displayName: $data['displayName'],
            description: $data['description'] ?? null,
            guardName: $data['guard_name'],
            type: $data['type'],
            permissions: $data['permissions'],
        );

        $data = RolesMapper::toFillableArray($entity);
        $data['permissions'] = $request->validated()['permissions'];

        $savedEntity = $this->repository->create($data);
        return $savedEntity->toArray();
    }

    /**
     * Generar slug a partir del display_name
     * Ejemplo: "Super Administrator" -> "super-administrator"
     */
    private function generateSlug(string $displayName): string
    {
        return strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $displayName), '-'));
    }
}
