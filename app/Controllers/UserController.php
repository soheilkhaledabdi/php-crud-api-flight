<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Actions\Users\Create;
use App\Actions\Users\Delete;
use App\Actions\Users\GetAll;
use App\Actions\Users\Show;
use App\Actions\Users\Update;
use App\Exceptions\ValidationException;
use App\Traits\ApiResponse;
use Flight;
use GeekGroveOfficial\PhpSmartValidator\Validator\Validator;

class UserController
{
    use ApiResponse;

    private const CREATE_RULES = [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150'],
    ];

    private const UPDATE_RULES = [
        'name' => ['required', 'string', 'max:100'],
        'email' => ['required', 'email', 'max:150'],
    ];

    private const PATCH_RULES = [
        'name' => ['string', 'max:100'],
        'email' => ['email', 'max:150'],
    ];

    private const PASSWORD_RULES = ['string', 'max:255'];

    public function index(): void
    {
        $query = Flight::request()->query;
        $page = (int) ($query->page ?? 1);
        $perPage = (int) ($query->per_page ?? 15);
        $search = isset($query->search) ? (string) $query->search : null;

        $result = GetAll::execute($page, $perPage, $search);

        $this->success($result['data'], getMessage('users_list'), 200, $result['meta']);
    }

    public function store(): void
    {
        $request = Flight::request()->data->getData();
        $this->validate($request, $this->rulesWithOptionalPassword(self::CREATE_RULES, $request));

        $user = Create::execute($request);
        $this->success($user, getMessage('users_created'), 201);
    }

    public function show(string $id): void
    {
        $user = Show::execute((int) $id);
        $this->success($user, getMessage('users_found'));
    }

    public function update(string $id): void
    {
        $request = Flight::request()->data->getData();
        $this->validate($request, $this->rulesWithOptionalPassword(self::UPDATE_RULES, $request));

        $user = Update::execute((int) $id, $request, false);
        $this->success($user, getMessage('users_updated'));
    }

    public function patch(string $id): void
    {
        $request = Flight::request()->data->getData();

        if ($request === []) {
            throw new ValidationException(getMessage('invalid_input'), ['body' => ['At least one field is required.']]);
        }

        $rules = array_intersect_key(self::PATCH_RULES, $request);
        $this->validate($request, $this->rulesWithOptionalPassword($rules, $request));

        $user = Update::execute((int) $id, $request, true);
        $this->success($user, getMessage('users_updated'));
    }

    public function delete(string $id): void
    {
        Delete::execute((int) $id);
        $this->success([], getMessage('users_deleted'));
    }

    /**
     * @param array<string, list<string>> $rules
     * @param array<string, mixed> $request
     * @return array<string, list<string>>
     */
    private function rulesWithOptionalPassword(array $rules, array $request): array
    {
        if (array_key_exists('password', $request) && $request['password'] !== null && $request['password'] !== '') {
            $rules['password'] = self::PASSWORD_RULES;
        }

        return $rules;
    }

    /**
     * @param array<string, mixed> $request
     * @param array<string, list<string>> $rules
     */
    private function validate(array $request, array $rules): void
    {
        $validator = new Validator($request, $rules);

        if (! $validator->validate()) {
            throw new ValidationException(getMessage('invalid_input'), $validator->errors());
        }
    }
}
