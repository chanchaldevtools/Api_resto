<?php

namespace App\Services\Customer;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class CustomerService
{
    public function paginate(array $filters): LengthAwarePaginator
    {
        return Customer::query()
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->search($search);
            })
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();
    }

    public function create(array $attributes): Customer
    {
        return Customer::query()->create($attributes);
    }

    public function update(int $id, array $attributes): Customer
    {
        $customer = Customer::query()->findOrFail($id);
        $customer->update($attributes);

        return $customer->refresh();
    }

    public function find(int $id): Customer
    {
        return Customer::query()->findOrFail($id);
    }

    public function delete(int $id): void
    {
        Customer::query()->findOrFail($id)->delete();
    }
}
