<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Customer::class, 'customer');
    }

    public function index(Request $request): View
    {
        $query = Customer::query();

        if ($request->filled('name')) {
            $query->where('company_name', 'like', '%'.$request->string('name').'%');
        }

        if ($request->filled('email')) {
            $query->where('email', 'like', '%'.$request->string('email').'%');
        }

        if ($request->filled('pic')) {
            $query->where('pic_name', 'like', '%'.$request->string('pic').'%');
        }

        $customers = $query->orderBy('company_name')->paginate(15)->withQueryString();

        return view('customers.index', [
            'customers' => $customers,
            'filters' => $request->only(['name', 'email', 'pic']),
        ]);
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:200'],
            'pic_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:customers,email'],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer = Customer::create($validated);
        ActivityLogger::log($request->user(), 'created', 'customer', $customer->id, $customer->only([
            'company_name',
            'pic_name',
            'email',
            'phone',
        ]), $customer->getActivitySubjectName());

        return redirect()->route('customers.show', $customer)->with('status', 'Customer created.');
    }

    public function show(Customer $customer): View
    {
        $customer->load(['leads.assignee', 'quotations']);

        return view('customers.show', [
            'customer' => $customer,
        ]);
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', [
            'customer' => $customer,
        ]);
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'company_name' => ['required', 'string', 'max:200'],
            'pic_name' => ['required', 'string', 'max:150'],
            'phone' => ['required', 'string', 'max:50'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:150', 'unique:customers,email,'.$customer->id],
            'address' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $customer->update($validated);
        ActivityLogger::log($request->user(), 'updated', 'customer', $customer->id, $customer->only([
            'company_name',
            'pic_name',
            'email',
            'phone',
        ]), $customer->getActivitySubjectName());

        return redirect()->route('customers.show', $customer)->with('status', 'Customer updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        ActivityLogger::log(request()->user(), 'deleted', 'customer', $customer->id, $customer->only([
            'company_name',
            'pic_name',
            'email',
            'phone',
        ]), $customer->getActivitySubjectName());
        $customer->delete();

        return redirect()->route('customers.index')->with('status', 'Customer deleted.');
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', Customer::class);

        $filename = 'customers-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['company_name', 'pic_name', 'phone', 'email', 'address', 'notes']);

            Customer::query()->orderBy('company_name')->chunk(200, function ($chunk) use ($handle): void {
                foreach ($chunk as $c) {
                    fputcsv($handle, [
                        $c->company_name,
                        $c->pic_name,
                        $c->phone,
                        $c->email,
                        $c->address,
                        $c->notes,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorize('create', Customer::class);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $validated['file'];
        $imported = 0;
        $updated = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $data = $this->mapCustomerRow($header, $row);
                $existing = Customer::query()->where('email', $data['email'] ?? '')->first();
                if ($existing) {
                    $existing->update($data);
                    $updated++;
                } else {
                    Customer::create($data);
                    $imported++;
                }
            }
            fclose($handle);
        }

        return redirect()->route('customers.index')->with('status', 'Import selesai. Baru: '.$imported.' • Update: '.$updated);
    }

    private function mapCustomerRow(array $header, array $row): array
    {
        $map = array_change_key_case(array_combine($header, $row) ?: [], CASE_LOWER);
        return [
            'company_name' => $map['company_name'] ?? ($map['name'] ?? ''),
            'pic_name' => $map['pic_name'] ?? ($map['pic'] ?? ''),
            'phone' => $map['phone'] ?? '',
            'email' => $map['email'] ?? '',
            'address' => $map['address'] ?? '',
            'notes' => $map['notes'] ?? null,
        ];
    }
}
