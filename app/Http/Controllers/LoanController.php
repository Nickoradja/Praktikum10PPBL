<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Loan;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    // GET /api/loans - peminjaman milik user yang login
    public function index(Request $request)
    {
        $loans = $request->user()->loans()->with('book')->latest()->get();

        return response()->json($loans);
    }

    // POST /api/loans - tambah peminjaman
    public function store(StoreLoanRequest $request)
    {
        // user_id otomatis diisi dari user yang login
        $loan = $request->user()->loans()->create($request->validated());

        return response()->json($loan->load('book'), 201);
    }

    // GET /api/loans/{id} - satu peminjaman
    public function show($id)
    {
        return response()->json($this->findLoan($id)->load('book'));
    }

    // PATCH /api/loans/{id} - ubah (hanya milik sendiri)
    public function update(UpdateLoanRequest $request, $id)
    {
        $loan = $this->findOwnedLoan($request, $id);
        $loan->update($request->validated());

        return response()->json($loan->load('book'));
    }

    // DELETE /api/loans/{id} - hapus (hanya milik sendiri)
    public function destroy(Request $request, $id)
    {
        $this->findOwnedLoan($request, $id)->delete();

        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }

    // Cari peminjaman, kalau tidak ada kirim 404
    private function findLoan($id)
    {
        $loan = Loan::find($id);

        if (! $loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        return $loan;
    }

    // Hanya pemilik yang boleh lanjut, selain itu 403
    private function findOwnedLoan(Request $request, $id)
    {
        $loan = $this->findLoan($id);

        if ($loan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah peminjaman ini');
        }

        return $loan;
    }
}