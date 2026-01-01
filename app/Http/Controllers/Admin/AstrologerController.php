<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Astrologer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class AstrologerController extends Controller
{
    // List all astrologers
    public function index()
    {
        return view('astrologers.list');
    }
   
    public function getAstrologersData(Request $request)
    {
        $query = Astrologer::query()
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
                    <a href="'.route('astrologers.edit',$u->id).'" class="text-secondary">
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
            $file = $request->file('profile_photo');
            $filename = uniqid('astrologer_') . '.' . $file->getClientOriginalExtension();

            $path = 'astrologers';
            $file->move(public_path($path), $filename);

            // ✅ Store RELATIVE path only
            $data['profile_photo'] = $path . '/' . $filename;
        }

        Astrologer::create($data);

        return redirect()
            ->route('astrologers.list')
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
            // ✅ Delete old photo
            if (!empty($astrologer->profile_photo)) {
                $oldPath = public_path($astrologer->profile_photo);
                if (file_exists($oldPath)) {
                    unlink($oldPath);
                }
            }
            // ✅ Upload new photo
            $file = $request->file('profile_photo');
            $filename = uniqid('astrologer_') . '.' . $file->getClientOriginalExtension();
            $path = 'astrologers';
            $file->move(public_path($path), $filename);
            // ✅ Store RELATIVE path only
            $data['profile_photo'] = $path . '/' . $filename;
        }

        $astrologer->update($data);

        return redirect()->route('astrologers.list')->with('success', 'Astrologer updated successfully.');
    }

    public function toggleStatus(Request $request, $id)
    {
        $astrologer = Astrologer::findOrFail($id);
        $astrologer->status = $request->status;
        $astrologer->save();

        return response()->json([
            'success' => true,
            'status'  => $astrologer->status
        ]);
    }

    public function destroy($id)
    {
        Astrologer::findOrFail($id)->delete();
        return response()->json([
            'status' => true,
            'message' => 'Astrologer deleted successfully'
        ]);
    }
}
