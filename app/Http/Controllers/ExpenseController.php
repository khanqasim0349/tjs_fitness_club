<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreExpenseRequest;
use App\Http\Requests\FilterExpenseRequest;
use App\Models\Expense;
use Illuminate\Support\Facades\Log;

class ExpenseController extends Controller
{
    public function index(FilterExpenseRequest $request)
    {
        try {
            $query = Expense::query();

            // Apply filters
            if ($request->filled('type')) {
                $query->where('type', $request->type);
            }

            if ($request->filled('date')) {
                $query->whereDate('expense_date', $request->date);
            }

            $expenses = $query->orderBy('expense_date', 'desc')->paginate(10);

            Log::info('Expenses fetched successfully.', [
                'filters' => $request->validated(),
                'count' => $expenses->count(),
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Expenses fetched successfully.',
                'data' => $expenses,
            ], 200);
        } catch (\Exception $e) {
            Log::error('Error fetching expenses: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to fetch expenses.',
            ], 500);
        }
    }

    public function store(StoreExpenseRequest $request)
    {
        try {
            $validated = $request->validated();

            $expense = Expense::create($validated);

            Log::info('New expense added successfully.', [
                'expense_id' => $expense->id,
                'data' => $validated,
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Expense added successfully!',
                'data' => $expense,
            ], 201);
        } catch (\Exception $e) {
            Log::error('Error adding expense: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Failed to add expense.',
            ], 500);
        }
    }
    public function showList()
    {
        $expenses = Expense::orderBy('expense_date', 'desc')->paginate(10);
        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function storeBlade(StoreExpenseRequest $request)
    {
        try {
            $expense = \App\Models\Expense::create($request->validated());
            Log::info('Expense added from web', ['id' => $expense->id]);
            return redirect()->route('expenses.index')->with('success', 'Expense added successfully!');
        } catch (\Exception $e) {
            Log::error('Error adding expense from web: ' . $e->getMessage());
            return back()->withErrors('Failed to add expense. Please try again.');
        }
    }

    // Show the edit form
    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }


    // Update the expense
    public function update(StoreExpenseRequest $request, Expense $expense)
    {
        $expense->update($request->validated());

        return redirect()->route('expenses.index')->with('success', 'Expense updated successfully.');
    }

    // Delete the expense
    public function destroy(Expense $expense)
    {
        $expense->delete();

        return redirect()->route('expenses.index')->with('success', 'Expense deleted successfully.');
    }
}
