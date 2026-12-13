<?php

namespace App\Http\Controllers;

use App\Models\RepairJob;
use App\Models\Vehicle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RepairJobController extends Controller
{
    private const STATUSES = [
        'booked' => 'Booked',
        'in_progress' => 'In progress',
        'completed' => 'Completed',
    ];

    public function index(Request $request): View
    {
        $status = $request->query('status');
        $sort = $request->query('sort') === 'latest' ? 'latest' : 'earliest';
        $direction = $sort === 'latest' ? 'desc' : 'asc';

        $query = RepairJob::with('vehicle');

        if (in_array($status, array_keys(self::STATUSES), true)) {
            $query->where('status', $status);
        } else {
            $status = '';
        }

        return view('repair-jobs.index', [
            'jobs' => $query->orderBy('scheduled_date', $direction)->orderBy('id')->get(),
            'statuses' => self::STATUSES,
            'status' => $status,
            'sort' => $sort,
        ]);
    }

    public function create(): View
    {
        return view('repair-jobs.create', [
            'vehicles' => Vehicle::orderBy('registration')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        RepairJob::create($request->validate($this->bookingRules()));

        return redirect()
            ->route('repair-jobs.index')
            ->with('success', 'Repair job booked successfully.');
    }

    public function show(RepairJob $repairJob): View
    {
        $repairJob->load(['vehicle', 'workItems']);

        return view('repair-jobs.show', [
            'job' => $repairJob,
            'estimatedTotalInCents' => $repairJob->workItems->sum(
                fn ($item) => $item->lineTotalInCents()
            ),
        ]);
    }
    public function edit(RepairJob $repairJob): View
    {
        return view('repair-jobs.edit', [
            'job' => $repairJob,
            'vehicles' => Vehicle::orderBy('registration')->get(),
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, RepairJob $repairJob): RedirectResponse
    {
        $validated = $request->validate([
            ...$this->bookingRules(),
            'status' => ['required', 'in:' . implode(',', array_keys(self::STATUSES))],
        ]);

        $repairJob->status = $validated['status'];
        unset($validated['status']);
        $repairJob->fill($validated)->save();

        return redirect()
            ->route('repair-jobs.show', $repairJob)
            ->with('success', 'Repair job updated successfully.');
    }

    public function destroy(RepairJob $repairJob): RedirectResponse
    {
        $repairJob->delete();

        return redirect()
            ->route('repair-jobs.index')
            ->with('success', 'Repair job deleted successfully.');
    }

    public function storeWorkItem(Request $request, RepairJob $repairJob): RedirectResponse
    {
        $validated = $request->validate([
            'description' => ['required', 'string', 'max:150'],
            'labour_hours' => ['required', 'numeric', 'decimal:0,2', 'between:0,9999.99'],
            'hourly_rate' => ['required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
            'parts_cost' => ['required', 'numeric', 'decimal:0,2', 'between:0,999999.99'],
        ]);

        $repairJob->workItems()->create($validated);

        return redirect()
            ->route('repair-jobs.show', $repairJob)
            ->with('success', 'Work item added successfully.');
    }

    private function bookingRules(): array
    {
        return [
            'vehicle_id' => ['required', 'integer', 'exists:vehicles,id'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'scheduled_date' => ['required', 'date_format:Y-m-d'],
        ];
    }
}
