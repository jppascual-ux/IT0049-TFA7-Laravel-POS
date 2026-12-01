<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCustomerRequest;
use App\Http\Requests\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Customer Accounts: list, create and edit (TFA7).
 */
class CustomerController extends Controller
{
    /**
     * GET /customers
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $customers = Customer::query()
            ->search($search)
            ->orderBy('full_name')
            ->paginate(10)
            ->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    /**
     * GET /customers/create — the empty form.
     */
    public function create(): View
    {
        return view('customers.create', ['customer' => new Customer]);
    }

    /**
     * POST /customers — StoreCustomerRequest validates first. On failure
     * Laravel redirects back with $errors and the old() input automatically.
     */
    public function store(StoreCustomerRequest $request): RedirectResponse
    {
        Customer::create($request->validated());

        return redirect()->route('customers.index')->with('status', 'Customer added.');
    }

    /**
     * GET /customers/{customer}/edit — the form, pre-filled.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * PUT /customers/{customer} — validate, then save the changes.
     */
    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.index')->with('status', 'Changes saved.');
    }
}
