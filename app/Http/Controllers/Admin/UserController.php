<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // List all users
    public function index(Request $request)
    {
        $search = $request->get('search');
        $users = User::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('mobile_number', 'like', "%{$search}%");
        })->paginate(10);

        return view('userslist', compact('users', 'search'));
    }
    public function getUsersData(Request $request)
    {
        $query = User::query()
            ->select(['id', 'name', 'email', 'mobile_number', 'created_at'])
            ->when($request->name,  fn($q, $v) => $q->where('name', 'like', "%{$v}%"))
            ->when($request->phone, fn($q, $v) => $q->where('mobile_number', 'like', "%{$v}%"))
            ->when($request->email, fn($q, $v) => $q->where('email', 'like', "%{$v}%"));

        return DataTables::of($query)
            ->addIndexColumn()
            ->editColumn('created_at', fn($u) => optional($u->created_at)->format('d/m/y'))
            ->addColumn('actions', function () {
                return '<span class="text-secondary" title="Edit" aria-label="Edit">
                    <svg width="16" height="16" viewBox="0 0 15 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                      <path d="M11.2201 2.02495C10.8292 1.63482 10.196 1.63545 9.80585 2.02636C9.41572 2.41727 9.41635 3.05044 9.80726 3.44057L11.2201 2.02495ZM12.5572 6.18502C12.9481 6.57516 13.5813 6.57453 13.9714 6.18362C14.3615 5.79271 14.3609 5.15954 13.97 4.7694L12.5572 6.18502ZM11.6803 1.56839L12.3867 2.2762L12.3867 2.27619L11.6803 1.56839ZM14.4302 4.31284L15.1367 5.02065L15.1367 5.02064L14.4302 4.31284ZM3.72198 15V16C3.98686 16 4.24091 15.8949 4.42839 15.7078L3.72198 15ZM0.999756 15H-0.000244141C-0.000244141 15.5523 0.447471 16 0.999756 16L0.999756 15ZM0.999756 12.2279L0.293346 11.5201C0.105383 11.7077 -0.000244141 11.9624 -0.000244141 12.2279H0.999756ZM9.80726 3.44057L12.5572 6.18502L13.97 4.7694L11.2201 2.02495L9.80726 3.44057ZM12.3867 2.27619C12.7557 1.90794 13.3549 1.90794 13.7238 2.27619L15.1367 0.860593C13.9869 -0.286864 12.1236 -0.286864 10.9739 0.860593L12.3867 2.27619ZM13.7238 2.27619C14.0917 2.64337 14.0917 3.23787 13.7238 3.60504L15.1367 5.02064C16.2875 3.8721 16.2875 2.00913 15.1367 0.860593L13.7238 2.27619ZM13.7238 3.60504L3.01557 14.2922L4.42839 15.7078L15.1367 5.02065L13.7238 3.60504ZM3.72198 14H0.999756V16H3.72198V14ZM1.99976 15V12.2279H-0.000244141V15H1.99976ZM1.70617 12.9357L12.3867 2.2762L10.9739 0.86059L0.293346 11.5201L1.70617 12.9357Z"
                      fill="#64748B"/></svg>
                </span>';
            })
            ->rawColumns(['actions'])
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
            // Delete old image if exists
            if ($request->profile_photo) {
                $oldPath = public_path(parse_url($request->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload new image to public/users/
            $file = $request->file('profile_photo');
            $filename = uniqid('user_') . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('users');
            $file->move($destinationPath, $filename);
            $data['profile_photo'] = asset('users/' . $filename);
        }

        User::create($data);
        return redirect()->route('users.index')->with('success', 'User created successfully.');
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
            if ($user->profile_photo) {
                $oldPath = public_path(parse_url($user->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('profile_photo');
            $filename = uniqid('user_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('users'), $filename);
            $data['profile_photo'] = asset('users/' . $filename);
        } else {
            $data['profile_photo'] = $user->profile_photo;
        }

        $user->update($data);

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    // Delete user
    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }
}
