<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Customer\IndexCustomerRequest;
use App\Http\Requests\Api\Customer\StoreCustomerRequest;
use App\Http\Requests\Api\Customer\UpdateCustomerRequest;
use App\Http\Resources\Customer\CustomerResource;
use App\Http\Responses\ApiResponse;
use App\Services\Customer\CustomerService;
use Illuminate\Http\JsonResponse;

class CustomerController extends Controller
{
    public function index(
        IndexCustomerRequest $request,
        CustomerService $customerService
    ): JsonResponse {
        return ApiResponse::resource(
            CustomerResource::collection($customerService->paginate($request->validated()))
        );
    }

    public function store(
        StoreCustomerRequest $request,
        CustomerService $customerService
    ): JsonResponse {
        return ApiResponse::resource(
            new CustomerResource($customerService->create($request->validated())),
            201
        );
    }

    public function show(int $customer, CustomerService $customerService): JsonResponse
    {
        return ApiResponse::resource(new CustomerResource($customerService->find($customer)));
    }

    public function update(
        UpdateCustomerRequest $request,
        int $customer,
        CustomerService $customerService
    ): JsonResponse {
        return ApiResponse::resource(
            new CustomerResource($customerService->update($customer, $request->validated()))
        );
    }

    public function destroy(int $customer, CustomerService $customerService): JsonResponse
    {
        $customerService->delete($customer);

        return ApiResponse::noContent();
    }
}
