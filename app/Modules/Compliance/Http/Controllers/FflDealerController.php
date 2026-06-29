<?php

namespace App\Modules\Compliance\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Compliance\Models\FflDealer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FflDealerController extends Controller
{
    /** Column order shared by the DataTable markup and the server-side processor. */
    private const COLUMNS = [
        'license_number', 'business_name', 'owner_name', 'license_type',
        'city', 'state', 'status', 'expiration_date',
    ];

    public function index(): View
    {
        return view('compliance::ffl-dealers.index');
    }

    /**
     * jQuery DataTables server-side processing endpoint. Handles global search,
     * per-column search, ordering, and paging entirely in SQL.
     */
    public function data(Request $request): JsonResponse
    {
        $query = FflDealer::query();
        $recordsTotal = (clone $query)->count();

        // Global search across all searchable columns.
        if (filled($search = $request->input('search.value'))) {
            $query->where(function ($q) use ($search) {
                foreach (self::COLUMNS as $col) {
                    $q->orWhere($col, 'like', "%{$search}%");
                }
            });
        }

        // Per-column search (the filter inputs in the table footer).
        foreach ((array) $request->input('columns', []) as $i => $column) {
            $value = $column['search']['value'] ?? null;
            $name = self::COLUMNS[$i] ?? null;
            if ($name && filled($value)) {
                $query->where($name, 'like', "%{$value}%");
            }
        }

        $recordsFiltered = (clone $query)->count();

        // Ordering (whitelisted by the COLUMNS map).
        $order = $request->input('order.0');
        if ($order !== null && isset(self::COLUMNS[(int) $order['column']])) {
            $direction = ($order['dir'] ?? 'asc') === 'desc' ? 'desc' : 'asc';
            $query->orderBy(self::COLUMNS[(int) $order['column']], $direction);
        } else {
            $query->orderBy('business_name');
        }

        // Paging.
        $length = (int) $request->input('length', 10);
        if ($length > 0) {
            $query->offset((int) $request->input('start', 0))->limit($length);
        }

        $data = $query->get()->map(fn (FflDealer $d) => [
            'license_number' => $d->license_number,
            'business_name' => $d->business_name,
            'owner_name' => $d->owner_name,
            'license_type' => $d->license_type,
            'city' => $d->city,
            'state' => $d->state,
            'status' => $d->status,
            'expiration_date' => $d->expiration_date->format('Y-m-d'),
            'actions' => route('compliance.ffl-dealers.edit', $d),
        ]);

        return response()->json([
            'draw' => (int) $request->input('draw'),
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => $data,
        ]);
    }

    public function create(): View
    {
        return view('compliance::ffl-dealers.form', $this->formData(new FflDealer));
    }

    public function store(Request $request): RedirectResponse
    {
        $dealer = FflDealer::create($this->validateDealer($request));

        return redirect()
            ->route('compliance.ffl-dealers.index')
            ->with('success', "FFL dealer {$dealer->business_name} created.");
    }

    public function edit(FflDealer $fflDealer): View
    {
        return view('compliance::ffl-dealers.form', $this->formData($fflDealer));
    }

    public function update(Request $request, FflDealer $fflDealer): RedirectResponse
    {
        $fflDealer->update($this->validateDealer($request, $fflDealer));

        return redirect()
            ->route('compliance.ffl-dealers.index')
            ->with('success', "FFL dealer {$fflDealer->business_name} updated.");
    }

    /** @return array<string,mixed> */
    private function validateDealer(Request $request, ?FflDealer $dealer = null): array
    {
        $data = $request->validate([
            'license_number' => ['required', 'string', 'max:40', Rule::unique('ffl_dealers')->ignore($dealer)],
            'business_name' => ['required', 'string', 'max:255'],
            'owner_name' => ['required', 'string', 'max:255'],
            'license_type' => ['required', Rule::in(FflDealer::LICENSE_TYPES)],
            'phone' => ['nullable', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'size:2'],
            'status' => ['required', Rule::in(FflDealer::STATUSES)],
            'expiration_date' => ['required', 'date'],
            'premises_check' => ['nullable', 'boolean'],
        ]);

        $data['premises_check'] = $request->boolean('premises_check');

        return $data;
    }

    /** @return array<string,mixed> */
    private function formData(FflDealer $dealer): array
    {
        return [
            'dealer' => $dealer,
            'licenseTypeOptions' => array_combine(FflDealer::LICENSE_TYPES, FflDealer::LICENSE_TYPES),
            'statuses' => FflDealer::STATUSES,
        ];
    }
}
