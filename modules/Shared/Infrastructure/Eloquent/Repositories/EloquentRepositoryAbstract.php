<?php

namespace Modules\Shared\Infrastructure\Eloquent\Repositories;

use Illuminate\Support\Arr;
use Modules\Shared\Domain\Contracts\Repositories\RepositoryInterface;
use Modules\Shared\Infrastructure\Eloquent\Criteria\CriteriaInterface;
use Modules\Shared\Infrastructure\Eloquent\Exceptions\{
    MapperNotFoundException,
    EntityNotFoundException
};
use Illuminate\Database\Eloquent\Model;
use Modules\Shared\Domain\Utils\EntitiesToArray;

abstract class EloquentRepositoryAbstract implements RepositoryInterface, CriteriaInterface
{
    protected $entity;
    protected $mapper;

    public function __construct()
    {
        $this->entity = $this->checkEntity();
        $this->mapper = $this->checkMapper();
    }

    protected function checkEntity()
    {
        if (!method_exists($this, 'entity')) {
            throw new EntityNotFoundException();
        }

        return app()->make($this->entity());
    }

    protected function checkMapper()
    {
        if (!method_exists($this, 'mapper')) {
            throw new MapperNotFoundException();
        }

        return app()->make($this->mapper());
    }

    public function all()
    {
        $models = $this->entity->all();
        return (new EntitiesToArray($this->mapper->toEntities($models)))->execute();
    }

    public function get()
    {
        return $this->entity->get();
    }

    public function with($relations)
    {
        return $this->entity->with($relations);
    }

    public function findOne($id, $relations = [])
    {
        $relations = $this->resolveRelations($relations);
        $model = $this->entity->with($relations)->findOrFail($id);
        if ($model === null) {
            return null;
        }

        return $this->mapper->toEntity($model);
    }
    public function findModel(int $id): Model|null
    {
        return $this->entity->findOrFail($id);
    }
    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null)
    {
        return $this->entity->paginate($perPage, $columns, $pageName, $page);
    }

    /**
     * Gets the relations of the model in eloquent formatted array for with() method
     *
     * @param array $relations
     * @return array
     */
    public function resolveRelations($relations = [], $prefix = ''): array
    {
        try {
            if (count($relations) === 0) {
                return $relations;
            }
    
            $result = [];
            foreach ($relations as $key => $value) {
                if (is_array($value)) {
                    $nestedPrefix = $prefix ? $prefix . '.' . $value : $value;
                    $nestedArray = $this->resolveRelations($value, $nestedPrefix);
                    $result = array_merge($result, $nestedArray);
                } else {
                    $result[] = $prefix ? $prefix . '.' . $value : $value;
                }
            }
    
            return $result;
        } catch (\Throwable $th) {
            return [];
        }
    }

    /**
     * Filter models by any criteria given
     *
     * @param Criterion[] ...$criteria
     * @return EloquentRepositoryAbstract
     */
    public function withCriteria(...$criteria): EloquentRepositoryAbstract
    {
        $criteria = Arr::flatten($criteria);

        foreach ($criteria as $criterion) {
            $this->entity = $criterion->apply($this->entity);
        }

        return $this;
    }
    /**
     * Undocumented function
     *
     * @param string $date_start
     * @param string $date_end
     * @return void
     */
    public function countByDate(string $date_start, string $date_end)
    {
        return $this->entity->whereBetween('created_at', [$date_start, $date_end])->count();
    }
    /**
     * Undocumented function
     *
     * @param string $order
     * @param string $direction
     * @return void
     */
    public function orderBy($order, $direction = 'ASC')
    {
        $this->entity = $this->entity->orderBy($order, $direction);
        return $this;
    }
}
