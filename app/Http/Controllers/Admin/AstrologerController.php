<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Astrologer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AstrologerController extends Controller
{
    // List all astrologers
    public function index(Request $request)
    {
        $search = $request->get('search');
        $astrologers = Astrologer::when($search, function ($query, $search) {
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('mobile_number', 'like', "%{$search}%");
        })->paginate(10);

        return view('astrologers.index', compact('astrologers', 'search'));
    }
    public function getAstrologersData(Request $request)
    {
        $query = Astrologer::query()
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
        return view('astrologers.create');
    }

    // Store new astrologer
    public function store(Request $request)
    {
        $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'nullable|string|max:100',
            'email'           => 'required|email|unique:astrologers,email',
            'phone_number'    => 'required|string|max:20|unique:astrologers,phone_number',
            'password'        => 'required|min:6',
            'gender'          => 'nullable|string|in:male,female,other',
            'amount'          => 'nullable|numeric|min:0',      
            'specialization'  => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'wallet_balance'  => 'nullable|numeric|min:0',
            'is_verified'     => 'nullable|boolean',
            'profile_photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = [
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'email'            => $request->email,
            'phone_number'     => $request->phone_number,
            'password'         => Hash::make($request->password),
            'gender'           => $request->gender,
            'amount'           => $request->amount,
            'specialization'   => $request->specialization,
            'experience_years' => $request->experience_years,
            'wallet_balance'   => $request->wallet_balance ?? 0.00,
            'is_verified'      => 1,
        ];
        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            // Delete old image if exists
            if ($request->profile_photo) {
                $oldPath = public_path(parse_url($request->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }

            // Upload new image to public/astrologrs/
            $file = $request->file('profile_photo');
            $filename = uniqid('astrologer_') . '.' . $file->getClientOriginalExtension();
            $destinationPath = public_path('astrologers');
            $file->move($destinationPath, $filename);
            $data['profile_photo'] = asset('astrologers/' . $filename);
        }

        Astrologer::create($data);

        return redirect()
            ->route('astrologers.index')
            ->with('success', 'Astrologer created successfully.');
    }

    // Show edit form
    public function edit($id)
    {
        $astrologer = Astrologer::findOrFail($id);
        return view('astrologers.edit', compact('astrologer'));
    }

    // Update astrologer
    public function update(Request $request, $id)
    {
        $astrologer = Astrologer::findOrFail($id);

        $request->validate([
            'first_name'      => 'required|string|max:100',
            'last_name'       => 'nullable|string|max:100',
            'email'           => 'required|email|unique:astrologers,email,' . $astrologer->id,
            'phone_number'    => 'required|string|max:20|unique:astrologers,phone_number,' . $astrologer->id,
            'password'        => 'nullable|min:6',
            'gender'          => 'nullable|string|in:male,female,other',
            'amount'          => 'nullable|numeric|min:0',
            'specialization'  => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'wallet_balance'  => 'nullable|numeric|min:0',
            'profile_photo'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('password', 'profile_photo');

        // Update password if provided
        if ($request->filled('password')) {
            $data['password_hash'] = Hash::make($request->password);
        }

        // Handle profile photo upload
        if ($request->hasFile('profile_photo')) {
            if ($astrologer->profile_photo) {
                $oldPath = public_path(parse_url($astrologer->profile_photo, PHP_URL_PATH));
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            $file = $request->file('profile_photo');
            $filename = uniqid('astrologer_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('astrologers'), $filename);
            $data['profile_photo'] = asset('astrologers/' . $filename);
        } else {
            $data['profile_photo'] = $astrologer->profile_photo;
        }

        $astrologer->update($data);

        return redirect()->route('astrologers.index')->with('success', 'Astrologer updated successfully.');
    }
}
