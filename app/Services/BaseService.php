<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Store;
use App\Validation\InputValidator;
use RuntimeException;

abstract class BaseService
{
    protected Store $store;
    protected InputValidator $validator;

    public function __construct(?Store $store = null)
    {
        $this->store = $store ?? new Store();
        $this->validator = new InputValidator();
    }

    protected function fail(string $message, int $status = 422): never
    {
        throw new RuntimeException($message, $status);
    }

    protected function profile(array $input): array
    {
        return $this->validator->profile($input);
    }

    protected function password(string $password): string
    {
        return $this->validator->password($password);
    }

    protected function checkDate(string $date): void
    {
        $this->validator->checkDate($date);
    }
}
