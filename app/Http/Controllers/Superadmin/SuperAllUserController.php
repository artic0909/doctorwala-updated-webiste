<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\DwUserModel;
use App\Exports\UsersExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class SuperAllUserController extends Controller
{
    public function index(Request $request)
    {
        $query = DwUserModel::with(['gp', 'ep']);

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function($q) use ($search) {
                $q->where('user_name', 'like', "%{$search}%")
                  ->orWhere('user_email', 'like', "%{$search}%")
                  ->orWhere('user_mobile', 'like', "%{$search}%")
                  ->orWhere('user_city', 'like', "%{$search}%")
                  ->orWhere('medical_card_no', 'like', "%{$search}%")
                  ->orWhere('memberid', 'like', "%{$search}%");
            });
        }

        $fromDate = $request->from_date ?? $request->start_date;
        if (!empty($fromDate)) {
            $query->whereDate('created_at', '>=', $fromDate);
        }

        $toDate = $request->to_date ?? $request->end_date;
        if (!empty($toDate)) {
            $query->whereDate('created_at', '<=', $toDate);
        }

        $users = $query->orderBy('id', 'desc')->paginate(15)->withQueryString();
        return view('superadmin.users.index', compact('users'));
    }

    public function delete($id)
    {
        $userInfo = DwUserModel::find($id);

        $userInfo->delete();

        return back()->with('success', 'deleted successfully!');
    }


    public function exportAsExel(Request $request){
        return Excel::download(new UsersExport($request->all()), 'user_details.xlsx');
    }
}
