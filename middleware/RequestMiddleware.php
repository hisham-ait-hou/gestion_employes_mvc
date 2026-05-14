<?php

class RequestMiddleware
{
    private array $allowedControllers = ['employe', 'vehicule'];
    private array $allowedActions = ['index', 'create', 'edit', 'delete'];

    public function handle(array $query): array
    {
        $controller = strtolower(trim($query['controller'] ?? 'employe'));
        $action = strtolower(trim($query['action'] ?? 'index'));
        $id = $query['id'] ?? null;

        if (!in_array($controller, $this->allowedControllers, true)) {
            throw new InvalidArgumentException('Controller non autorise.');
        }

        if (!in_array($action, $this->allowedActions, true)) {
            throw new InvalidArgumentException('Action non autorisee.');
        }

        if ($id !== null && filter_var($id, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException('Identifiant invalide.');
        }

        if (in_array($action, ['edit', 'delete'], true) && $id === null) {
            throw new InvalidArgumentException('Identifiant obligatoire pour cette action.');
        }

        return [
            'controller' => $controller,
            'action' => $action,
            'id' => $id !== null ? (int) $id : null,
        ];
    }
}
