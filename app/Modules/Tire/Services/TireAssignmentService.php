<?php

declare(strict_types=1);

namespace App\Modules\Tire\Services;

use App\Modules\Tire\Models\TireAssignmentsModel;
use CodeIgniter\Database\BaseConnection;

/**
 * Service facade for the tire assignment workflow.
 * Assignment queries and workflow operations are implemented by the model;
 * this facade preserves the existing service API for controllers and callers.
 */
class TireAssignmentService
{
    private TireAssignmentsModel $model;

    public function __construct(?BaseConnection $db = null, ?callable $permissionChecker = null, ?callable $currentUserIdResolver = null)
    {
        $this->model = new TireAssignmentsModel($db, $permissionChecker, $currentUserIdResolver);
    }

    /** Pass the operation and its arguments to the model and return its result. */
    public function __call(string $name, array $arguments): mixed
    {
        if (! is_callable([$this->model, $name])) {
            throw new \BadMethodCallException(sprintf('Unknown tire assignment operation: %s', $name));
        }

        return $this->model->{$name}(...$arguments);
    }
}
