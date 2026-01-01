<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserController extends Controller
{
    // List all users
    public function index()
    {
        return view('users.list');
    }

    public function getUsersData(Request $request)
    {
        $query = User::query()
            ->select(['id','first_name','last_name','email', 'gender', 'profile_photo', 'phone_number','created_at','status'])
            ->when($request->full_name, function ($q, $value) {
                $value = trim($value);
                $q->where(function ($q) use ($value) {
                    // First name OR Last name
                    $q->where('first_name', 'like', "%{$value}%")
                    ->orWhere('last_name', 'like', "%{$value}%")
                    // First + Last
                    ->orWhereRaw(
                        "CONCAT(first_name, ' ', last_name) LIKE ?",
                        ["%{$value}%"]
                    )
                    // Last + First
                    ->orWhereRaw(
                        "CONCAT(last_name, ' ', first_name) LIKE ?",
                        ["%{$value}%"]
                    );
                });
            })
            ->when($request->from_date || $request->to_date, function ($q) use ($request) {
                if ($request->from_date && $request->to_date) {
                    $q->whereBetween('created_at', [
                        Carbon::parse($request->from_date)->startOfDay(),
                        Carbon::parse($request->to_date)->endOfDay()
                    ]);
                }
                elseif ($request->from_date) {
                    $q->whereDate('created_at', '>=', $request->from_date);
                }
                elseif ($request->to_date) {
                    $q->whereDate('created_at', '<=', $request->to_date);
                }
            })
            ->when($request->phone_number, fn ($q, $v) =>
                $q->where('phone_number', 'like', "%{$v}%")
            )
            ->when($request->email, fn ($q, $v) =>
                $q->where('email', 'like', "%{$v}%")
            )
            ->when($request->status !== null, fn ($q) =>
                $q->where('status', $request->status)
            );

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('full_name', function ($u) {
                return trim($u->first_name . ' ' . $u->last_name);
            })
            ->editColumn('profile_photo', function ($u) {
                // ✅ Default avatar based on gender
                if (empty($u->profile_photo)) {
                    $gender = strtolower(trim($u->gender));
                    $default = $gender === 'male'
                        ? asset('assets/img/male.avif')
                        : asset('assets/img/female.avif');

                    return '
                        <img src="'.$default.'"
                            alt="Default Avatar"
                            style="
                                width:40px;
                                height:40px;
                                border-radius:50%;
                                object-fit:cover;
                            ">
                    ';
                }

                // ✅ User uploaded photo
                $url = asset($u->profile_photo);

                return '
                    <a href="'.$url.'" target="_blank">
                        <img src="'.$url.'"
                            alt="Profile Photo"
                            style="
                                width:40px;
                                height:40px;
                                border-radius:50%;
                                object-fit:cover;
                                cursor:pointer;
                            ">
                    </a>
                ';
            })
            ->editColumn('created_at', fn ($u) => $u->created_at->format('d/m/Y'))
            ->addColumn('status', function ($u) {
                return '
                    <input type="checkbox"
                        class="status-toggle"
                        data-id="'.$u->id.'"
                        data-toggle="toggle" 
                        data-on="Active" 
                        data-off="Inactive" 
                        data-onstyle="primary" 
                        data-offstyle="secondary"
                        '.($u->status ? 'checked' : '').'>
                ';
            })
            ->addColumn('actions', function ($u) {
                return '
                    <a href="'.route('users.edit',$u->id).'" class="text-secondary">
                        <i class="fa fa-edit"></i>
                    </a>
                    <a href="javascript:void(0)" 
                        class="text-danger delete-category"
                        data-id="'.$u->id.'">
                            <i class="fa fa-trash"></i>
                    </a>
                ';
            })
            ->rawColumns(['status','actions','profile_photo'])
            ->toJson();
    }

    // Show create form
    public function create()
    {
        return view('users.create');
    }

    // Store new user
    public function store(Request $request)
    {
        $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'nullable|string|max:100',
            'email'            => 'required|email|unique:users,email',
            'phone_number'     => 'required|string|max:20|unique:users,phone_number',
            'password'         => 'required|min:6',
            'gender'           => 'nullable|string|in:male,female,other',
            'address_line_1'   => 'nullable|string|max:255',
            'address_line_2'   => 'nullable|string|max:255',
            'city'             => 'nullable|string|max:100',
            'state'            => 'nullable|string|max:100',
            'pincode'          => 'nullable|string|max:20',
            'country'          => 'nullable|string|max:100',
            'is_verified'      => 'nullable|boolean',
            'profile_photo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'first_name'      => $request->first_name,
            'last_name'       => $request->last_name,
            'email'           => $request->email,
            'phone_number'    => $request->phone_number,
            'password'        => Hash::make($request->password),
            'gender'          => $request->gender,
            'address_line_1'  => $request->address_line_1,
            'address_line_2'  => $request->address_line_2,
            'city'            => $request->city,
            'state'           => $request->state,
            'pincode'         => $request->pincode,
            'country'         => $request->country,
            'is_verified'     => 1,
        ];

       if ($request->hasFile('profile_photo')) {
            $file = $request->file('profile_photo');
            $filename = uniqid('user_') . '.' . $file->getClientOriginalExtension();

            $path = 'users';
            $file->move(public_path($path), $filename);

            // ✅ Store RELATIVE path only
            $data['profile_photo'] = $path . '/' . $filename;
        }

        User::create($data);
        return redirect()->route('users.list')->with('success', 'User created successfully.');
    }

    // Edit form
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // Update user
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'first_name'       => 'required|string|max:100',
            'last_name'        => 'nullable|string|max:100',
            'email'            => 'required|email|unique:users,email,' . $user->id,
            'phone_number'     => 'required|string|max:20|unique:users,phone_number,' . $user->id,
            'password'         => 'nullable|min:6',
            'gender'           => 'nullable|string|in:male,female,other',
            'address_line_1'   => 'nullable|string|max:255',
            'address_line_2'   => 'nullable|string|max:255',
            'city'             => 'nullable|string|max:100',
            'state'            => 'nullable|string|max:100',
            'pincode'          => 'nullable|string|max:20',
            'country'          => 'nullable|string|max:100',
            'is_verified'      => 'nullable|boolean',
            'profile_photo'    => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('password', 'profile_photo');

        // Update password if provided
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // ✅ Delete old photo
            if (!empty($user->profile_photo)) {
                $oldPath = public_path($user->profile_photo);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            // ✅ Upload new photo
            $file = $request->file('profile_photo');
            $filename = uniqid('user_') . '.' . $file->getClientOriginalExtension();
            $path = 'users';
            $file->move(public_path($path), $filename);
            // ✅ Store RELATIVE path only
            $data['profile_photo'] = $path . '/' . $filename;
        }


        $user->update($data);

        return redirect()->route('users.list')->with('success', 'User updated successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->status = $request->status;
        $user->save();

        return response()->json([
            'success' => true,
            'status'  => $user->status
        ]);
    }

    // Delete user
    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'User deleted successfully'
        ]);
    }
}