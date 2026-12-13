<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DirectoryController extends Controller
{
    public function customers(Request $request): View
    {
        $q = $this->keyword($request);
        $statuses = Customer::STATUSES;
        $status = $request->string('status')->toString();
        $status = isset($statuses[$status]) ? $status : '';

        $customers = Customer::with('owner')
            ->when($q !== '', fn ($query) => $query->whereAny(['company', 'name', 'email'], 'like', "%{$q}%"))
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('contacted_at')->orderBy('id')
            ->paginate(8)->appends(compact('q', 'status'));

        return view('customers', compact('customers', 'q', 'statuses', 'status'));
    }

    public function accounts(Request $request): View
    {
        $q = $this->keyword($request);
        $accounts = User::withCount('customers')
            ->when($q !== '', fn ($query) => $query->whereAny(['name', 'email', 'department'], 'like', "%{$q}%"))
            ->orderBy('id')->paginate(8)->appends(compact('q'));

        return view('accounts', compact('accounts', 'q'));
    }

    private function keyword(Request $request): string
    {
        return $request->string('q')->trim()->limit(80, '')->toString();
    }
}
