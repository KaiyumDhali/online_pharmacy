<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

/** Admin report of the people who signed up through the public registration link. */
class CustomerRegistrationReportController extends Controller
{
    public function index(Request $request)
    {
        $filters = $this->filters($request);

        return view('pages.customer-portal.report', [
            'customers' => $this->query($filters)->paginate(50)->withQueryString(),
            'filters' => $filters,
        ]);
    }

    public function export(Request $request)
    {
        $query = $this->query($this->filters($request));

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // lets Excel read Bangla text
            fputcsv($out, ['Name', 'Pharmacy Name', 'Phone', 'Email', 'Registered At', 'Last Login']);

            foreach ($query->cursor() as $c) {
                fputcsv($out, array_map([$this, 'safeCell'], [
                    $c->name,
                    $c->pharmacy_name,
                    $c->phone,
                    $c->email,
                    optional($c->created_at)->format('Y-m-d H:i'),
                    optional($c->last_login_at)->format('Y-m-d H:i'),
                ]));
            }
            fclose($out);
        }, 'registered-customers-' . now()->format('Y-m-d') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    private function filters(Request $request): array
    {
        return $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);
    }

    private function query(array $filters)
    {
        return User::role('customer')
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(function ($q) use ($search) {
                    foreach (['name', 'pharmacy_name', 'phone', 'email'] as $column) {
                        $q->orWhere($column, 'like', "%{$search}%");
                    }
                });
            })
            ->when($filters['from'] ?? null, fn ($q, $from) => $q->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($q, $to) => $q->whereDate('created_at', '<=', $to))
            ->latest('id');
    }

    /** Stops public input from being run as a spreadsheet formula. */
    private function safeCell($value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
