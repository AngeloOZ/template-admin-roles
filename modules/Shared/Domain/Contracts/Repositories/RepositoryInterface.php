<?php

namespace Modules\Shared\Domain\Contracts\Repositories;

interface RepositoryInterface
{
    /**
     * Retorna el mapper asociado
     */
    public function mapper();

    /**
     * Retorna la entidad asociada
     */
    public function entity();

    /**
     * Obtiene todos los registros
     */
    public function all();

    /**
     * Obtiene los resultados de la consulta
     */
    public function get();

    /**
     * Carga relaciones
     */
    public function with($relations);

    /**
     * Busca un registro por ID
     */
    public function findOne($id, $relations = []);

    /**
     * Paginación
     */
    public function paginate($perPage = null, $columns = ['*'], $pageName = 'page', $page = null);
}
