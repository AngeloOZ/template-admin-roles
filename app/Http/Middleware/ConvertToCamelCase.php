<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConvertToCamelCase
{
    /**
     * Handle an incoming request.
     *
     * @param \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Solo procesar respuestas JSON de API
        if ($this->isJsonResponse($response)) {
            $data = json_decode($response->getContent(), true);
            $camelCaseData = $this->convertToCamelCase($data);
            $response->setContent(json_encode($camelCaseData));
        }

        return $response;
    }

    /**
     * Verificar si la respuesta es JSON
     */
    private function isJsonResponse(Response $response): bool
    {
        $contentType = $response->headers->get('Content-Type', '');
        return strpos($contentType, 'application/json') !== false && $response->getStatusCode() < 400;
    }

    /**
     * Convertir todas las claves de snake_case a camelCase recursivamente
     */
    private function convertToCamelCase($data)
    {
        if (is_array($data)) {
            $result = [];
            foreach ($data as $key => $value) {
                $newKey = $this->snakeToCamel($key);
                $result[$newKey] = $this->convertToCamelCase($value);
            }
            return $result;
        }

        return $data;
    }

    /**
     * Convertir una cadena de snake_case a camelCase
     * 
     * @example 'user_type' → 'userType'
     * @example 'first_name' → 'firstName'
     */
    private function snakeToCamel(string $string): string
    {
        // No convertir si contiene caracteres especiales o es un UUID
        if (strpos($string, '-') !== false || strlen($string) > 50) {
            return $string;
        }

        return lcfirst(str_replace('_', '', ucwords($string, '_')));
    }
}
