<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CustomerAjaxController extends Controller
{
    /**
     * AJAX endpoint for customer table data
     * Route: GET /admin/users/ajax
     */
    public function ajax(Request $request)
    {
        $query = User::with(['detail', 'therapyBookings'])
            ->select('users.*');

        // ===== COLUMN SEARCH FILTERS =====

        // Name search (searches both name and email)
        if ($request->filled('name')) {
            $search = $request->name;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Contact search (phone or email)
        if ($request->filled('contact')) {
            $search = $request->contact;
            $query->where(function($q) use ($search) {
                $q->where('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Location search (city)
        if ($request->filled('location')) {
            $search = $request->location;
            $query->whereHas('detail', function($q) use ($search) {
                $q->where('city', 'like', "%{$search}%");
            })->orWhere('city', 'like', "%{$search}%");
        }

        // Bookings filter
        if ($request->filled('bookings')) {
            $range = $request->bookings;
            $query->withCount('therapyBookings');

            switch ($range) {
                case '0':
                    $query->has('therapyBookings', '=', 0);
                    break;
                case '1-5':
                    $query->has('therapyBookings', '>=', 1)
                          ->has('therapyBookings', '<=', 5);
                    break;
                case '6-10':
                    $query->has('therapyBookings', '>=', 6)
                          ->has('therapyBookings', '<=', 10);
                    break;
                case '10+':
                    $query->has('therapyBookings', '>', 10);
                    break;
            }
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('is_active', $request->status);
        }

        // ===== SORTING =====
        $query->orderBy('created_at', 'desc');

        // ===== PAGINATION =====
        $perPage = $request->get('entries', 10);
        $users = $query->paginate($perPage);

        // ===== FORMAT RESPONSE =====
        $formattedUsers = $users->map(function($user) {
            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'phone' => $user->phone,
                'city' => $user->city ?? ($user->detail->city ?? null),
                'profile_photo' => $user->detail && $user->detail->profile_photo 
                    ? asset('public/' . $user->detail->profile_photo) 
                    : null,
                'is_active' => $user->is_active,
                'bookings_count' => $user->therapyBookings->count(),
                'created_at' => $user->created_at->toDateTimeString(),
            ];
        });

        return response()->json([
            'users' => $formattedUsers,
            'pagination' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
                'links' => $users->links()->toHtml(),
            ]
        ]);
    }

    /**
     * Update user status via AJAX
     * Route: POST /admin/users/{id}/status
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'is_active' => 'required|in:0,1'
        ]);

        $user = User::findOrFail($id);
        $user->is_active = $request->is_active;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'is_active' => $user->is_active
        ]);
    }
}