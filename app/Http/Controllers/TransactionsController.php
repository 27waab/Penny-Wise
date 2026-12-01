<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\Transactions;
use App\Http\Resources\TransactionResource;

class TransactionsController extends Controller {
    private const INCOME_CATEGORIES = [
        'salary',
        'freelance',
        'business',
        'investments',
        'gifts',
        'other_income',
    ];
    private const EXPENSE_CATEGORIES = [
        'food',
        'transportation',
        'housing',
        'shopping',
        'healthcare',
        'education',
        'entertainment',
        'bills',
        'other_expenses',
    ];
    public function store (Request $request) {
        $data = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric|gt:0',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', Rule::in(
                $request->input('type') === 'income'
                ? self::INCOME_CATEGORIES
                : self::EXPENSE_CATEGORIES
            )],
            'description' => 'nullable|string',
            'transaction_date' => 'nullable|date',
        ]);
        $transaction = $request -> user() -> transaction() -> create($data);
        return response () -> json([
            'transaction' => new TransactionResource($transaction),
        ], 201);
    }
    public function index (Request $request) {
        $transactions = $request->user()->transaction;
        return response()->json([
            "transactions" => TransactionResource::collection($transactions),
        ], 200);
    }
    public function show(Transactions $transaction) {
        return response()->json([
            'data' => new TransactionResource($transaction),
        ], 200);
    }
    public function update (Request $request, Transactions $transaction) {
        $data = $request->validate([
            'title' => 'required|string',
            'amount' => 'required|numeric|gt:0',
            'type' => ['required', Rule::in(['income', 'expense'])],
            'category' => ['required', Rule::in(
                $request->input('type') === 'income'
                ? self::INCOME_CATEGORIES
                : self::EXPENSE_CATEGORIES
            )],
            'description' => 'nullable|string',
            'transaction_date' => 'nullable|date',
        ]);
        $transaction->update($data);
        return response()->json([
            "data" => new TransactionResource($transaction),
        ], 200);
    }
    public function destroy (Transactions $transaction) {
        $transaction->delete();
        return response()->json([
            "message" => "Transaction deleted successfully"
        ], 200);
    }
}
