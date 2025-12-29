<?php

namespace App\Http\Controllers;

use App\Models\Boardgame;
use App\Models\Borrowing;
use App\Models\Inventory;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowingController extends Controller
{

    // List borrowings page
    public function index()
    {
        $user = Auth::user();

        if ($user && optional($user->userType)->user_type === 'Admin') {
            // Admin sees all borrowings, newest first
            $borrowings = Borrowing::with(['user', 'approver', 'inventory.boardgame'])
                            ->orderByDesc('id')
                            ->get();
        } else {
            // Member sees only their borrowings, newest first
            $borrowings = Borrowing::with('inventory.boardgame')
                            ->where('user_id', $user->id)
                            ->orderByDesc('id')
                            ->get();
        }

        return view('borrowings.index', compact('borrowings'));
    }

    // Show borrowing details
    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'approver', 'inventory.boardgame']);
        return view('borrowings.show', compact('borrowing'));
    }

    // Edit borrowing (admin only)
    public function edit(Borrowing $borrowing)
    {
        $borrowing->load(['user', 'inventory.boardgame']);
        $inventories = Inventory::with('boardgame')->get();
        $users = User::all();

        return view('borrowings.edit', compact('borrowing', 'inventories', 'users'));
    }

    // Update borrowing (admin only)
    public function update(Request $request, Borrowing $borrowing)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'inventory_id' => 'required|exists:inventories,id',
            'approval_status' => 'required|in:Pending,Approved,Rejected,Returned',
            'return_date' => 'nullable|date',
        ]);

        // Set borrow and return dates appropriately
        $borrow_date = $borrowing->borrow_date;
        $return_date = $borrowing->return_date;

        if ($request->approval_status === 'Approved' && !$borrow_date) {
            $borrow_date = now();
        }

        if ($request->approval_status === 'Returned') {
            $borrow_date = $borrow_date ?? now();
            $return_date = $request->return_date ?? now();
        }

        $borrowing->update([
            'user_id' => $request->user_id,
            'inventory_id' => $request->inventory_id,
            'approval_status' => $request->approval_status,
            'borrow_date' => $borrow_date,
            'return_date' => $return_date,
            'approved_by' => in_array($request->approval_status, ['Approved', 'Returned']) 
                            ? ($borrowing->approved_by ?? Auth::id()) 
                            : $borrowing->approved_by,
        ]);

        // Update inventory availability
        if (in_array($request->approval_status, ['Returned', 'Rejected'])) {
            $borrowing->inventory->update(['availability_status' => 'Available']);
        } elseif ($request->approval_status === 'Approved') {
            $borrowing->inventory->update(['availability_status' => 'Borrowed']);
        }

        return redirect()->route('borrowings.index')->with('success', 'Borrowing updated.');
    }

    // Member: Request borrow
    public function requestBorrow($inventoryId)
    {
        $user = Auth::user();
        $inventory = Inventory::findOrFail($inventoryId);

        if ($inventory->availability_status !== 'Available') {
            return redirect()->back()->with('error', 'This boardgame is not available.');
        }

        Borrowing::create([
            'user_id' => $user->id,
            'inventory_id' => $inventory->id,
            'approval_status' => 'Pending',
            'borrow_date' => null,
        ]);

        $inventory->update(['availability_status' => 'Borrowed']);

        return redirect()->back()->with('success', 'Borrow request sent. Waiting for admin approval.');
    }

    // Admin: Approve borrow
    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->approval_status !== 'Pending') {
            return redirect()->back()->with('error', 'Borrowing already processed.');
        }

        $borrowing->update([
            'approval_status' => 'Approved',
            'approved_by' => Auth::id(),
            'borrow_date' => now(),
        ]);

        $borrowing->inventory->update(['availability_status' => 'Borrowed']);

        return redirect()->back()->with('success', 'Borrowing approved.');
    }

    // Admin: Reject borrow
    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->approval_status !== 'Pending') {
            return redirect()->back()->with('error', 'Borrowing already processed.');
        }

        $borrowing->update([
            'approval_status' => 'Rejected',
            'approved_by' => Auth::id(),
            'borrow_date' => null,
            'return_date' => null,
        ]);

        $borrowing->inventory->update(['availability_status' => 'Available']);

        return redirect()->back()->with('success', 'Borrowing rejected.');
    }

    // Admin: Return boardgame
    public function return(Borrowing $borrowing)
    {
        if ($borrowing->approval_status !== 'Approved') {
            return redirect()->back()->with('error', 'Cannot return this borrowing.');
        }

        $borrowing->update([
            'approval_status' => 'Returned',
            'return_date' => now(),
            'borrow_date' => $borrowing->borrow_date ?? now(),
            'approved_by' => $borrowing->approved_by,
        ]);

        $borrowing->inventory->update(['availability_status' => 'Available']);

        return redirect()->back()->with('success', 'Boardgame returned.');
    }

    // Admin: Delete borrowing
    public function destroy(Borrowing $borrowing)
    {
        if (in_array($borrowing->approval_status, ['Approved']) && !$borrowing->return_date) {
            $borrowing->inventory->update(['availability_status' => 'Available']);
        }

        $borrowing->delete();

        return redirect()->back()->with('success', 'Borrowing deleted successfully.');
    }

    public function create()
    {
        $users = User::all();
        $inventories = Inventory::with('boardgame')->get();

        return view('borrowings.create', compact('users', 'inventories'));
    }

}

