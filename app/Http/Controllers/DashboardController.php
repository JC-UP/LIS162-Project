<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Boardgame;
use App\Models\Borrowing;
use App\Models\Inventory;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isAdmin = $user && optional($user->userType)->user_type === 'Admin';

        // ADMIN VIEW
        if ($isAdmin) {

            // All boardgames (for general admin view)
            $boardgames = Boardgame::with('inventories')
                ->orderBy('title') // Alphabetical
                ->get();

            // Available boardgames (for admin to see what's available)
            $availableBoardgames = Boardgame::with(['inventories' => function ($q) {
                $q->where('availability_status', 'Available');
            }])->orderBy('title')->get();

            // All borrowings, newest first
            $borrowings = Borrowing::with([
                'user',
                'approver',
                'inventory.boardgame'
            ])->orderByDesc('id')->get();

            // All inventories
            $inventories = Inventory::with('boardgame')->orderBy('id')->get();

        } else {

            // MEMBER VIEW

            // Only available boardgames
            $boardgames = Boardgame::with(['inventories' => function ($q) {
                $q->where('availability_status', 'Available');
            }])->orderBy('title')->get();

            // Only the member's borrowings, newest first
            $borrowings = Borrowing::with('inventory.boardgame')
                ->where('user_id', $user->id)
                ->orderByDesc('id')
                ->get();

            // Only available inventories
            $inventories = Inventory::with('boardgame')
                ->where('availability_status', 'Available')
                ->orderBy('id')
                ->get();
        }

        return view('dashboard', [
            'boardgames'         => $boardgames,
            'availableBoardgames'=> $isAdmin ? $availableBoardgames : null,
            'borrowings'         => $borrowings,
            'inventories'        => $inventories,
            'isAdmin'            => $isAdmin,
        ]);
    }
}
