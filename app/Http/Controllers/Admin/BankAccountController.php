<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Services\AdminTableSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BankAccountController extends Controller
{
    public function index(AdminTableSearch $search)
    {
        $bankAccounts = $search->paginate(BankAccount::query(), function (Builder $matches) use ($search) {
            $search->whereText($matches, 'bank_name', 'account_number', 'account_holder_name');

            $active = match (strtolower($search->term)) {
                'aktif' => true,
                'nonaktif', 'non-aktif', 'tidak aktif' => false,
                default => null,
            };

            if ($active !== null) {
                $matches->orWhere('is_active', $active);
            }
        });

        return view('admin.bank-accounts.index', compact('bankAccounts', 'search'));
    }

    public function create()
    {
        return view('admin.bank-accounts.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateAccount($request);

        BankAccount::create($validated);

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $bankAccount = BankAccount::findOrFail($id);

        return view('admin.bank-accounts.edit', compact('bankAccount'));
    }

    public function update(Request $request, $id)
    {
        $bankAccount = BankAccount::findOrFail($id);

        $validated = $this->validateAccount($request, $bankAccount);

        $bankAccount->update($validated);

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $deleted = DB::transaction(function () use ($id) {
            $bankAccount = BankAccount::lockForUpdate()->findOrFail($id);

            if ($bankAccount->payments()->exists()) {
                return false;
            }

            return $bankAccount->delete();
        });

        if (!$deleted) {
            return back()->with('error', 'Rekening sudah digunakan dan tidak dapat dihapus.');
        }

        return redirect()
            ->route('admin.bank-accounts.index')
            ->with('success', 'Rekening bank berhasil dihapus.');
    }

    private function validateAccount(Request $request, ?BankAccount $bankAccount = null): array
    {
        $bankName = $request->input('bank_name');
        $uniqueNumber = Rule::unique('bank_accounts', 'account_number')
            ->where('bank_name', is_string($bankName) ? $bankName : '');

        if ($bankAccount) {
            $uniqueNumber->ignore($bankAccount);
        }

        return $request->validate([
            'bank_name' => 'required|string|max:255',
            'account_number' => ['required', 'string', 'max:255', $uniqueNumber],
            'account_holder_name' => 'required|string|max:255',
            'is_active' => 'required|boolean',
        ], [
            'account_number.unique' => 'Nomor rekening ini sudah terdaftar di bank yang sama.',
        ]);
    }
}
