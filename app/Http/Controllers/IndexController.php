<?php

namespace App\Http\Controllers;

use App\Models\RoomTour;

class IndexController extends Controller
{
    public function index()  {
        // Pagination dengan 6 item per halaman
        $data = RoomTour::orderBy('created_at', 'desc')->paginate(6);
        
        return view("user.index", compact("data"));
    }
    
    // Method untuk API endpoint jika diperlukan untuk AJAX loading
    // public function getRoomTour($id) {
    //     $roomTour = RoomTour::findOrFail($id);
    //     return response()->json([
    //         'success' => true,
    //         'data' => [
    //             'id' => $roomTour->id,
    //             'title' => $roomTour->title,
    //             'image_detail' => asset('storage/' . $roomTour->image_detail),
    //             'image_cover' => asset('storage/' . $roomTour->image_cover)
    //         ]
    //     ]);
    // }
}