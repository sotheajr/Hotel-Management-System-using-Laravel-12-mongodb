<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\User;
use App\Models\RoomType;

class RoomsController extends Controller
{
    // Show all rooms
    public function allrooms()
    {
        $allRooms = Room::all();
        return view('room.allroom', compact('allRooms'));
    }

    // Show add room page
    public function addRoom()
    {
        $data = RoomType::all();
        $user = User::all();
        return view('room.addroom', compact('user', 'data'));
    }

    // Edit room page
    public function editRoom($bkg_room_id)
    {
        $roomEdit = Room::where('bkg_room_id', $bkg_room_id)->first();
        $data = RoomType::all();
        $user = User::all();
        return view('room.editroom', compact('user', 'data', 'roomEdit'));
    }

    // ✅ Save new room
    public function saveRecordRoom(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'room_type' => 'required|string|max:255',
            'ac_non_ac' => 'required|string|max:255',
            'food' => 'required|string|max:255',
            'bed_count' => 'required|integer',
            'charges_for_cancellation' => 'required|string|max:255',
            'rent' => 'required|numeric',
            'fileupload' => 'required|file',
            'message' => 'required|string|max:255',
        ]);

        try {
            $photo = $request->file('fileupload');
            $file_name = rand() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('/assets/upload/room/'), $file_name);

            Room::create([
                'name' => $request->name,
                'room_type' => $request->room_type,
                'ac_non_ac' => $request->ac_non_ac,
                'food' => $request->food,

                // ⭐ NUMBER (មិន string)
                'bed_count' => (int) $request->bed_count,
                'rent' => (float) $request->rent,

                'charges_for_cancellation' => $request->charges_for_cancellation,
                'fileupload' => $file_name,
                'message' => $request->message,

                // ⭐ IMPORTANT
                'status' => 'available',
            ]);

            session()->flash('success', 'Create new room successfully :)');
            return redirect()->back();

        } catch (\Exception $e) {
            session()->flash('error', 'Add Room fail :)');
            \Log::error($e->getMessage());
            return redirect()->back();
        }
    }

    // ✅ Update room
    public function updateRecord(Request $request)
    {
        try {
            $file_name = $request->hidden_fileupload;

            if ($request->hasFile('fileupload')) {
                $photo = $request->file('fileupload');
                $file_name = rand() . '.' . $photo->getClientOriginalExtension();
                $photo->move(public_path('/assets/upload/room/'), $file_name);
            }

            $update = [
                'name' => $request->name,
                'room_type' => $request->room_type,
                'ac_non_ac' => $request->ac_non_ac,
                'food' => $request->food,

                // ⭐ NUMBER
                'bed_count' => (int) $request->bed_count,
                'rent' => (float) $request->rent,

                'charges_for_cancellation' => $request->charges_for_cancellation,
                'message' => $request->message,
                'fileupload' => $file_name,

                // safeguard
                'status' => $request->status ?? 'available',
            ];

            Room::where('bkg_room_id', $request->bkg_room_id)->update($update);

            session()->flash('success', 'Updated room successfully :)');
            return redirect()->back();

        } catch (\Exception $e) {
            session()->flash('error', 'Update room fail :)');
            \Log::error($e->getMessage());
            return redirect()->back();
        }
    }

    // Delete room
    public function deleteRecord(Request $request)
    {
        try {
            $room = Room::find($request->id);
            if ($room) {
                if ($room->fileupload && file_exists(public_path('assets/upload/room/' . $room->fileupload))) {
                    unlink(public_path('assets/upload/room/' . $room->fileupload));
                }
                $room->delete();
            }

            session()->flash('success', 'Room deleted successfully :)');
            return redirect()->back();

        } catch (\Exception $e) {
            session()->flash('error', 'Room delete fail :)');
            \Log::error($e->getMessage());
            return redirect()->back();
        }
    }

    // Show single room
    public function show($id)
    {
        $room = Room::where('_id', $id)->first();
        if (!$room) {
            return redirect()->back()->with('error', 'Room not found');
        }
        return view('room.show', compact('room'));
    }
}
