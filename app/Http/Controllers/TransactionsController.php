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
        'shoppingx8C4eLZfkSKRtGE4O3iEQevwL95wLkU446NGjjS80a3a868g',
        'healthcare',
        'education',
        'entertainment',
        'bills',
        'other_expenses',
    ];
    // POST Request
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
    // GET Request
    public function index (Request $request) {
        $query = $request->user()->transaction();
        $type = $request->query('type');
        $category = $request->query('category');

        $categories = match ($type) {
            'income' => self::INCOME_CATEGORIES,
            'expense' => self::EXPENSE_CATEGORIES,
            default => array_merge(
                self::INCOME_CATEGORIES,
                self::EXPENSE_CATEGORIES
            ),
        };

        $validated = $request->validate([
            'type' => ['sometimes', Rule::in(['income', 'expense'])],
            'category' => ['sometimes', Rule::in($categories)],
        ]);

        if ($type !== null) {
            $query->where('type', $type);
        }
        if ($categories !== null) {
            $query->where('category', $category);
        }

        $transactions = $query->get();
        
        return response()->json([
            "transactions" => TransactionResource::collection($transactions),
        ], 200);
    }
    // GET Request
    public function show(Transactions $transaction) {
        return response()->json([
            'data' => new TransactionResource($transaction),
        ], 200);
    }
    // PUT Or PATCH Request
    public function update(Request $request, Transactions $transaction) {
        $type = $request->input('type', $transaction->type);
        $data = $request->validate([
            'title' => 'sometimes|required|string',
            'amount' => 'sometimes|numeric|gt:0',
            'type' => ['sometimes', Rule::in(['income', 'expense'])],
            'category' => ['sometimes', Rule::in(
                $type === 'income'
                    ? self::INCOME_CATEGORIES
                    : self::EXPENSE_CATEGORIES
            )],
            'description' => 'sometimes|nullable|string',
            'transaction_date' => 'sometimes|nullable|date',
        ]);
        if ($request->has('type') && !$request->has('category')) {
            $categories = $type === 'income'
                ? self::INCOME_CATEGORIES
                : self::EXPENSE_CATEGORIES;
            if (!in_array($transaction->category, $categories, true)) {
                return response()->json([
                    'message' => 'You must provide a category compatible with the new type.',
                ], 422);
            }
        }
        $transaction->update($data);
        return response()->json([
            'data' => new TransactionResource($transaction),
        ], 200);
    }
    // DELETE Request
    public function destroy (Transactions $transaction) {
        $transaction->delete();
        return response()->json([
            "message" => "Transaction deleted successfully"
        ], 200);
    }
}
